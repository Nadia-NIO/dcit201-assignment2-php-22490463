<?php

// Name: Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 3 - Polymorphism

declare(strict_types=1);

require_once "PaymentMethod.php";
require_once "Network.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return $method->getName()
        . " | Amount: GHS " . number_format($amount, 2)
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}

echo "------ CAMPUS SHOP PAYMENT SYSTEM ------\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0;

echo "------ PAYMENT METHODS ------\n";

foreach ($payments as $payment) {
    echo checkout($payment, 200) . "\n";
    $totalFees = $totalFees + $payment->getFee(200);
}

echo "\n------ TOTAL PAYMENT FEES ------\n";
echo "Total fees collected: GHS "
    . number_format($totalFees, 2) . "\n";

echo "\n------ TESTING INVALID MOBILE MONEY ------\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );

    echo "Mobile Money account created successfully.\n";

} catch (InvalidArgumentException $e) {
    echo "Invalid phone number rejected: "
        . $e->getMessage() . "\n";
}

echo "\n------ TESTING COMPLETE ------\n";
