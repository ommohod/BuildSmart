<?php
require 'db.php';

if (isset($_GET['payment_id']) && isset($_GET['amount'])) {
    $payment_id = $_GET['payment_id'];
    $amount = $_GET['amount'];
    $status = "Success";

    $stmt = $pdo->prepare("INSERT INTO payments (payment_id, amount, status) VALUES (?, ?, ?)");
    $stmt->execute([$payment_id, $amount, $status]);

    echo "Payment Successful! Transaction ID: " . $payment_id;
} else {
    echo "Payment Failed!";
}
?>
