<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q4 - Abstraction

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $path = $outputDirectory . '/' . $basename . '.' . $exporter->getFileExtension();
    file_put_contents($path, $exporter->export($rows));

    return $path;
}

$rows = [
    ['Student ID' => '22440801', 'Name' => 'Acheampong Jozzy', 'Score' => 82.5],
    ['Student ID' => '22440802', 'Name' => 'Ama Mensah', 'Score' => 74],
    ['Student ID' => '22440803', 'Name' => 'Kofi Boateng', 'Score' => 91],
];

$csv = new CsvExporter('Lab Scores', '2026-12-26');
$markdown = new MarkdownExporter('Lab Scores', '2026-12-26');

$csvOutput = $csv->export($rows);
$markdownOutput = $markdown->export($rows);

echo "CSV export:" . PHP_EOL . $csvOutput . PHP_EOL . PHP_EOL;
echo "Markdown export:" . PHP_EOL . $markdownOutput . PHP_EOL . PHP_EOL;

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab_scores') . PHP_EOL;
echo 'Saved Markdown: ' . saveReport($markdown, $rows, 'lab_scores') . PHP_EOL;

try {
    new ReportExporter('Lab Scores', '2026-12-26');
} catch (Error $exception) {
    echo 'ReportExporter instantiation rejected: ' . $exception->getMessage() . PHP_EOL;
}
