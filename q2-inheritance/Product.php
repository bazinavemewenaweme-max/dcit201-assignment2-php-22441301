<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 2: Encapsulation - Product

class Product{
public function __construct(protected string $name, protected float $price,private string $sku) {

}

final public function getSku(): string{
    return $this->sku;
}
final public function getPrice(): float{
    return $this->price;
}
public function getSummary(): String {
    return $this->name.' ('.$this->sku.') - GHS '.number_format($this->price,2);
}


final public function applyDiscount(float $percent): void{
    if($percent <=0 || $percent > 100){
        return;
    }


    $this->price -= $this->price * ($percent/100);

}
}