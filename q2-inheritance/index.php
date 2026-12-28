<?php

// Name: Ibrahim Nadia Olabimpe
// Student ID: 22490463
// Question: 2 - Inheritance

declare(strict_types=1);


require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "----- CAMPUS SHOP PRODUCTS -----\n\n";

$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-10-15"
);

$milk = new FoodItem(
    "Powdered Milk",
    85.00,
    "FD-002",
    "2027-12-31"
);

$television = new ElectronicItem(
    "Samsung Television",
    2500.00,
    "EL-001",
    24
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    4500.00,
    "SP-001",
    12,
    256
);

echo "_____ PRODUCT SUMMARIES _____\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $television->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\n_____ CHECKING EXPIRY DATES _____\n";

echo "Rice expired? ";
var_dump($rice->isExpired("2026-12-28"));

echo "Milk expired? ";
var_dump($milk->isExpired("2026-12-28"));

echo "\n_____ APPLYING DISCOUNT _____\n";

echo "Original phone price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Phone price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo "\n_____ TESTING INHERITANCE _____\n";

echo "Is smartphone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Is smartphone a Product? ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: "
    . get_parent_class($phone) . "\n";

echo "\n_____ TESTING COMPLETE _____\n";
