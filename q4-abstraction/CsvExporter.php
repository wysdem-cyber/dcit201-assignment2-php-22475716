<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map($this->escape(...), $row));
    }

    // Quotes a value that contains a comma, a quote or a line break
    private function escape(mixed $value): string
    {
        $text = (string) $value;
        if (strpbrk($text, ",\"\r\n") === false) {
            return $text;
        }
        return '"' . str_replace('"', '""', $text) . '"';
    }
}
