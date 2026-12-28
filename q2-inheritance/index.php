<?php


declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-27';

// Two food items: one expired, one not expired
$expiredMilk = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-11-15');
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');

// One electronic item and one smartphone
$charger = new ElectronicItem('USB-C Fast Charger', 95.00, 'EL-014', 12);
$phone = new SmartPhone('Galaxy A16', 2400.00, 'SP-102', 24, 128);

echo '--- Summaries ---' . PHP_EOL;
echo $expiredMilk->getSummary() . PHP_EOL;
echo $rice->getSummary() . PHP_EOL;
echo $charger->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo PHP_EOL . '--- Expiry Checks (as of ' . $today . ') ---' . PHP_EOL;
echo 'Fresh Milk expired: ' . ($expiredMilk->isExpired($today) ? 'true' : 'false') . PHP_EOL;
echo 'Jasmine Rice expired: ' . ($rice->isExpired($today) ? 'true' : 'false') . PHP_EOL;

echo PHP_EOL . '--- Discount on SmartPhone ---' . PHP_EOL;
$phone->applyDiscount(10); // 10% off -> 2160.00
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo PHP_EOL . '--- Inheritance Checks ---' . PHP_EOL;
echo 'SmartPhone instanceof SmartPhone: ' . ($phone instanceof SmartPhone ? 'true' : 'false') . PHP_EOL;
echo 'SmartPhone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'true' : 'false') . PHP_EOL;
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;

echo 'Direct parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Direct parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
echo 'Direct parent of Product: ' . (get_parent_class(Product::class) ?: 'none') . PHP_EOL;

// Walk the full ancestor chain to show SmartPhone -> ElectronicItem -> Product
$ancestors = [];
for ($parent = get_parent_class($phone); $parent !== false; $parent = get_parent_class($parent)) {
    $ancestors[] = $parent;
}
echo 'Ancestor chain of SmartPhone: ' . implode(' -> ', $ancestors) . PHP_EOL;

