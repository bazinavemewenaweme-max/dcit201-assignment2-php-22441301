<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 3: Polymorphism - Index


require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';


$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('1234567812345678'),
    new CashPayment(),
    new BankTransfer('GCB'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200.00) . PHP_EOL;
    $totalFees += $method->getFee(200.00);
}

echo 'Total fees: GHS ' . number_format($totalFees, 2) . PHP_EOL;

try {
    $invalid = new MobileMoney(Network::Telecel, '12345');
    echo checkout($invalid, 200.00) . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}