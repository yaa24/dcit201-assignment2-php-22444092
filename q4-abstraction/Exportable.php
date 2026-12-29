<?php
declare(strict_types=1); 

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 4

interface Exportable {
    public function export(array $rows): string; 
    public function getFileExtension(): string; 
}
