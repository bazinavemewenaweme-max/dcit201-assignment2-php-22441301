<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 2: Inheritance - FoodItem


class FoodItem extends Product{

    public function __construct(string $name,float $price,string $sku,private string $expiryDate){
        parent::__construct($name,$price,$sku);

    }

    public function isExpired(string $today): bool{
        return $today > $this->expiryDate;
    }

    public function getSummary(): string{
        return parent::getSummary().' -Expires: '.$this->expiryDate;
    }
}