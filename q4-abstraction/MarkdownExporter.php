<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 4
declare(strict_types=1);

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        $line = "| " . implode(" | ", $columns) . " |";

        return "# {$this->title}\n\n$line\n";
    }

    protected function formatRow(array $row): string {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string {
        return "md";
    }
}