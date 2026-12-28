<?php
// Name: Jessica Makafui Botsoe
// Student ID: 22449359

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('10987654', '  Ama Mensah  ');

// Valid scores
$validA = $record->addScore('DCIT 201', 84.5);
$validB = $record->addScore('DCIT 203', 72.0);

// Rejected cases (return false)
$overHundred = $record->addScore('MATH 205', 105.0);
$duplicate = $record->addScore('DCIT 201', 90.0);
$badFormat = $record->addScore('dcit201', 75.0);

echo "Added DCIT 201: " . ($validA ? 'true' : 'false') . PHP_EOL;
echo "Added DCIT 203: " . ($validB ? 'true' : 'false') . PHP_EOL;
echo "Score > 100 rejected: " . ($overHundred ? 'false' : 'true') . PHP_EOL;
echo "Duplicate rejected: " . ($duplicate ? 'false' : 'true') . PHP_EOL;
echo "Bad format rejected: " . ($badFormat ? 'false' : 'true') . PHP_EOL;

echo "Course count: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;
echo "DCIT 201 grade: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "DCIT 203 grade: " . $record->getGrade('DCIT 203') . PHP_EOL;
echo "DCIT 211 grade: " . $record->getGrade('DCIT 211') . PHP_EOL;

// 1. Empty name rejected
try {
    $record->setName('   ');
} catch (InvalidArgumentException|Throwable $e) {
    echo "Empty name caught: " . $e->getMessage() . PHP_EOL;
}

// 2. $scores cannot be accessed from outside
try {
    /** @noinspection PhpUndefinedFieldInspection */
    $scores = $record-> scores;
} catch (Error $e) {
    echo "External \$scores access caught: " . $e->getMessage() . PHP_EOL;
}

// 3. $studentId cannot be changed
try {
    /** @noinspection PhpReadonlyPropertyWriteInspection */
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "\$studentId mutation caught: " . $e->getMessage() . PHP_EOL;
}






