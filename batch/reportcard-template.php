<?php // Ported from test4.cfm; rendered only by test4.php.
?>

<?php extract($student, EXTR_OVERWRITE); ?>
<table width="720" border="0" cellspacing="0" cellpadding="0" style="font-size:10pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td width="180"><img src="https://admin.bodwell.edu/bhs/studentimages/<?php if (rc_compare($photo, "", 'is')): ?>bhs.gif<?php else: ?><?= $photo ?><?php endif; ?>" width=100 height=150 alt="" border="0"></td><td align="center" valign="top" width="340"><b><div style="font-size:11pt;">Bodwell High School</div><br>
<i>Strength In Diversity</i></b><br><br>
955 Harbourside Drive<br>
North Vancouver, BC V7P 3S4<br>
Tel: (604)998-1000  Fax: (604)924-5058<br>
http://www.bodwell.edu<br>
email: office@bodwell.edu<br>
</td><td align="center" width="180"><img src="https://admin.bodwell.edu/bhs/images/bhslogo2.jpg" width=110 height=116 alt="" border="0"></td></tr>
<tr><td colspan="2"><b><?= strtoupper($lastname) ?>, <?= $firstname ?><?php if (rc_compare($englishname, "", 'neq')): ?> (<?= $englishname ?>)<?php endif; ?></b><br><table border="0" cellspacing="0" cellpadding="0" style="font-size:10pt;font-family: Arial, Helvetica, sans-serif;"><tr><td>Student #:</td><td><?= $studentid ?></td></tr>
<tr><td align="right">PEN #:</td><td><?= $pen ?></td></tr></table></td><td align="center" valign="top">Principal: Mr. Housam Hallis<?php if (rc_compare($ibcount, 1, 'is')): ?><br>Middle Years Program<br>Coordinator: Ms. Cathy Lee<?php endif; ?></td></tr>
<tr><td colspan="3"><hr size="0.1" width="100%" color="Black"></td></tr>
</table>
<table width="720" border="0" cellspacing="0" cellpadding="0" style="font-size:10pt;font-family: Arial, Helvetica, sans-serif;">
<?php if (rc_compare(rc_left($report['pattended'], 3), "AEP", 'is')): ?><?php $report['pattended'] = rc_replace($report['pattended'], "AEP", "Academic & English Preparation (AEP)"); ?><?php endif; ?>
<tr><td>Program Attended: <?= $report['pattended'] ?></td><td align="right"><b><?php if ((rc_contains($report['semestername'], "Summer"))): ?>Summer<?php elseif ((rc_contains($report['semestername'], "Fall"))): ?>Fall<?php elseif ((rc_contains($report['semestername'], "Spring"))): ?>Spring<?php elseif ((rc_contains($report['semestername'], "Winter"))): ?>Winter<?php endif; ?> Term: </b><?= rc_date($report['startdate'], "mmmm yyyy") ?> - <?php if (rc_compare($term, "midterm", 'is')): ?><?= rc_date($report['midcutoffdate'], "mmmm, yyyy") ?><?php elseif (rc_compare($term, "final", 'is')): ?><?= rc_date($report['enddate'], "mmmm, yyyy") ?><?php endif; ?></td></tr>
<tr><td>Mentor Teacher: <?= $mentor ?></td><td align="right"><b><?php if (rc_compare($term, "midterm", 'is')): ?>Mid-term<?php else: ?>Final<?php endif; ?> Report Card</b></td></tr>
</table>

<?php if (rc_compare($term, "Midterm", 'is')): ?>
<table width="720" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;page-break-after: always;">
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php foreach ($reports as $course): extract($course, EXTR_OVERWRITE); $calculationCredit = ((float)$course['credit'] === 0.0 && (float)($course['usecreditoverride'] ?? 0) === 1.0) ? 1 : $course['credit']; ?>
<?php $lperiod = $mlate; ?><?php $aperiod = $mabsence; ?><?php $eperiod = $mexcuse; ?><?php $totalperiods = $mtotalperiods; ?>
<?php if (rc_compare($aepcount, 1, 'is')): ?><?php $aepcount = 2; ?>
<tr><td colspan="6">AEP achievement mid-term score explanatory notes:<br>
<table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td valign="top">The student is:&nbsp;</td><td><table border="0" cellspacing="0" cellpadding="1" style="font-size:6pt;border: 1px solid black;border-collapse: collapse;">
<tr><td>1</td><td>&nbsp;&nbsp;not meeting the expectations of the skill area</td></tr>
<tr><td>1.5</td><td>&nbsp;&nbsp;showing minimal progress in the skill area</td></tr>
<tr><td>2</td><td>&nbsp;&nbsp;progressing and demonstrating some improvements in the skill area</td></tr>
<tr><td>2.5</td><td>&nbsp;&nbsp;demonstrating steady improvement in the skill area</td></tr>
<tr><td>3</td><td>&nbsp;&nbsp;just meeting the expectations by demonstrating basic competence in the skill area</td></tr>
<tr><td>3.5</td><td>&nbsp;&nbsp;demonstrating stronger competence in the skill area</td></tr>
<tr><td>4</td><td>&nbsp;&nbsp;exceeding the expectations by demonstrating strong ability in the skill area</td></tr>
</table></td></tr></table></td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php endif; ?>
<?php if (rc_compare($ibcount, 1, 'is')): ?><?php $ibcount = 2; ?>
<tr><td colspan="6"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td>International Baccalaureate (IB) Middle Years Program (MYP) Year 3 (grade 8), Year 4 (grade 9) and Year 5 (grade 10) are mainly assessed by four criteria A, B, C and D in each subject group, as listed below. Student is given a score of 1 to 8, with 8 being the highest:</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>1-2 - Student is not meeting the expectations or showing minimal progress in the skill area.</td></tr>
<tr><td>3-4 - Student is progressing and showing steady improvement in the skill area.</td></tr>
<tr><td>5-6 - Student is just meeting the expectations and showing basic competence in the skill area.</td></tr>
<tr><td>7-8 - Student is showing strong competence, meeting, and exceeding the expectations in the skill area.</td></tr></table></td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php endif; ?>
<?php if ((rc_compare(rc_left($subjectname, 2), "IB", 'is') && rc_compare($subjectname, "IB Service Learning 8", 'neq'))): ?><?php $ibdisplaydone = 0; ?>
<?php if (rc_compare($ib_onlydes, "Y", 'is')): ?>
<tr><td colspan="6" style="font-weight:bold;"><?= $subjectname ?> (<?= $lastname ?>, <?= $firstname ?>)</td></tr>
<tr><td colspan="6"><?= $ib_description ?></td></tr>
<?php $ibdisplaydone = 1; ?>
<?php endif; ?>
<?php if (rc_compare($ibdisplaydone, 0, 'is')): ?>
<tr><td colspan="6" style="font-weight:bold;"><?= $subjectname ?> (<?= $lastname ?>, <?= $firstname ?>)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Absences: <?= (($aperiod - $eperiod)) ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lates: <?= $lperiod ?></td></tr>
<tr><td colspan="5" rowspan="2" style="font-weight:bold;">Description of Learning:</td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="6"><?= $ib_description ?></td></tr>
<tr><td colspan="6"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr style="font-weight:bold;"><td colspan="2">Achievement Scores</td><td align="center" width="65">Criteria<br>Score (1-8)</td><td align="center" width="55">IB<br>Subject<br>Grade</td><td align="center" width="55">Mid-term<br>Mark<br>&nbsp;</td><td align="center" width="55">Mid-term<br>Letter<br>Grade</td></tr>
<tr><td valign="top" width="10">A:&nbsp;</td><td><?= $ib_a ?></td><td align="center"><?php if (rc_compare($mreading, "", 'neq')): ?><?= floor($mreading) ?><?php endif; ?></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><?php if (rc_compare(rc_listfind($thegradelist, $ltrgrademidterm), 0, 'neq')): ?><?= $ltrgrademidterm ?><?php else: ?><?= $ibmgrade ?><?php endif; ?></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><?php if (rc_compare($grademidterm, 0, 'gte')): ?><?= $grademidterm ?>%<?php endif; ?></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><?php if ((rc_compare(trim($ltrgrademidterm), "IP", 'is') || rc_compare(trim($ltrgrademidterm), "F", 'is'))): ?>I<?php else: ?><?= $ltrgrademidterm ?><?php endif; ?></td></tr>
<tr><td valign="top">B:&nbsp;</td><td><?= $ib_b ?></td><td align="center"><?php if (rc_compare($mwriting, "", 'neq')): ?><?= floor($mwriting) ?><?php endif; ?></td></tr>
<tr><td valign="top">C:&nbsp;</td><td><?= $ib_c ?></td><td align="center"><?php if (rc_compare($mspeaking, "", 'neq')): ?><?= floor($mspeaking) ?><?php endif; ?></td></tr>
<?php if (rc_compare($ib_d, "", 'neq')): ?><tr><td valign="top">D:&nbsp;</td><td><?= $ib_d ?></td><td align="center"><?php if (rc_compare($mlistening, "", 'neq')): ?><?= floor($mlistening) ?><?php endif; ?></td></tr><?php endif; ?>
</table></td></tr>
<tr><td colspan="5" rowspan="2" style="font-weight:bold;">Teacher's Comment:</td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="6"><p><?= rc_replace($commentmidterm, chr(10), "</p><p>", "all") ?></p></td></tr>
<?php endif; ?>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php else: ?>
<?php if (rc_compare($aepcount, 2, 'lte')): ?><?php $aepcount = 3; ?>
<tr align="center" style="font-weight:bold;"><td align="left" width="250">Course Name</td><td width="220">&nbsp;</td><td>Total</td><td>Total</td><td>Mid-term</td><td>Letter</td></tr>
<tr align="center" style="font-weight:bold;"><td align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Teacher's Name</td><td>&nbsp;</td><td>Absences</td><td>Lates</td><td>Mark</td><td>Grade</td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php endif; ?>
<?php if ((rc_contains($subjectname, "Daily Physical Activity"))): ?>

<?php elseif ((rc_contains($subjectname, "ZZZ"))): ?>
<tr align="center"><td align="left" colspan="5" style="font-weight:bold;"><?= rc_replace($subjectname, "ZZZ", "Co-curricular:") ?></td><td><?php if ((rc_contains("WLI", trim($ltrgrademidterm)))): ?><?= $ltrgrademidterm ?><?php endif; ?></td></tr>
<tr><td style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $lastname ?>, <?= $firstname ?></td></tr>
<tr><td colspan="6"><p><?= rc_replace($commentmidterm, chr(10), "</p><p>", "all") ?></p></td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php else: ?>
<tr align="center"><td align="left"<?php if ((rc_compare(rc_left($subjectname, 3), "AEP", 'neq') && rc_compare($subjectname, "IB Service Learning 8", 'neq'))): ?> colspan="2"<?php endif; ?> style="font-weight:bold;"><?= rc_replace($subjectname, "ZZZ", "Co-curricular:") ?><?php if (rc_compare($credit, 0, 'neq')): ?> (<?= (($calculationCredit * 4)) ?> credits)<?php endif; ?></td>
<?php if (rc_compare(rc_left($subjectname, 3), "AEP", 'is')): ?>
<td><table width="200" border="1" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;border: 1px solid black;border-collapse: collapse;">
<tr align="center"><td width="50">Reading</td><td width="50">Writing</td><td width="50">Speaking</td><td width="50">Listening</td></tr>
<tr align="center"><td><?= $mreading ?></td><td><?= $mwriting ?></td><td><?= $mspeaking ?></td><td><?= $mlistening ?></td></tr>
</table></td>
<?php elseif (rc_compare($subjectname, "IB Service Learning 8", 'is')): ?>
<td><table width="200" border="1" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;border: 1px solid black;border-collapse: collapse;">
<tr align="center"><td width="50">Mindset</td><td width="50">Progress</td><td width="50">Participation</td><td width="50">Work Habits</td></tr>
<tr align="center" height="11"><td><?php if (rc_compare($mreading, "", 'neq')): ?><?= rc_number($mreading, "0.0") ?><?php endif; ?></td><td><?php if (rc_compare($mwriting, "", 'neq')): ?><?= rc_number($mwriting, "0.0") ?><?php endif; ?></td><td><?php if (rc_compare($mspeaking, "", 'neq')): ?><?= rc_number($mspeaking, "0.0") ?><?php endif; ?></td><td><?php if (rc_compare($mlistening, "", 'neq')): ?><?= rc_number($mlistening, "0.0") ?><?php endif; ?></td></tr>
</table></td>
<?php endif; ?><td><?= (($aperiod - $eperiod)) ?></td><td><?= $lperiod ?></td><td><?php if ((((((((((((((rc_compare(trim($ltrgrademidterm), "E", 'neq') && rc_compare(trim($ltrgrademidterm), "L", 'neq')) && rc_compare(trim($ltrgrademidterm), "N/A", 'neq')) && rc_compare(trim($ltrgrademidterm), "NC", 'neq')) && rc_compare(trim($ltrgrademidterm), "NM", 'neq')) && rc_compare(trim($ltrgrademidterm), "RM", 'neq')) && rc_compare(trim($ltrgrademidterm), "W", 'neq')) && rc_compare($grademidterm, "", 'neq')) && rc_compare($grademidterm, (-1), 'neq')) && rc_compare(rc_left($subjectname, 3), "AEP", 'neq')) && rc_compare(rc_left($subjectname, 2), "IB", 'neq')) && rc_compare(rc_left($subjectname, 8), "Saturday", 'neq')) && (!rc_contains($subjectname, "Numeracy Assessment"))) && (!rc_contains($subjectname, "Literacy Assessment")))): ?><?php $soa = ($soa + (($grademidterm * $calculationCredit) * 4)); ?><?php $tcredit = ($tcredit + $calculationCredit); ?><?php if (rc_compare(trim($ltrgrademidterm), "A", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 4)); ?><?php elseif (rc_compare(trim($ltrgrademidterm), "B", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 3)); ?><?php elseif (rc_compare(trim($ltrgrademidterm), "C+", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 2.5)); ?><?php elseif (rc_compare(trim($ltrgrademidterm), "C", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 2)); ?><?php elseif (rc_compare(trim($ltrgrademidterm), "C-", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 1)); ?><?php endif; ?><?php endif; ?><?php if (rc_compare(rc_left($subjectname, 3), "AEP", 'is')): ?>N/A<?php elseif (rc_compare($subjectname, "IB Service Learning 8", 'is')): ?>&nbsp;<?php elseif (rc_compare($grademidterm, 0, 'gte')): ?><?= $grademidterm ?>%<?php endif; ?></td><td><?php if ((rc_contains("WLI", trim($ltrgrademidterm)))): ?><?= $ltrgrademidterm ?><?php elseif ((rc_compare(trim($ltrgrademidterm), "IP", 'is') || rc_compare(trim($ltrgrademidterm), "F", 'is'))): ?>I<?php elseif (rc_compare(rc_left($subjectname, 3), "AEP", 'is')): ?>N/A<?php elseif (rc_compare($subjectname, "IB Service Learning 8", 'is')): ?>&nbsp;<?php else: ?><?= $ltrgrademidterm ?><?php endif; ?></td></tr>
<tr><td valign="top" style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $lastname ?>, <?= $firstname ?></td></tr>
<tr><td colspan="6"><p><?= rc_replace($commentmidterm, chr(10), "</p><p>", "all") ?></p></td></tr>
<tr><td colspan="6"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php endif; ?>
<?php endif; ?>
<?php endforeach; ?>
<tr><td>&nbsp;</td></tr>
<tr><td rowspan="6" valign="bottom"></td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td><td colspan="3">Student Overall Average:</td><td align="center"><?php if (rc_compare($soa, 0, 'is')): ?><?php else: ?><?= round((($soa / ($tcredit * 4)))) ?>% (<?php if (rc_compare(round((($soa / ($tcredit * 4)))), 86, 'gte')): ?>A<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 73, 'gte')): ?>B<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 67, 'gte')): ?>C+<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 60, 'gte')): ?>C<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 50, 'gte')): ?>C-<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 0, 'gte')): ?>F<?php endif; ?>)<?php endif; ?></td></tr>
<tr><td>&nbsp;</td><td colspan="3"><?php if ((!rc_contains($report['pattended'], "AEP"))): ?>GPA: </td><td align="center"><?php if (rc_compare($tcredit, 0, 'neq')): ?><?= rc_decimal((($gpa / $tcredit))) ?><?php else: ?>N/A<?php endif; ?> <?php endif; ?></td></tr>
<tr><td><?php if (rc_compare($soa, 0, 'neq')): ?><?php if (rc_compare(floor((($soa / ($tcredit * 4)))), 86, 'gte')): ?>Honour Roll Standing<?php endif; ?><?php endif; ?>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>

<?php elseif (rc_compare($term, "Final", 'is')): ?>
<table width="720" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;page-break-after: always;">
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php $numrow = 0; ?><?php $gpa = 0; ?><?php $tcredit = 0; ?><?php $soa = 0; ?><?php $aepcount = 0; ?><?php $ibcount = 0; ?>
<?php foreach ($reports as $course): extract($course, EXTR_OVERWRITE); $calculationCredit = ((float)$course['credit'] === 0.0 && (float)($course['usecreditoverride'] ?? 0) === 1.0) ? 1 : $course['credit']; ?>
<?php if ((rc_compare(rc_left($subjectname, 3), "AEP", 'is') && rc_compare($aepcount, 0, 'is'))): ?><?php $aepcount = 1; ?><?php endif; ?>
<?php if ((rc_compare(rc_left($subjectname, 2), "IB", 'is') && rc_compare($ibcount, 0, 'is'))): ?><?php $ibcount = 1; ?><?php endif; ?>
<?php endforeach; ?>
<?php foreach ($reports as $course): extract($course, EXTR_OVERWRITE); $calculationCredit = ((float)$course['credit'] === 0.0 && (float)($course['usecreditoverride'] ?? 0) === 1.0) ? 1 : $course['credit']; ?>
<?php $numrow = ($numrow + 2); ?><?php $lperiod = ($mlate + $flate); ?><?php $aperiod = ($mabsence + $fabsence); ?><?php $eperiod = ($mexcuse + $fexcuse); ?><?php $totalperiods = $ftotalperiods; ?>
<?php if (rc_compare($aepcount, 1, 'is')): ?><?php $aepcount = 2; ?>
<tr><td colspan="7"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;"><tr><td colspan="2">AEP achievement mid-term score explanatory notes:</td><td width="34%">AEP achievement final average score:</td></tr>
<tr><td valign="top">The student is:&nbsp;</td><td><table border="0" cellspacing="0" cellpadding="1" style="font-size:6pt;border: 1px solid black;border-collapse: collapse;">
<tr><td>1</td><td>&nbsp;&nbsp;not meeting the expectations of the skill area</td></tr>
<tr><td>1.5</td><td>&nbsp;&nbsp;showing minimal progress in the skill area</td></tr>
<tr><td>2</td><td>&nbsp;&nbsp;progressing and demonstrating some improvements in the skill area</td></tr>
<tr><td>2.5</td><td>&nbsp;&nbsp;demonstrating steady improvement in the skill area</td></tr>
<tr><td>3</td><td>&nbsp;&nbsp;just meeting the expectations by demonstrating basic competence in the skill area</td></tr>
<tr><td>3.5</td><td>&nbsp;&nbsp;demonstrating stronger competence in the skill area</td></tr>
<tr><td>4</td><td>&nbsp;&nbsp;exceeding the expectations by demonstrating strong ability in the skill area</td></tr>
</table></td><td valign="top"><table border="0" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td>1-2.89</td><td>: I</td><td width="15">&nbsp;</td><td>2.9-3.49</td><td>: C pass</td><td width="15">&nbsp;</td><td>3.5-3.74</td><td>: B</td><td width="15">&nbsp;</td><td>3.75-4</td><td>: A</td></tr>
</table></td></tr></table></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php endif; ?>
<?php if (rc_compare($ibcount, 1, 'is')): ?><?php $ibcount = 2; ?>
<tr><td colspan="7"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td>International Baccalaureate (IB) Middle Years Program (MYP) Year 3 (grade 8), Year 4 (grade 9) and Year 5 (grade 10) are mainly assessed by four criteria A, B, C and D in each subject group, as listed below. Student is given a score of 1 to 8, with 8 being the highest:</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td>1-2 - Student is not meeting the expectations or showing minimal progress in the skill area.</td></tr>
<tr><td>3-4 - Student is progressing and showing steady improvement in the skill area.</td></tr>
<tr><td>5-6 - Student is just meeting the expectations and showing basic competence in the skill area.</td></tr>
<tr><td>7-8 - Student is showing strong competence, meeting, and exceeding the expectations in the skill area.</td></tr></table></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php endif; ?>
<?php if ((rc_compare(rc_left($subjectname, 2), "IB", 'is') && rc_compare($subjectname, "IB Service Learning 8", 'neq'))): ?><?php $ibdisplaydone = 0; ?>
<?php if (rc_compare($ib_onlydes, "Y", 'is')): ?>
<tr><td colspan="7" style="font-weight:bold;"><?= $subjectname ?> (<?= $lastname ?>, <?= $firstname ?>)</td></tr>
<tr><td colspan="7"><?= $ib_description ?></td></tr>
<?php $ibdisplaydone = 1; ?>
<?php endif; ?>
<?php if (rc_compare($ibdisplaydone, 0, 'is')): ?>
<tr><td colspan="7" style="font-weight:bold;"><?= $subjectname ?> (<?= $lastname ?>, <?= $firstname ?>)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Absences: <?= (($aperiod - $eperiod)) ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lates: <?= $lperiod ?></td></tr>
<tr><td colspan="6" rowspan="2" style="font-weight:bold;">Description of Learning:</td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="7"><?= $ib_description ?></td></tr>
<tr><td colspan="7"><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:9pt;font-family: Arial, Helvetica, sans-serif;">
<tr style="font-weight:bold;"><td colspan="2">Achievement Scores</td><td align="center" width="65">Criteria<br>Score (1-8)</td><td align="center" width="55">IB<br>Subject<br>Grade</td><td align="center" width="55">Final<br>Mark<br>&nbsp;</td><td align="center" width="55">Final<br>Letter<br>Grade</td></tr>
<tr><td valign="top" width="10">A:&nbsp;</td><td><?= $ib_a ?></td><td align="center"><?php if (rc_compare($freading, "", 'neq')): ?><?= floor($freading) ?><?php endif; ?></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><?php if (rc_compare(rc_listfind($thegradelist, $ltrgradefinal), 0, 'neq')): ?><?= $ltrgradefinal ?><?php else: ?><?= $ibfgrade ?><?php endif; ?></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><?php if (rc_compare($gradefinal, 0, 'gte')): ?><?= $gradefinal ?>%<?php endif; ?></td><td align="center" valign="middle" rowspan="4" height="100%" style="font-weight:bold;"><?= $ltrgradefinal ?></td></tr>
<tr><td valign="top">B:&nbsp;</td><td><?= $ib_b ?></td><td align="center"><?php if (rc_compare($fwriting, "", 'neq')): ?><?= floor($fwriting) ?><?php endif; ?></td></tr>
<tr><td valign="top">C:&nbsp;</td><td><?= $ib_c ?></td><td align="center"><?php if (rc_compare($fspeaking, "", 'neq')): ?><?= floor($fspeaking) ?><?php endif; ?></td></tr>
<?php if (rc_compare($ib_d, "", 'neq')): ?><tr><td valign="top">D:&nbsp;</td><td><?= $ib_d ?></td><td align="center"><?php if (rc_compare($flistening, "", 'neq')): ?><?= floor($flistening) ?><?php endif; ?></td></tr><?php endif; ?>
</table></td></tr>
<tr><td colspan="6" rowspan="2" style="font-weight:bold;">Teacher's Comment:</td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="7"><p><?= rc_replace($commentfinal, chr(10), "</p><p>", "all") ?></p></td></tr>
<?php if ((rc_contains($subjectname, "IB Interdisciplinary Unit"))): ?>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="7">Remark: Please note that assessment of Interdisciplinary Unit is only reported in the final Report Card. It's achievement scores are different from other subjects with only three criteria.</td></tr>
<?php endif; ?>
<?php endif; ?>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php else: ?>
<?php if (rc_compare($aepcount, 2, 'lte')): ?><?php $aepcount = 3; ?>
<tr align="center" style="font-weight:bold;"><td align="left" width="260">Course Name</td><td width="260">&nbsp;</td><td width="48">Total</td><td width="48">Total</td><td width="48">Mid-term</td><td width="48">Final</td><td width="48">Final Letter</td></tr>
<tr align="center" style="font-weight:bold;"><td align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Teacher's Name</td><td>&nbsp;</td><td>Absences</td><td>Lates</td><td>Mark</td><td>Mark</td><td>Grade</td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php endif; ?>
<?php if ((rc_contains($subjectname, "Daily Physical Activity"))): ?>
<tr align="center"><td align="left" colspan="6" style="font-weight:bold;"><?= rc_replace($subjectname, "ZZZ", "Co-curricular:") ?></td><td><?= $ltrgradefinal ?></td></tr>
<tr><td style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $lastname ?>, <?= $firstname ?></td><td colspan="6"><p><?= rc_replace($commentfinal, chr(10), "</p><p>", "all") ?></p></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php elseif ((rc_contains($subjectname, "ZZZ"))): ?>
<tr align="center"><td align="left" colspan="4" style="font-weight:bold;"><?= rc_replace($subjectname, "ZZZ", "Co-curricular:") ?></td><td><?php if ((rc_contains("WLI", trim($ltrgrademidterm)))): ?><?= $ltrgrademidterm ?><?php endif; ?></td><td></td><td><?php if ((rc_contains("WLI", trim($ltrgradefinal)))): ?><?= $ltrgradefinal ?><?php endif; ?></td></tr>
<tr><td style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $lastname ?>, <?= $firstname ?></td></tr>
<tr><td colspan="7"><p><?= rc_replace($commentfinal, chr(10), "</p><p>", "all") ?></p></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php $numrow = ($numrow - 1); ?>
<?php else: ?>
<tr align="center"><td align="left"<?php if ((rc_compare(rc_left($subjectname, 3), "AEP", 'neq') && rc_compare($subjectname, "IB Service Learning 8", 'neq'))): ?> colspan="2"<?php endif; ?> style="font-weight:bold;"><?= rc_replace($subjectname, "ZZZ", "Co-curricular:") ?><?php if (rc_compare($credit, 0, 'neq')): ?> (<?= (($calculationCredit * 4)) ?> credits)<?php endif; ?></td>
<?php if (rc_compare(rc_left($subjectname, 3), "AEP", 'is')): ?>
<td><table width="100%" border="1" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;border: 1px solid black;border-collapse: collapse;">
<tr align="center"><td colspan="2">&nbsp;</td><td colspan="2">Reading</td><td colspan="2">Writing</td><td colspan="2">Speaking</td><td colspan="2">Listening</td><td>Final Average<br>Score</td></tr>
<tr align="center"><td>Mid-term</td><td style="font-size:7pt;font-weight:bold;">Final</td><td width="15"><?= $mreading ?></td><td style="font-size:7pt;font-weight:bold;" width="15"><?= $freading ?></td><td width="15"><?= $mwriting ?></td><td style="font-size:7pt;font-weight:bold;" width="15"><?= $fwriting ?></td><td width="15"><?= $mspeaking ?></td><td style="font-size:7pt;font-weight:bold;" width="15"><?= $fspeaking ?></td><td width="15"><?= $mlistening ?></td><td style="font-size:7pt;font-weight:bold;" width="15"><?= $flistening ?></td><td style="font-size:7pt;font-weight:bold;"><?= rc_decimal($aepgradefinal) ?></td></tr>
</table></td>
<?php elseif (rc_compare($subjectname, "IB Service Learning 8", 'is')): ?>
<td><table width="250" border="1" cellspacing="0" cellpadding="0" style="font-size:6pt;font-family: Arial, Helvetica, sans-serif;border: 1px solid black;border-collapse: collapse;">
<tr align="center"><td colspan="2">&nbsp;</td><td colspan="2">Mindset</td><td colspan="2">Progress</td><td colspan="2">Participation</td><td colspan="2">Work Habits</td></tr>
<tr align="center"><td>Mid-term</td><td style="font-size:7pt;font-weight:bold;">Final</td><td><?php if (rc_compare($mreading, "", 'neq')): ?><?= rc_number($mreading, "0.0") ?><?php endif; ?></td><td style="font-size:7pt;font-weight:bold;"><?php if (rc_compare($freading, "", 'neq')): ?><?= rc_number($freading, "0.0") ?><?php endif; ?></td><td><?php if (rc_compare($mwriting, "", 'neq')): ?><?= rc_number($mwriting, "0.0") ?><?php endif; ?></td><td style="font-size:7pt;font-weight:bold;"><?php if (rc_compare($fwriting, "", 'neq')): ?><?= rc_number($fwriting, "0.0") ?><?php endif; ?></td><td><?php if (rc_compare($mspeaking, "", 'neq')): ?><?= rc_number($mspeaking, "0.0") ?><?php endif; ?></td><td style="font-size:7pt;font-weight:bold;"><?php if (rc_compare($fspeaking, "", 'neq')): ?><?= rc_number($fspeaking, "0.0") ?><?php endif; ?></td><td><?php if (rc_compare($mlistening, "", 'neq')): ?><?= rc_number($mlistening, "0.0") ?><?php endif; ?></td><td style="font-size:7pt;font-weight:bold;"><?php if (rc_compare($flistening, "", 'neq')): ?><?= rc_number($flistening, "0.0") ?><?php endif; ?></td></tr>
</table></td>
<?php endif; ?><td><?= (($aperiod - $eperiod)) ?></td><td><?= $lperiod ?></td><td><?php if ((rc_contains("WLI", trim($ltrgrademidterm)))): ?><?= $ltrgrademidterm ?><?php elseif (rc_compare(rc_left($subjectname, 3), "AEP", 'is')): ?>N/A<?php elseif (rc_compare($subjectname, "IB Service Learning 8", 'is')): ?>&nbsp;<?php elseif (rc_compare($grademidterm, 0, 'gte')): ?><?= $grademidterm ?>%<?php else: ?><?= $ltrgrademidterm ?><?php endif; ?></td><td><?php if ((((((((((((((rc_compare(trim($ltrgradefinal), "E", 'neq') && rc_compare(trim($ltrgradefinal), "L", 'neq')) && rc_compare(trim($ltrgradefinal), "N/A", 'neq')) && rc_compare(trim($ltrgradefinal), "NC", 'neq')) && rc_compare(trim($ltrgradefinal), "NM", 'neq')) && rc_compare(trim($ltrgradefinal), "RM", 'neq')) && rc_compare(trim($ltrgradefinal), "W", 'neq')) && rc_compare($gradefinal, "", 'neq')) && rc_compare($gradefinal, (-1), 'neq')) && rc_compare(rc_left($subjectname, 3), "AEP", 'neq')) && rc_compare(rc_left($subjectname, 2), "IB", 'neq')) && rc_compare(rc_left($subjectname, 8), "Saturday", 'neq')) && (!rc_contains($subjectname, "Numeracy Assessment"))) && (!rc_contains($subjectname, "Literacy Assessment")))): ?><?php $tcredit = ($tcredit + $calculationCredit); ?><?php if ((rc_compare(rc_left($subjectname, 3), "AEP", 'is') && rc_compare($aepgradefinal, "", 'neq'))): ?><?php if (rc_compare($aepgradefinal, 4, 'is')): ?><?php $soa = ($soa + 95); ?><?php elseif (rc_compare($aepgradefinal, 3.75, 'gte')): ?><?php $soa = ($soa + 85); ?><?php elseif (rc_compare($aepgradefinal, 3.5, 'gte')): ?><?php $soa = ($soa + 75); ?><?php elseif (rc_compare($aepgradefinal, 3.25, 'gte')): ?><?php $soa = ($soa + 65); ?><?php elseif (rc_compare($aepgradefinal, 3, 'gte')): ?><?php $soa = ($soa + 55); ?><?php elseif (rc_compare($aepgradefinal, 2.75, 'gte')): ?><?php $soa = ($soa + 45); ?><?php elseif (rc_compare($aepgradefinal, 2.25, 'gte')): ?><?php $soa = ($soa + 42.5); ?><?php elseif (rc_compare($aepgradefinal, 2, 'gte')): ?><?php $soa = ($soa + 40); ?><?php elseif (rc_compare($aepgradefinal, 1.75, 'gte')): ?><?php $soa = ($soa + 35); ?><?php elseif (rc_compare($aepgradefinal, 1.25, 'gte')): ?><?php $soa = ($soa + 32.5); ?><?php else: ?><?php $soa = ($soa + 30); ?><?php endif; ?><?php elseif (rc_compare($gradefinal, 0, 'gte')): ?><?php $soa = ($soa + (($gradefinal * $calculationCredit) * 4)); ?><?php endif; ?><?php if (rc_compare(trim($ltrgradefinal), "A", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 4)); ?><?php elseif (rc_compare(trim($ltrgradefinal), "B", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 3)); ?><?php elseif (rc_compare(trim($ltrgradefinal), "C+", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 2.5)); ?><?php elseif (rc_compare(trim($ltrgradefinal), "C", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 2)); ?><?php elseif (rc_compare(trim($ltrgradefinal), "C-", 'is')): ?><?php $gpa = ($gpa + ($calculationCredit * 1)); ?><?php endif; ?><?php endif; ?><?php if (rc_compare(rc_left($subjectname, 3), "AEP", 'is')): ?><?= rc_decimal($aepgradefinal) ?><?php elseif (rc_compare($subjectname, "IB Service Learning 8", 'is')): ?>&nbsp;<?php elseif (rc_compare($gradefinal, 0, 'gte')): ?><?= $gradefinal ?>%<?php endif; ?></td><td><?php if ((rc_contains("WLI", trim($ltrgradefinal)))): ?><?= $ltrgradefinal ?><?php elseif (rc_compare($subjectname, "IB Service Learning 8", 'is')): ?>&nbsp;<?php else: ?><?= $ltrgradefinal ?><?php endif; ?></td></tr>
<tr><td valign="top" style="font-weight:bold;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?= $lastname ?>, <?= $firstname ?></td></tr>
<tr><td colspan="7"><p><?= rc_replace($commentfinal, chr(10), "</p><p>", "all") ?></p></td></tr>
<tr><td colspan="7"><hr size="0.1" width="100%" color="Black"></td></tr>
<?php endif; ?>
<?php endif; ?>
<?php endforeach; ?>

<tr><td>&nbsp;</td></tr>
<tr><td rowspan="6" valign="bottom"></td><td>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td colspan="4" align="right">Student Overall Average:</td><td align="center" colspan="2"><?php if (rc_compare($soa, 0, 'is')): ?><?php else: ?><?= round((($soa / ($tcredit * 4)))) ?>% (<?php if (rc_compare(round((($soa / ($tcredit * 4)))), 86, 'gte')): ?>A<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 73, 'gte')): ?>B<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 67, 'gte')): ?>C+<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 60, 'gte')): ?>C<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 50, 'gte')): ?>C-<?php elseif (rc_compare(round((($soa / ($tcredit * 4)))), 0, 'gte')): ?>F<?php endif; ?>)<?php endif; ?></td></tr>
<tr><td colspan="3">&nbsp;</td><td align="right"><?php if ((!rc_contains($report['pattended'], "AEP"))): ?>GPA: </td><td colspan="2" align="center"><?php if (rc_compare($tcredit, 0, 'neq')): ?><?= rc_decimal((($gpa / $tcredit))) ?><?php else: ?>N/A<?php endif; ?> <?php endif; ?></td></tr>
<tr><td><?php if (rc_compare($soa, 0, 'neq')): ?><?php if (rc_compare(floor((($soa / ($tcredit * 4)))), 86, 'gte')): ?>Honour Roll Standing<?php endif; ?><?php endif; ?>&nbsp;</td></tr>
<tr><td>&nbsp;</td></tr>
</table>
<?php endif; ?>
<table width="720" border="1" cellspacing="0" cellpadding="0" style="border: 1px solid black;border-collapse: collapse;">
<tr><td><table width="100%" border="0" cellspacing="0" cellpadding="0" style="font-size:8pt;font-family: Arial, Helvetica, sans-serif;">
<tr><td colspan="8" style="font-size:8pt;font-family: Arial, Helvetica, sans-serif;">Grades are awarded on the following approved B.C. Ministry of Education Scale:</td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;A</td><td>: 86 - 100%</td><td>C</td><td>: 60 - 66%</td><td>W</td><td>: Withdrew</td><td>RM</td><td>: Requirements Met</td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;B</td><td>: 73 - 85%</td><td>C-</td><td>: 50 - 59%</td><td></td><td></td><td>NM</td><td>: Requirements Not Met</td></tr>
<tr><td>&nbsp;&nbsp;&nbsp;C+</td><td>: 67 - 72%</td><?php if (rc_compare($term, "midterm", 'is')): ?><td>I/IP</td><td>: In Progress</td><?php else: ?><td>F</td><td>: 0 - 49%</td><?php endif; ?><td></td><td></td><td>L</td><td>: Left School</td></tr>
<tr><td align="center" colspan="10" style="font-size:8pt;font-family: Arial, Helvetica, sans-serif;">Bodwell Honour Roll Standing is 86% (A) average or greater in 3 or more courses</td></tr>
</table></td></tr></table>
