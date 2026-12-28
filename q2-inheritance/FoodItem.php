<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 2
declare(strict_types=1);

require_once "Product.php";

class FoodItem extends Product {
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate) {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}