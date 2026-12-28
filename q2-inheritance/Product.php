<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 2
declare(strict_types=1);

class Product {
    protected string $name;
    protected float $price;
    private string $sku;

    public function __construct(string $name, float $price, string $sku) {
        $this->name = $name;
        $this->price = $price;
        $this->sku = $sku;
    }

    final public function getSku(): string {
        return $this->sku;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getSummary(): string {
        return "{$this->name} ({$this->sku}) - GHS ". number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void {
        $this->price -= $this->price * $percent / 100;
    }
}