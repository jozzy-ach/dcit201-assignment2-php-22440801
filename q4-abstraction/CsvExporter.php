<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q4 - Abstraction

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    private function escapeCsv(mixed $value): string
    {
        $text = (string) $value;

        if (str_contains($text, ',') || str_contains($text, '"') || str_contains($text, PHP_EOL)) {
            return '"' . str_replace('"', '""', $text) . '"';
        }

        return $text;
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            fn (mixed $column): string => $this->escapeCsv($column),
            $columns
        ));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn (mixed $value): string => $this->escapeCsv($value),
            array_values($row)
        ));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
