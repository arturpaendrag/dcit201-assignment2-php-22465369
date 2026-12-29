<?php
declare(strict_types=1);

/**
 * Name: Midodzi Emmanuel Mawuli
 * Student ID: 22465369
 * Question: 4 - MarkdownExporter Class
 */

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = "| " . implode(' | ', $columns) . " |";
        $separator = "| " . implode(' | ', array_fill(0, count($columns), '---')) . " |";
        return "# {$this->title}\n\n{$header}\n{$separator}";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(' | ', array_values($row)) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . "*";
    }
}