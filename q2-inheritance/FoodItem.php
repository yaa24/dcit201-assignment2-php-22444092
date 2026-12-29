<?php
declare(strict_types=1); // FIXED

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 2

require_once 'Product.php';

class FoodItem extends Product {
    protected string $expiryDate; // CUSTOMIZABLE: property name & visibility

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate // CUSTOMIZABLE: parameter name
    ) {
        parent::__construct($name, $price, $sku); // FIXED
        $this->expiryDate = $expiryDate;
    }
    

    public function isExpired(string $today): bool // FIXED
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string // FIXED
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}"; 
    }
}
