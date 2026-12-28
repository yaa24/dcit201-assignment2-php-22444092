<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 1

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $this->studentId)) {
            throw new InvalidArgumentException("NOTE!!! Student ID must be exactly 8 digits.");
        }
        
        $this->setName($this->name);
    }

    public function setName(string $name): void
    {
        $cleanStName = trim($name);
        if ($cleanStName === '') {
            throw new InvalidArgumentException("ERROR!!! Student name must be filled.");
        }
        $this->name = $cleanStName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $totalCourses = $this->getCourseCount();
        if ($totalCourses === 0) {
            return 0.0;
        }

        $total = 0.0;
        foreach ($this->scores as $mark) {
            $total += $mark;
        }

        return round($total / $totalCourses, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }

        $stScore = $this->scores[$courseCode];

        return match (true) {
            $stScore >= 80 && $stScore <= 100 => 'A',
            $stScore >= 75 => 'B+',
            $stScore >= 70 => 'B',
            $stScore >= 65 => 'C+',
            $stScore >= 60 => 'C',
            $stScore >= 55 => 'D+',
            $stScore >= 50 => 'D',
            $stScore >= 45 => 'E',
            default => 'F',
        };
    }
}
