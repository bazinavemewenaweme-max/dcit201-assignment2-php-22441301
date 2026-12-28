<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 3: Polymorphism - PaymentMethod

interface PaymentMethod{
    public function getName(): string;
    public function getFee(float $amount): float;

}