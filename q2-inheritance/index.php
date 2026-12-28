<?php
declare(strict_types=1);

// Student Name: Wenaweme Bazinaveme
// Student ID: 22441301
// Question 2: Inheritance - Index

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = date('Y-m-d');

$expiredFood = new FoodItem('Milk 1L', 25.00, 'FD-002', '2020-01-15');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2099-12-31');
$electronic = new ElectronicItem('Electric Kettle', 350.00, 'EL-002', 6);
$phone = new SmartPhone('Samsung Galaxy A15', 1800.00, 'EL-001', 12, 128);

echo $expiredFood->getSummary() . PHP_EOL;
echo $freshFood->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL;

echo 'Milk expired? ' . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo 'Rice expired? ' . ($freshFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

echo PHP_EOL;

$phone->applyDiscount(10);
echo 'After 10% discount:' . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL;

var_dump($phone instanceof SmartPhone);     // bool(true)
var_dump($phone instanceof ElectronicItem); // bool(true)
var_dump($phone instanceof Product);        // bool(true)

echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class('ElectronicItem') . PHP_EOL;