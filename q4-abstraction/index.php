<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 4
declare(strict_types=1);

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$rows = [
  ["Name" => "Kojo Mensah", "ID" => "10000001", "Score" => 85],
  ["Name" => "Kofi Boateng", "ID" => "10000002", "Score" => 75],
  ["Name" => "Nana Yaw", "ID" => "10000003", "Score" => 67],
];

$date = date("2026-12-28");
$exporters = [
    new CsvExporter("Student Scores", $date),
    new MarkdownExporter("Student Scores", $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo "Saved: " . saveReport($exporter, $rows, "student_scores") . "\n";
}
try {
   new ReportExporter("Test", $date);
} catch(Error $e) {
    echo $e->getMessage() . "\n";
}