<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 4: Abstraction - index

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['student_id' => '22441301', 'name' => 'Wenaweme', 'lab' => 'Lab 1', 'score' => 18],
    ['student_id' => '22441302', 'name' => 'Ama', 'lab' => 'Lab 1', 'score' => 16],
    ['student_id' => '22441303', 'name' => 'Kwame', 'lab' => 'Lab 1', 'score' => 20],
];

$csv = new CsvExporter('Lab Scores', '2026-12-28');
$md = new MarkdownExporter('Lab Scores', '2026-12-28');

echo $csv->export($rows) . PHP_EOL . PHP_EOL;
echo $md->export($rows) . PHP_EOL . PHP_EOL;

echo 'Saved: ' . saveReport($csv, $rows, 'lab-scores') . PHP_EOL;
echo 'Saved: ' . saveReport($md, $rows, 'lab-scores') . PHP_EOL;

try {
    $report = new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}