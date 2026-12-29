<?php
declare(strict_types=1); 

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 3

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod 
{
    public function __construct(
        private string $bankName 
    ) {}

    public function getName(): string 
    {
        return "{$this->bankName} Bank Transfer"; 
    }

    public function getFee(float $amount): float 
    {
        return 3.50; 
    }
}
