<?php
session_start();
require_once '../config/db.php';

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo "Invalid order.";
    exit;
}

$order_id = $_GET['order_id'];

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "Order not found.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Successful - Major Shoes House</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; padding: 50px; text-align: center; }
        .box {
            background: white; padding: 40px; max-width: 600px; margin: auto;
            border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        a {
            display: inline-block; margin-top: 20px; padding: 12px 30px;
            background: #6c5ce7; color: white; border-radius: 5px; text-decoration: none;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Thank you for your order!</h1>
    <p>Your order #<?= htmlspecialchars($order['id']) ?> has been placed successfully.</p>
    <p>We will contact you shortly at your provided phone number.</p>

    <a href="index.php">Continue Shopping</a>
</div>

</body>
</html>
