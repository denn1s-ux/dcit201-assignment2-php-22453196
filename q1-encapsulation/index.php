<?php
// Name: Agbley Dennis Kwaku
// Student ID: 22453196
// Question 1: Encapsulation
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10912345', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

$tests = [
    ['DCIT 201', 85], ['MATH 223', 79.5], ['STAT 221', 44.5],
    ['DCIT 203', 105], ['DCIT 205', -1], ['DCIT 201', 70], ['dcit201', 60],
];
foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "\nScore for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'MATH 223', 'STAT 221', 'UGRC 110'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}
echo "\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
try {
    $record->studentId = '00000000';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
