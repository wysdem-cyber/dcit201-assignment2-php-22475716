<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
