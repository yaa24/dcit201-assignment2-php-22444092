<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 2

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageGig;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGig = $storageGb;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGig}GB";
    }
}
