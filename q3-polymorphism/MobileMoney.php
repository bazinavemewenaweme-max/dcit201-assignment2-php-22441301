<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 3: Polymorphism - MobileMoney]


class MobileMoney implements PaymentMethod{


    public function __construct(private Network $network,private string $phone){

        if(!preg_match('/^0\d{9}$/',$this->phone)){
            throw new InvalidArgumentException('Phone number must start from 0 and must be 10 digits long');
        }
    }

    public function getName():string{
        return 'Mobile Money ('.$this->network->value.'-'.$this->phone.')';
    }
    public function getFee(float $amount): float{
        return $amount*0.01;
    }
}