<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 3

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string
    {
        $last4 = substr($this->cardNumber, -4);
        return "Card ending in {$last4}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
