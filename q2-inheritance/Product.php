<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 2

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        $formattedPrice = number_format($this->price, 2);
        return "{$this->name} ({$this->sku}) - GHS {$formattedPrice}";
    }

    final public function applyDiscount(float $percent): void
    {
        if ($percent > 0 && $percent <= 100) {
            $discountAmount = $this->price * ($percent / 100);
            $this->price -= $discountAmount;
        }
    }
}
