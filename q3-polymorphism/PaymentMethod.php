<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 3
declare(strict_types=1);

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}