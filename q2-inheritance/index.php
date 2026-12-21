<?php
declare(strict_types=1);

// Name: Ousmane Yakubu Sy
// Student ID: 22489267
// Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

// Create two food items
$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-15");
$milk = new FoodItem("Fresh Milk", 25.00, "FD-002", "2027-01-15");

// Create one electronic item
$laptop = new ElectronicItem("HP Laptop", 4500.00, "EL-001", 24);

// Create one smartphone
$phone = new SmartPhone("Samsung Galaxy S25", 8500.00, "SP-001", 24, 256);

// Display product summaries
echo "PRODUCT SUMMARIES:\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// Test food expiry dates
$today = "2026-12-21";

echo "FOOD EXPIRY CHECKS:\n";
echo "Jasmine Rice expired: " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Fresh Milk expired: " . ($milk->isExpired($today) ? "Yes" : "No") . "\n\n";

// Apply a discount to the smartphone
echo "SMARTPHONE DISCOUNT:\n";
echo "Original price: GHS " . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS " . number_format($phone->getPrice(), 2) . "\n";
echo "Updated summary: " . $phone->getSummary() . "\n\n";

// Demonstrate inheritance using instanceof
echo "INHERITANCE CHECKS:\n";
echo "Is the smartphone an ElectronicItem? " . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";
echo "Is the smartphone a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";

// Display the immediate parent class
echo "SmartPhone's immediate parent class: " . get_parent_class(SmartPhone::class) . "\n";

echo "\n===== END OF TEST =====\n";
