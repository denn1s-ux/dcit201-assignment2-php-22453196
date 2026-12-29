<?php
// Name: Agbley Dennis Kwaku
// Student ID: 22453196
// Question 2: Inheritance
declare(strict_types=1);

require __DIR__ . '/products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary(), "\n";
}

$today = '2026-12-27';
echo "\nChecked on $today:\n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku(), ': ', $food->isExpired($today) ? 'expired' : 'not expired', "\n";
}

$phone->applyDiscount(10);
echo "\nAfter 10% discount (GHS {$phone->getPrice()}):\n{$phone->getSummary()}\n\n";

echo 'SmartPhone instanceof Product: ', var_export($phone instanceof Product, true), "\n";
$class = get_class($phone);
while ($parent = get_parent_class($class)) {
    echo "Parent of $class: $parent\n";
    $class = $parent;
}
