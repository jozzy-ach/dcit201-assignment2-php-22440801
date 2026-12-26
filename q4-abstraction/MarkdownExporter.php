<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q4 - Abstraction

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    private function escapeMarkdown(mixed $value): string
    {
        return str_replace('|', '\\|', (string) $value);
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', array_map(
            fn (mixed $column): string => $this->escapeMarkdown($column),
            $columns
        )) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return '# ' . $this->title . PHP_EOL . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(
            fn (mixed $value): string => $this->escapeMarkdown($value),
            array_values($row)
        )) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return '**' . $count . ' records** - ' . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
