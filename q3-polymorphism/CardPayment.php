<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 3
declare(strict_types=1);

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod {
    private string $cardNumber;

    public function __construct(string $cardNumber) {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string {
        return "Card ending: " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float {
        return $amount * 0.025;
    }
}