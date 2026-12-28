<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 4
declare(strict_types=1);

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable {
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date) {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string {
        return "Records: $count. " . $this->stamp($this->date);
    }

    final public function export(array $rows): string {
        $columns = $rows ? array_keys($rows[0]) : [];
        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        return $output . "\n" . $this->formatFooter(count($rows)) . "\n";
    }
}