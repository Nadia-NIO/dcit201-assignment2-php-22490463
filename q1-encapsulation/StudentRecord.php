<?php
// Name: Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 1 - Encapsulation
declare(strict_types=1);



class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (strlen($studentId) != 8) {
            throw new InvalidArgumentException("Student ID must contain exactly 8 digits.");
        }

        for ($i = 0; $i < 8; $i++) {
            if ($studentId[$i] < '0' || $studentId[$i] > '9') {
                throw new InvalidArgumentException("Student ID must contain exactly 8 digits.");
            }
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name == "") {
            throw new InvalidArgumentException("Student name cannot be empty.");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (strlen($courseCode) != 8) {
            return false;
        }

        for ($i = 0; $i < 4; $i++) {
            if ($courseCode[$i] < 'A' || $courseCode[$i] > 'Z') {
                return false;
            }
        }

        if ($courseCode[4] != ' ') {
            return false;
        }

        for ($i = 5; $i < 8; $i++) {
            if ($courseCode[$i] < '0' || $courseCode[$i] > '9') {
                return false;
            }
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        if (array_key_exists($courseCode, $this->scores)) {
            return $this->scores[$courseCode];
        }

        return null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) == 0) {
            return 0;
        }

        $total = array_sum($this->scores);
        $average = $total / count($this->scores);

        return round($average, 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}
