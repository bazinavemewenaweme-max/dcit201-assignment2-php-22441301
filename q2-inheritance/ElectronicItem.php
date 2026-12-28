<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: [22441301]
// Question 2: Inheritance - ElectronicItem


class ElectronicItem extends Product{

    public function __construct(string $name,float $price,string $sku,protected int $warrantyMonths){
        parent::__construct($name,$price,$sku);

    }


    public function getSummary(): string{
        return parent::getSummary().' - Warranty: '.$this->warrantyMonths.' months';
    }
}