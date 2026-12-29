<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 3

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $pfee = $method->getFee($amount);
    $tt = $amount + $pfee;
    $methodName = $method->getName();

    return sprintf(
        "Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $methodName,
        $amount,
        $pfee,
        $tt
    );
}

$payments = [
    new MobileMoney(Network::MTN, "0202345676"),
    new CardPayment("4123455112830366"),
    new CashPayment(),
    new BankTransfer("NIB Bank")
];

$amount = 200.00;
$ttFees = 0.0;

echo "--- Processing GHS 200.00 Checkouts ---\n";
foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";
    $ttFees += $payment->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($ttFees, 2) . "\n\n";

echo "--- Testing Invalid Mobile Money Number ---\n";
try {
    $badMomo = new MobileMoney(Network::Telecel, "97645");
} catch (InvalidArgumentException $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}
