<?php
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/email_service.php';

echo "Testing email generation...\n";

$orderId = 9999;
$customerName = "Test User";
$email = "test@example.com";
$items = [
    ['name' => 'Sofa Test', 'quantity' => 1, 'price' => 5000000],
    ['name' => 'Gối Test', 'quantity' => 2, 'price' => 200000]
];
$total = 5400000;

$result = sendOrderConfirmationEmail($orderId, $customerName, $email, $items, $total, 'Test Payment');

if ($result) {
    echo "Mail function returned TRUE (Sent).\n";
} else {
    echo "Mail function returned FALSE (Not Sent - Expected on XAMPP).\n";
}

echo "Check the 'emails' folder for the generated HTML file.";
?>
