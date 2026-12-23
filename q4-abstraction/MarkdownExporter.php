<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 4

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return '# ' . $this->title . "\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            fn (mixed $value): string => str_replace('|', '\|', (string) $value),
            $row
        );

        return '| ' . implode(' | ', $cells) . ' |';
    }

    // The blank line ends the Markdown table before the footer
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}
