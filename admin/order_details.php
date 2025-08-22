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

// Fetch order info with correct phone column
$stmt = $pdo->prepare("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");

$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "Order not found.";
    exit;
}

// Fetch order items with product details
$item_stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.price, p.image 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$item_stmt->execute([$order_id]);
$items = $item_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Mejor Shoes House</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="order_details.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Order Details</h2>
        </div>
        
        <div class="order-info">
            <div class="info-card">
                <strong>Order ID</strong>
                <p>#<?= htmlspecialchars($order['id']) ?></p>
            </div>
            
            <div class="info-card">
                <strong>Customer</strong>
                <p><?= htmlspecialchars($order['username']) ?></p>
            </div>
            
            <div class="info-card">
                <strong>Phone</strong>
                <p><?= htmlspecialchars($order['phone']) ?></p>
            </div>
            
            <div class="info-card">
                <strong>Payment Method</strong>
                <p><?= htmlspecialchars($order['payment_method']) ?></p>
            </div>
            
            <div class="info-card">
                <strong>Address</strong>
                <p><?= htmlspecialchars($order['address']) ?></p>
            </div>
            
            <div class="info-card">
                <strong>Order Date</strong>
                <p><?= htmlspecialchars($order['order_date']) ?></p>
            </div>
            
            <div class="info-card">
                <strong>Status</strong>
                <p class="status-badge status-<?= strtolower(htmlspecialchars($order['status'])) ?>">
                    <?= htmlspecialchars($order['status']) ?>
                </p>
            </div>
        </div>
        
        <div class="table-container">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Quantity</th>
                        <th>Color</th>
                        <th>Size</th>
                        <th>Price (PKR)</th>
                        <th>Total (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td>
                            <img src="../uploads/<?= htmlspecialchars($item['image']) ?>" 
                                 alt="<?= htmlspecialchars($item['name']) ?>" 
                                 class="product-img">
                        </td>
                        <td><?= htmlspecialchars($item['quantity']) ?></td>
                        <td><?= htmlspecialchars($item['color'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars($item['size'] ?? 'N/A') ?></td>
                        <td><?= number_format($item['price']) ?></td>
                        <td><?= number_format($item['price'] * $item['quantity']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="order-footer">
            <div class="total-amount">
                Total Amount: PKR <?= number_format($order['total_amount']) ?>
            </div>
            <a href="javascript:history.back()" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>
</body>
</html>
