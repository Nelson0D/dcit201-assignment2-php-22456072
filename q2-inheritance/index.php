<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 2
declare(strict_types=1);

require_once "FoodItem.php";
require_once "SmartPhone.php";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-08-30");
$milk = new FoodItem("Ideal Milk 1L", 50, "FD-002", "2026-11-15");
$iron = new ElectronicItem("Electric Iron", 150, "EL-001", 12);
$phone = new SmartPhone("Galaxy A13", 1500, "SM-001", 12, 64);

foreach ([$rice, $milk, $iron, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date("2026-12-27");
foreach ([$rice, $milk] as $food) {
    $status = $food->isExpired($today) ? "Expired" : "Not expired";
    echo $food->getSku() . ": $status\n";
}

$phone->applyDiscount(10);
echo $phone ->getSummary() . "\n";

echo ($phone instanceof Product ? "SmartPhone is a Product" : "Not a product");
