<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 4

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $hLine = "| " . implode(" | ", $columns) . " |";
        $dividerPts = [];

        foreach ($columns as $col) {
            $dividerPts[] = "---";
        }

        $divline = "| " . implode(" | ", $dividerPts) . " |";

        return "# {$this->title}\n\n{$hLine}\n{$divline}";
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\nTotal records: {$count} | " . $this->stamp($this->date);
    }
}
