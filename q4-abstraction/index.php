<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Lab' => 'Lab 1', 'Score' => 18],
    ['Student' => 'Kofi Boateng', 'Lab' => 'Lab 1', 'Score' => 15],
    ['Student' => 'Efua Asante', 'Lab' => 'Lab 1', 'Score' => 20],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-23'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-23'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-23');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
