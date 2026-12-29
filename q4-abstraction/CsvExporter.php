<?php
declare(strict_types=1); 

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 4

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter 
{
    public function getFileExtension(): string 
    {
        return 'csv'; 
    }

    protected function formatHeader(array $columns): string 
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', $row);
    }

    protected function formatFooter(int $count): string 
    {
        return "Total records: {$count}, " . $this->stamp($this->date); 
    }
}
