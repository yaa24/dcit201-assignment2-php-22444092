<?php
declare(strict_types=1); 

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 3

interface PaymentMethod 
{
    public function getName(): string; 
    public function getFee(float $amount): float; 
}
