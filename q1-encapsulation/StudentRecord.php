<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 1

declare(strict_types=1);

class StudentRecord {
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if(strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }
    $this->setName($name);
    }

public function setName(string $name): void
{
    $name = trim($name);
    if ($name === "") {
    throw new InvalidArgumentException("Name cannot be empty.");
    }
    $this->name = $name;
    }

    public function getName(): string {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool {
        if (strlen($courseCode) !== 8
        || !ctype_upper(substr($courseCode, 0, 4))
        || $courseCode[4] !== " "
        || $score < 0 || $score > 100
        || isset($this->scores[$courseCode])) {
            return false;
        }
    $this->scores[$courseCode] = $score;
    return true;
    }

public function getScore(string $courseCode): ?float {
    return $this->scores[$courseCode] ?? null;
}

public function getCourseCount(): int {
    return count($this->scores);
}

public function getAverage(): float {
    if (count($this->scores) === 0) {
    return 0;
    }
    return round(array_sum($this->scores) / count($this->scores), 2);
}

public function getGrade(string $courseCode): string {
    $score = $this->getScore($courseCode);
    if ($score === null) return "N/A";
    if ($score >= 80) return "A";
    if ($score >= 75) return "B+";
    if ($score >= 70) return "B";
    if ($score >= 65) return "C+";
    if ($score >= 60) return "C";
    if ($score >= 55) return "D+";
    if ($score >= 50) return "D";
    if ($score >= 45) return "E";
    return "F";
}
}