<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q1 - Encapsulation

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22440801');
$record->setName('  Acheampong Jozzy  ');

echo 'Student ID: ' . $record->studentId . PHP_EOL;
echo 'Name: ' . $record->getName() . PHP_EOL;

echo 'DCIT 201: ' . ($record->addScore('DCIT 201', 82.5) ? 'added' : 'rejected') . PHP_EOL;
echo 'MATH 121: ' . ($record->addScore('MATH 121', 67) ? 'added' : 'rejected') . PHP_EOL;
echo 'ENGL 111: ' . ($record->addScore('ENGL 111', 74.5) ? 'added' : 'rejected') . PHP_EOL;

echo 'Score above 100: ' . ($record->addScore('STAT 112', 101) ? 'added' : 'rejected') . PHP_EOL;
echo 'Duplicate DCIT 201: ' . ($record->addScore('DCIT 201', 90) ? 'added' : 'rejected') . PHP_EOL;
echo 'Bad course code: ' . ($record->addScore('dcit 201', 88) ? 'added' : 'rejected') . PHP_EOL;

echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'MATH 121 grade: ' . $record->getGrade('MATH 121') . PHP_EOL;
echo 'ENGL 111 grade: ' . $record->getGrade('ENGL 111') . PHP_EOL;
echo 'STAT 112 grade: ' . $record->getGrade('STAT 112') . PHP_EOL;
echo 'DCIT 201 score: ' . $record->getScore('DCIT 201') . PHP_EOL;

try {
    new StudentRecord('123');
} catch (InvalidArgumentException $exception) {
    echo 'Invalid student ID rejected: ' . $exception->getMessage() . PHP_EOL;
}

$emptyRecord = new StudentRecord('87654321');
echo 'Empty record average: ' . number_format($emptyRecord->getAverage(), 2) . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $exception) {
    echo 'Empty name rejected: ' . $exception->getMessage() . PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $exception) {
    echo '$scores access rejected: ' . $exception->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Error $exception) {
    echo '$studentId change rejected: ' . $exception->getMessage() . PHP_EOL;
}
