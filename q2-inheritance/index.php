<?php
declare(strict_types=1);

/**
 * Name: Midodzi Emmanuel Mawuli
 * Student ID: 22465369
 * Question: 2 - Test Program
 */

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Question 2: Campus Shop Products ===\n\n";

$today = '2026-12-29';

$expiredMilk = new FoodItem('Evaporated Milk', 18.50, 'FD-002', '2026-10-01');
$freshRice   = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-15');
$toaster     = new ElectronicItem('Electric Toaster', 250.00, 'EL-010', 12);
$phone       = new SmartPhone('Galaxy A55', 4500.00, 'SP-001', 24, 128);

echo $expiredMilk->getSummary() . "\n";
echo "Expired today ($today)? " . ($expiredMilk->isExpired($today) ? 'Yes' : 'No') . "\n\n";

echo $freshRice->getSummary() . "\n";
echo "Expired today ($today)? " . ($freshRice->isExpired($today) ? 'Yes' : 'No') . "\n\n";

echo $toaster->getSummary() . "\n\n";

echo "Phone before discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount:\n";
echo $phone->getSummary() . "\n\n";

echo "SmartPhone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'true' : 'false') . "\n";
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent class of ElectronicItem: " . get_parent_class(get_parent_class($phone)) . "\n";