<?php
declare(strict_types=1);

/**
 * Name: Midodzi Emmanuel Mawuli
 * Student ID: 22465369
 * Question: 4 - Test Program
 */

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = "{$dir}/{$basename}.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));

    return $path;
}

echo "=== Question 4: Report Exporters ===\n\n";

$rows = [
    ['StudentID' => '10987654', 'Name' => 'Kwame Mensah', 'LabScore' => 88],
    ['StudentID' => '10987655', 'Name' => 'Ama Osei', 'LabScore' => 94],
    ['StudentID' => '10987656', 'Name' => 'Yaw Boateng', 'LabScore' => 76],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-29');
$md  = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-29');

echo "--- CSV Output ---\n";
echo $csv->export($rows) . "\n";

echo "--- Markdown Output ---\n";
echo $md->export($rows) . "\n";

$csvPath = saveReport($csv, $rows, 'lab_scores');
$mdPath  = saveReport($md, $rows, 'lab_scores');

echo "Saved CSV to: {$csvPath}\n";
echo "Saved Markdown to: {$mdPath}\n\n";

// Test that ReportExporter cannot be instantiated
try {
    $exporter = new ReportExporter('Test', '2026-12-29');
} catch (Error $e) {
    echo "Caught expected error (instantiating abstract class): {$e->getMessage()}\n";
}