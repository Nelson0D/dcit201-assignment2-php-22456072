<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 3
declare(strict_types=1);

class BankTransfer implements PaymentMethod {
    private string $bankName;

    public function __construct(strict $bankName) {
        $this->bankName = $bankName;
    }

    public function getName(): string {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float {
        return 3.50;
    }
}