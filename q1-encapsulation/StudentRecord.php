<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q1 - Encapsulation

class StudentRecord
{
    public function __construct(
        public readonly string $studentId
    ) {
        if (!preg_match('/^\d{8}$/', $this->studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
    }

    private string $name = '';
    private array $scores = [];

    public function setName(string $name): void
    {
        $trimmedName = trim($name);

        if ($trimmedName === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $trimmedName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
            return false;
        }

        if (!is_finite($score) || $score < 0 || $score > 100) {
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
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 && $score <= 100 => 'A',
            $score >= 75 && $score < 80 => 'B+',
            $score >= 70 && $score < 75 => 'B',
            $score >= 65 && $score < 70 => 'C+',
            $score >= 60 && $score < 65 => 'C',
            $score >= 55 && $score < 60 => 'D+',
            $score >= 50 && $score < 55 => 'D',
            $score >= 45 && $score < 50 => 'E',
            default => 'F',
        };
    }
}
