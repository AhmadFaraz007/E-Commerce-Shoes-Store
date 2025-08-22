<?php
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Order ID not provided.";
    exit;
}

$order_id = $_GET['id'];

// Get order info
$stmt = $pdo->prepare("SELECT o.*, u.name AS user_name, u.phone FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "Order not found.";
    exit;
}

// Get order items
$item_stmt = $pdo->prepare("SELECT oi.*, p.name, p.price, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$item_stmt->execute([$order_id]);
$items = $item_stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order #<?= htmlspecialchars($order['id']) ?> - Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background: #f4f4f4;
        }
        .container {
            background: white;
            padding: 20px;
            max-width: 800px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 {
            margin-bottom: 20px;
        }
        .info p {
            margin: 5px 0;
        }
        .items {
            margin-top: 20px;
        }
        .items table {
            width: 100%;
            border-collapse: collapse;
        }
        .items th, .items td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .items img {
            width: 60px;
            height: auto;
        }
        .back-btn {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 20px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-btn:hover {
            background: #555;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Order #<?= htmlspecialchars($order['id']) ?> Details</h2>
    <div class="info">
        <p><strong>Customer:</strong> <?= htmlspecialchars($order['user_name']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
        <p><strong>Total Amount:</strong> PKR <?= number_format($order['total_amount']) ?></p>
        <p><strong>Status:</strong> <?= ucfirst(htmlspecialchars($order['status'])) ?></p>
        <p><strong>Order Date:</strong> <?= htmlspecialchars($order['created_at']) ?></p>
    </div>

    <div class="items">
        <h3>Items in this Order:</h3>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Quantity</th>
                    <th>Price (PKR)</th>
                    <th>Total (PKR)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><img src="../uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"></td>
                        <td><?= htmlspecialchars($item['quantity']) ?></td>
                        <td><?= number_format($item['price']) ?></td>
                        <td><?= number_format($item['price'] * $item['quantity']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <a href="admin_orders.php" class="back-btn">← Back to Orders</a>
</div>
</body>
</html>
