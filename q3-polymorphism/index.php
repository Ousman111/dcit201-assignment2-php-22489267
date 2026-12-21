<?php
declare(strict_types=1);

// Name: Ousmane Yakubu Sy
// Student ID: 22489267
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

// Process a checkout using any payment method.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n"
        . "Amount: GHS " . number_format($amount, 2) . "\n"
        . "Fee: GHS " . number_format($fee, 2) . "\n"
        . "Total: GHS " . number_format($total, 2);
}

echo "===== CAMPUS SHOP CHECKOUT =====\n\n";

// Create one object for each payment method.
$paymentMethods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

// Demonstrate checkout with all four payment methods.
$totalFees = 0.0;

foreach ($paymentMethods as $method) {
    echo checkout($method, 200.00) . "\n\n";

    $totalFees += $method->getFee(200.00);
}

echo "TOTAL FEES COLLECTED: GHS " . number_format($totalFees, 2) . "\n\n";

// Test invalid mobile money phone number.
echo "TESTING INVALID MOBILE MONEY NUMBER:\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo "Payment created successfully.\n";
} catch (InvalidArgumentException $error) {
    echo "Rejected: " . $error->getMessage() . "\n";
}

echo "\n===== END OF TEST =====\n";