<?php
// Small compatibility helpers for the original ColdFusion report calculations.
function rc_left($value, $length) { return substr((string)$value, 0, $length); }
function rc_contains($value, $part) { return stripos((string)$value, (string)$part) !== false; }
function rc_compare($a, $b, $operator) {
    if (is_int($a) || is_float($a) || is_int($b) || is_float($b)) {
        $a = (float)$a; $b = (float)$b;
    } else { $a = strtolower((string)$a); $b = strtolower((string)$b); }
    switch ($operator) {
        case 'is': return $a == $b;
        case 'neq': return $a != $b;
        case 'gte': return $a >= $b;
        case 'lte': return $a <= $b;
        case 'gt': return $a > $b;
        case 'lt': return $a < $b;
    }
    throw new InvalidArgumentException('Invalid comparison');
}
function rc_decimal($number) { return number_format((float)$number, 2, '.', ','); }
function rc_number($number, $mask) { return number_format((float)$number, 1, '.', ''); }
function rc_listfind($list, $value) {
    $index = array_search((string)$value, explode(',', $list), true);
    return $index === false ? 0 : $index + 1;
}
function rc_replace($value, $search, $replacement, $scope = '') {
    $value = (string)$value;
    if (strtolower($scope) === 'all') return str_replace($search, $replacement, $value);
    $pos = strpos($value, $search);
    return $pos === false ? $value : substr_replace($value, $replacement, $pos, strlen($search));
}
function rc_date($value, $mask) {
    $date = $value instanceof DateTimeInterface ? $value : new DateTimeImmutable($value);
    return $date->format(strpos($mask, ',') !== false ? 'F, Y' : 'F Y');
}
function renderExtraReportcard(array $student, array $reports, $term) {
    if (!$reports) throw new RuntimeException('Student has no reportable courses in the current semester.');
    $report = $reports[0];
    $thegradelist = 'IP,I,L,W';
    $gpa = $tcredit = $soa = $aepcount = $ibcount = 0;
    foreach ($reports as $course) {
        if (rc_left($course['subjectname'], 3) === 'AEP') $aepcount = 1;
        if (rc_left($course['subjectname'], 2) === 'IB') $ibcount = 1;
    }
    ob_start();
    try {
        require __DIR__ . '/reportcard-template.php';
        return str_replace("\0", '', ob_get_clean());
    } catch (Throwable $error) { ob_end_clean(); throw $error; }
}
