<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 4
declare(strict_types=1);

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string {
        return implode(",", $row);
    }

    public function getFileExtension(): string {
        return "csv";
    }
}