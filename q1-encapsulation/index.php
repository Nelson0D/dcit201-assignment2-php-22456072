<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 1

declare(strict_types=1);

require_once "StudentRecord.php";

$record = new StudentRecord("22456072", "Nelson");

$tests = [
    ["DCIT 201", 90],
    ["MATH 223", 85],
    ["DCIT 203", 80],
    ["MATH 225", 120],
    ["DCIT 201", 70],
    ["cbas210", 70],
];

foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? "Added" : "Rejected";
    echo "$code ($score): $result" . "\n";
}

echo "Average: " . $record->getAverage(). "\n";

foreach (["DCIT 201", "MATH 223", "DCIT 205"] as $code) {
    echo "$code grade: " . $record->getGrade($code) . "\n";
}

try {
    $record->setName("  ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

