<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 4
declare(strict_types=1);

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}