<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 2: Inheritance - SmartPhone


class SmartPhone  extends ElectronicItem{

    public function __construct(string $name,float $price,string $sku,int $warrantyMonths,private int $storageGB){
        parent::__construct($name,$price,$sku,$warrantyMonths);
    }


    public function getSummary(): string{
        return parent::getSummary().' - Storage: '.$this->storageGB.'GB';
    }
}