<?php


declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

/** @var list<PaymentMethod> $payments */
$payments = [
    new MobileMoney(Network::Telecel, '0201234567'),
    new CardPayment('4111 2222 3333 4444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

echo '--- Checkout Results (GHS 200.00) ---' . PHP_EOL;
foreach ($payments as $payment) {
    echo checkout($payment, $amount) . PHP_EOL;
    $totalFees += $payment->getFee($amount);
}

echo PHP_EOL . sprintf('Total Fees: GHS %.2f', round($totalFees, 2)) . PHP_EOL;

echo PHP_EOL . '--- Invalid Mobile Money Validation ---' . PHP_EOL;
try {
    new MobileMoney(Network::MTN, '2412345678'); // missing leading 0
} catch (InvalidArgumentException $e) {
    echo 'Rejected invalid number: ' . $e->getMessage() . PHP_EOL;
}
