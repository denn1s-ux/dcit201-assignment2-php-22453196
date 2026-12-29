<?php
// Name: Agbley Dennis Kwaku
// Student ID: 22453196
// Question 4: Abstraction
declare(strict_types=1);

require __DIR__ . '/exporters.php';

$rows = [
    ['Student ID' => '10912345', 'Name' => 'Ama Akuffo', 'Score' => 85],
    ['Student ID' => '10954321', 'Name' => 'Asantewaa Agbley', 'Score' => 72.5],
    ['Student ID' => '10967890', 'Name' => 'Amoakowaa Dennis', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-27'),
    new MarkdownExporter('Lab Scores', '2026-12-27'),
];
foreach ($exporters as $exporter) {
    echo $exporter->export($rows), "\n";
    echo 'Saved to ', saveReport($exporter, $rows, 'lab-scores'), "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-27');
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
