<?php
// Name: Hafiz Alhassan | Student ID: 22461566 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ['Name' => 'Ama Mensah', 'ID' => '11000001', 'Score' => 85],
    ['Name' => 'Kofi Boateng', 'ID' => '11000002', 'Score' => 72],
    ['Name' => 'Efua Asante', 'ID' => '11000003', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-29'),
    new MarkdownExporter('Lab Scores', '2026-12-29'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-29');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
