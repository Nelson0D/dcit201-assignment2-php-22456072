<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 3
declare(strict_types=1);

require_once "PaymentMethod.php";
function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GHS ". number_format($amount, 2)
    . " | Method: " . $method->getName() . " | Fee: GHS " . number_format($fee, 2)
    . " | Total: GHS " . number_format($total, 2);
}