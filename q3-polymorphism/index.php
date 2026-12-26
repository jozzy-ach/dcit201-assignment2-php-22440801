<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q3 - Polymorphism

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return 'Amount: GHS ' . number_format($amount, 2)
        . ' | Method: ' . $method->getName()
        . ' | Fee: GHS ' . number_format($fee, 2)
        . ' | Total: GHS ' . number_format($total, 2);
}

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('GCB'),
];

$totalFees = 0.0;
$amount = 200.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '123456');
} catch (InvalidArgumentException $exception) {
    echo 'Invalid mobile money number rejected: ' . $exception->getMessage() . PHP_EOL;
}