<?php
declare(strict_types=1);

// Name: NANA YAA BOADIWAA ATAKORA | Student ID: 22444092 | Question 2

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$expiredMilk = new FoodItem("Greek yoghurt", 95.00, "F-101", "2026-10-15");
$freshRice = new FoodItem("Quaker oats", 50.00, "F-001", "2027-08-30");
$blender = new ElectronicItem("Ninja Blender", 600.00, "E-101", 15);
$phone = new SmartPhone("iPhone 18 pro", 35000.00, "S-109", 19, 250);

echo $expiredMilk->getSummary() . "\n";
echo $freshRice->getSummary() . "\n";
echo $blender->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

$today = "2026-12-25";
echo "Is {$expiredMilk->getSku()} expired? " . ($expiredMilk->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is {$freshRice->getSku()} expired? " . ($freshRice->isExpired($today) ? "Yes" : "No") . "\n\n";

$phone->applyDiscount(10);
echo "Phone after 10% discount:\n";
echo $phone->getSummary() . "\n\n";

echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
