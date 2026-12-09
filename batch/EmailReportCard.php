<?php
// Extra report-card queue producer. Usage: EmailReportCard.php?term=Midterm (or Final).
require_once __DIR__ . '/../lib/db.php';
require_once __DIR__ . '/reportcard-functions.php';

$requestedTerm = $_GET['term'] ?? ($argv[1] ?? '');
$terms = ['midterm' => 'Midterm', 'final' => 'Final'];
if (!isset($terms[strtolower($requestedTerm)])) {
    http_response_code(400);
    exit('Specify term=Midterm or term=Final.');
}
$term = $terms[strtolower($requestedTerm)];
$conn = getDatabaseConnection();
function reportcardQuery(PDO $conn, $sql, array $params = []) {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
function reportcardRow(array $row) {
    $result = array_change_key_case($row, CASE_LOWER);
    foreach ($result as &$value) {
        if ($value === null) $value = '';
        if (is_string($value)) $value = str_replace("\0", '', $value);
    }
    return $result;
}

$conn->beginTransaction();
try {
    // Keep the original one-student-per-invocation sequence; lock the selected work item.
    $pending = $conn->query("SELECT TOP 1 StudentID FROM tblBHSStudent WITH (UPDLOCK, HOLDLOCK) WHERE ExtraReportcard = 'Y' ORDER BY StudentID")->fetch(PDO::FETCH_ASSOC);
    $now = new DateTimeImmutable();
    if (!$pending) {
        // Preserved from the CFM. Change these dates only for a new scheduled release.
        if ($now > new DateTimeImmutable('2026-11-04 13:40:00') && $now < new DateTimeImmutable('2026-11-04 14:40:00')) {
            $conn->exec("UPDATE s SET ExtraReportcard = 'Y' FROM tblBHSStudent s INNER JOIN tblBHSHomestay h ON s.StudentID = h.StudentID WHERE s.CurrentStudent = 'Y' AND s.SchoolEmail <> '' AND (h.Quarantine <> 'R' OR h.Quarantine IS NULL)");
            reportcardQuery($conn, "UPDATE s SET ExtraReportcard = 'N', LoginAllow = 'N' FROM tblBHSOutstanding o INNER JOIN tblBHSStudent s ON o.StudentID = s.StudentID WHERE o.FeeType = 'Tuition' AND o.Amount > 0 AND (o.StartDate IS NULL OR o.StartDate <= ?) AND s.CurrentStudent = 'Y'", [$now->format('Y-m-d')]);
        }
        // As in the CFM, freshly initialized work is picked up on the next invocation.
        $conn->commit();
        exit;
    }
    $studentID = array_values($pending)[0];
    $semesterRow = $conn->query("SELECT SemesterID, StartDate, EndDate, MidCutoffDate FROM tblBHSsemester WHERE CurrentSemester = 'Y'")->fetch(PDO::FETCH_ASSOC);
    if (!$semesterRow) throw new RuntimeException('No current semester configured.');
    $semester = reportcardRow($semesterRow);
    $semesterID = $semester['semesterid'];
    reportcardQuery($conn, "UPDATE ss SET MLate = 0, MAbsence = 0, MExcuse = 0, FLate = 0, FAbsence = 0, FExcuse = 0 FROM tblBHSStudentSubject ss INNER JOIN tblBHSSubject s ON ss.SubjectID = s.SubjectID WHERE ss.StudNum = ? AND s.SemesterID = ?", [$studentID, $semesterID]);
    foreach ([['m', '>=', $semester['startdate'], $semester['midcutoffdate']], ['f', '>', $semester['midcutoffdate'], $semester['enddate']]] as $period) {
        [$prefix, $comparison, $start, $end] = $period;
        // Retain the original attendance date ranges, including midnight on the end date.
        $attendance = reportcardQuery($conn, "SELECT a.StudSubjID, a.LatePeriod, a.AbsencePeriod, a.Excuse FROM tblBHSAttendance a INNER JOIN tblBHSStudentSubject ss ON a.StudSubjID = ss.StudSubjID WHERE ss.StudNum = ? AND a.ADate $comparison ? AND a.ADate <= ? AND (a.LatePeriod > 0 OR a.AbsencePeriod > 0 OR a.Excuse > 0)", [$studentID, $start, $end])->fetchAll(PDO::FETCH_ASSOC);
        foreach ($attendance as $item) {
            $a = reportcardRow($item);
            reportcardQuery($conn, "UPDATE tblBHSStudentSubject SET {$prefix}late = {$prefix}late + ?, {$prefix}absence = {$prefix}absence + ?, {$prefix}excuse = {$prefix}excuse + ? WHERE StudSubjID = ?", [$a['lateperiod'], $a['absenceperiod'], $a['excuse'], $a['studsubjid']]);
        }
    }
    $student = reportcardRow(reportcardQuery($conn, 'SELECT * FROM tblBHSStudent WHERE StudentID = ?', [$studentID])->fetch(PDO::FETCH_ASSOC));
    $exclude = ((int)$semesterID === 84 && $term === 'Midterm') ? " AND s.SubjectName NOT LIKE 'IB Community Project 9%' AND s.SubjectName NOT LIKE 'IB Interdisciplinary Unit%'" : '';
    // Use explicit aliases for staff names so student/course columns cannot overwrite them.
    $reports = array_map('reportcardRow', reportcardQuery($conn, "SELECT sem.SemesterName, sem.StartDate, sem.MidCutoffDate, sem.EndDate, CASE WHEN s.IB_OnlyDes = 'Y' THEN '2' WHEN s.SubjectName LIKE 'IB Service Learning 8%' THEN '4' WHEN LEFT(s.SubjectName, 2) = 'IB' THEN '0' ELSE '9' END AS sortby, s.*, ss.*, staff.FirstName, staff.LastName FROM tblBHSStudentSubject ss INNER JOIN tblBHSSubject s ON ss.SubjectID = s.SubjectID INNER JOIN tblBHSsemester sem ON s.SemesterID = sem.SemesterID INNER JOIN tblStaff staff ON s.TeacherID = staff.StaffID WHERE ss.StudNum = ? AND sem.SemesterID = ? AND s.SubjectName NOT LIKE 'YYY%' $exclude ORDER BY sortby, s.SubjectName", [$studentID, $semesterID])->fetchAll(PDO::FETCH_ASSOC));
    foreach ($reports as $course) {
        reportcardQuery($conn, 'UPDATE tblBHSStudentSubject SET PAttended = ? WHERE StudSubjID = ?', [$student['currentgrade'], $course['studsubjid']]);
        reportcardQuery($conn, 'UPDATE tblBHSTranscript SET PAttended = ?, Late = ?, Absence = ? WHERE SubjectID = ? AND StudNum = ?', [$student['currentgrade'], (float)$course['mlate'] + (float)$course['flate'], (float)$course['mabsence'] - (float)$course['mexcuse'] + (float)$course['fabsence'] - (float)$course['fexcuse'], $course['subjectid'], $course['studnum']]);
    }
    $message = renderExtraReportcard($student, $reports, $term);
    $recipients = [];
    if ($student['schoolemail'] !== '') $recipients[] = [$student['schoolemail'], 'ERC'];
    foreach (['PG1' => 'ER1', 'PG2' => 'ER2'] as $tab => $schoolID) {
        // CFM uses the first matching contact in each tab; preserve that behavior.
        $contact = reportcardQuery($conn, "SELECT EmailPersonal FROM tblBHSStudentContact WHERE StudentID = ? AND ContactTab = ? AND EmailPersonal <> '' AND EVInternal = 1 AND RelationshipToStudent IN ('FA', 'MO')", [$studentID, $tab])->fetch(PDO::FETCH_ASSOC);
        if ($contact) $recipients[] = [array_values($contact)[0], $schoolID];
    }
    foreach ($recipients as [$email, $schoolID]) {
        reportcardQuery($conn, "INSERT INTO tblSendEmail (SendTo, SendFrom, SendSubject, SendAttach, SendMessage, SendDate, SchoolID) VALUES (?, 'no-reply@bodwell.edu', ?, '', ?, GETDATE(), ?)", [$email, "Bodwell $term Report Card", $message, $schoolID]);
    }
    reportcardQuery($conn, "UPDATE tblBHSStudent SET ExtraReportcard = 'N' WHERE StudentID = ?", [$studentID]);
    $conn->commit();
} catch (Throwable $error) {
    if ($conn->inTransaction()) $conn->rollBack();
    throw $error;
}
