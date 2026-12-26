<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q2 - Inheritance

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return strtotime($today) > strtotime($this->expiryDate);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expiry: ' . $this->expiryDate;
    }
}
