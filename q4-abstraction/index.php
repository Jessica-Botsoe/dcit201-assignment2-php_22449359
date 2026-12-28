<?php

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10987654', 'Name' => 'Ama Mensah', 'Score' => 84.5, 'Grade' => 'A'],
    ['Student ID' => '10987655', 'Name' => 'Kwame Boateng', 'Score' => 72.0, 'Grade' => 'B'],
    ['Student ID' => '10987656', 'Name' => 'Efua Darko', 'Score' => 66.5, 'Grade' => 'C+'],
];

$csvExporter = new CsvExporter('DCIT 201 Lab 2 Scores', '2026-12-28');
$mdExporter = new MarkdownExporter('DCIT 201 Lab 2 Scores', '2026-12-28');

echo '=== CSV Export ===' . PHP_EOL;
$csvOutput = $csvExporter->export($rows);
echo $csvOutput . PHP_EOL;

echo '=== Markdown Export ===' . PHP_EOL;
$mdOutput = $mdExporter->export($rows);
echo $mdOutput . PHP_EOL;

$csvPath = saveReport($csvExporter, $rows, 'lab2-scores');
$mdPath = saveReport($mdExporter, $rows, 'lab2-scores');

echo "Saved CSV: {$csvPath}" . PHP_EOL;
echo "Saved Markdown: {$mdPath}" . PHP_EOL;

echo PHP_EOL . '=== Abstract Class Instantiation Check ===' . PHP_EOL;
try {
    /** @noinspection PhpAbstractClassInstantiationInspection */
    new ReportExporter('Invalid', '2026-12-28');
} catch (Error $e) {
    echo 'Caught ReportExporter instantiation: ' . $e->getMessage() . PHP_EOL;
}

