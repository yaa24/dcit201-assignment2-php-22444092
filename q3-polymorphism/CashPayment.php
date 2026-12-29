<?php
declare(strict_types=1); 

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 3

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod 
{
    public function getName(): string 
    {
        return "Cash Payment"; 
    }

    public function getFee(float $amount): float 
    {
        return 0.0; 
    }
}
