<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 3: Polymorphism -checkout

function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return 'Amount: GHS ' . number_format($amount, 2) . ' | Payment Method: ' . $method->getName()
        . ' | Fee: GHS ' . number_format($fee, 2) . ' | Total: GHS ' . number_format($total, 2);
}