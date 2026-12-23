<?php
declare(strict_types=1);

// Name: Lewis-Sottie Emmanuella Edem Afie
// Student ID: 22475716
// Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-30');
$kettle = new ElectronicItem('Electric Kettle', 150, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = '2026-12-23';
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . " expired on $today? " . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;
echo 'New price: GHS ' . number_format($phone->getPrice(), 2) . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

echo 'Phone is a Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
$class = get_class($phone);
while ($parent = get_parent_class($class)) {
    echo "Parent of $class: $parent" . PHP_EOL;
    $class = $parent;
}
