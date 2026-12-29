<?php
declare(strict_types=1); 

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 4

trait Timestampable 
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}"; 
    }
}
