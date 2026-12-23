<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 1

require_once __DIR__ . '/StudentRecord.php';

function show(string $action, bool $result): void
{
    echo $action . ': ' . ($result ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('DCIT 203, 72', $record->addScore('DCIT 203', 72));
show('MATH 223, 64', $record->addScore('MATH 223', 64));
show('DCIT 205, 120 (above 100)', $record->addScore('DCIT 205', 120));
show('DCIT 205, -5 (below 0)', $record->addScore('DCIT 205', -5));
show('DCIT 201, 90 (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201, 70 (bad format)', $record->addScore('dcit201', 70));

echo 'Score for DCIT 201: ' . $record->getScore('DCIT 201') . PHP_EOL;
echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'DCIT 205'] as $course) {
    echo "Grade for $course: " . $record->getGrade($course) . PHP_EOL;
}

$record->setName('  Ama Serwaa Mensah ');
echo 'New name: ' . $record->getName() . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('1234', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
