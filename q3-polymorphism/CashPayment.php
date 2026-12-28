<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 3: Polymorphism - CashPayment

class CashPayment implements PaymentMethod{

    public function getName(): string{
        return 'Cash';
    }

    public function getFee(float $amount): float{
        return 0.0;
    }

}