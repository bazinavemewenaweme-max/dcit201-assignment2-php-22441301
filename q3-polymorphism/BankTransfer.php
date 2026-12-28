<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 3: Polymorphism - BankTransfer

class BankTransfer implements PaymentMethod{

    public function __construct(private string $bankName){

    }

    public function getName(): string{
        return 'Bank Transfer ('.$this->bankName.')';
    }

    public function getFee(float $amount): float{
        return 3.50;
    }

}