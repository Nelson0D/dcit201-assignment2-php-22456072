<?php
//Name: Nelson Owusu Duodu  Student ID: 22456072  Question 3
declare(strict_types=1);

require_once "checkout.php";
require_once "MobileMoney.php";
require_once "BankTransfer.php";
require_once "CashPayment.php";
require_once "CardPayment.php";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new BankTransfer("GCB Bank"),
    new CashPayment(),
    new CardPayment("425789073456"),
];

$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, 200) . "\n";
    $totalFees += $method->getFee(200);
}

echo "Total fees: GHS " . number_format($totalFees, 2). "\n";

try {
    new MobileMoney(Network::Telecel, "02011");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}