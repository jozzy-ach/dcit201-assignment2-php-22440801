<?php

declare(strict_types=1);

// Acheampong Jozzy Akua, 22440801, Q2 - Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-26';
$expiredRice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2025-12-31');
$freshMilk = new FoodItem('Fresh Milk', 24.50, 'FD-002', '2027-01-15');
$laptop = new ElectronicItem('Laptop', 4500.00, 'EL-001', 24);
$phone = new SmartPhone('Campus Phone X', 2200.00, 'EL-002', 12, 128);

echo $expiredRice->getSummary() . PHP_EOL;
echo $freshMilk->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo 'Jasmine Rice 5kg expired: ' . ($expiredRice->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo 'Fresh Milk expired: ' . ($freshMilk->isExpired($today) ? 'yes' : 'no') . PHP_EOL;

$phone->applyDiscount(10);
echo 'After 10% phone discount: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'SmartPhone parent class: ' . get_parent_class($phone) . PHP_EOL;
