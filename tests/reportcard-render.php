<?php
require_once __DIR__ . '/../batch/reportcard-functions.php';
set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
function checkReport($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
$student = ['studentid' => 123, 'firstname' => 'Student', 'lastname' => 'Example', 'englishname' => '', 'photo' => '', 'pen' => '123456789', 'mentor' => 'Mentor'];
$course = array_fill_keys(explode(',', 'mlate,mabsence,mexcuse,flate,fabsence,fexcuse,mtotalperiods,ftotalperiods,mreading,mwriting,mspeaking,mlistening,freading,fwriting,fspeaking,flistening'), 1);
$course += ['semestername' => 'Fall 2026', 'startdate' => '2026-09-01', 'midcutoffdate' => '2026-11-01', 'enddate' => '2026-12-18', 'pattended' => 'Grade 11', 'subjectname' => 'Mathematics 11', 'firstname' => 'Teacher', 'lastname' => 'Example', 'credit' => 1, 'grademidterm' => 90, 'gradefinal' => 92, 'ltrgrademidterm' => 'A', 'ltrgradefinal' => 'A', 'commentmidterm' => "Mid comment\nSecond paragraph", 'commentfinal' => 'Final comment', 'ib_onlydes' => 'N', 'ib_description' => 'Learning description', 'ib_a' => 'Knowledge', 'ib_b' => 'Investigating', 'ib_c' => 'Communicating', 'ib_d' => 'Applying', 'ibmgrade' => 6, 'ibfgrade' => 7, 'aepgradefinal' => 3.5];
foreach (['Midterm' => '90%', 'Final' => '92%'] as $term => $average) {
    $html = renderExtraReportcard($student, [$course], $term);
    checkReport(strpos($html, $average) !== false, "$term average missing");
    checkReport(strpos($html, '4.00') !== false, "$term GPA missing");
    checkReport(strpos($html, 'Honour Roll Standing') !== false, "$term honour roll missing");
    $override = array_replace($course, ['subjectname' => 'Override Course', 'credit' => 0, 'usecreditoverride' => 1, 'grademidterm' => 50, 'gradefinal' => 50, 'ltrgrademidterm' => 'C-', 'ltrgradefinal' => 'C-']);
    $html = renderExtraReportcard($student, [$course, $override], $term);
    checkReport(strpos($html, $term === 'Midterm' ? '70% (C+)' : '71% (C+)') !== false, "$term override average incorrect");
    checkReport(strpos($html, '2.50') !== false, "$term override GPA incorrect");
    checkReport(strpos($html, 'Override Course (4 credits)') === false, 'Override changed displayed credit');
    $override['usecreditoverride'] = 0;
    $html = renderExtraReportcard($student, [$course, $override], $term);
    checkReport(strpos($html, '4.00') !== false, "$term disabled override affected GPA");
    $override['credit'] = 0.5;
    $override['usecreditoverride'] = 1;
    $html = renderExtraReportcard($student, [$course, $override], $term);
    checkReport(strpos($html, '3.00') !== false, "$term override changed nonzero credit");
    foreach (['AEP English', 'IB Mathematics 10', 'IB Service Learning 8', 'ZZZ Robotics', 'Daily Physical Activity', 'Numeracy Assessment'] as $subject) {
        $special = array_replace($course, ['subjectname' => $subject]);
        $html = renderExtraReportcard($student, [$course, $special], $term);
        checkReport(strpos($html, 'Student Overall Average:') !== false, "$subject $term render failed");
    }
    $description = array_replace($course, ['subjectname' => 'IB Description Only', 'ib_onlydes' => 'Y']);
    $html = renderExtraReportcard($student, [$description], $term);
    checkReport(strpos($html, 'Learning description') !== false, 'Description-only course missing');
    checkReport(strpos($html, 'GPA:') !== false && strpos($html, 'N/A') !== false, 'No-credit GPA missing');
}
checkReport(strpos(renderExtraReportcard($student, [$course], 'Midterm'), '</p><p>Second paragraph') !== false, 'Comment line breaks changed');
echo "Report-card rendering checks passed.\n";
