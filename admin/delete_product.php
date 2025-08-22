<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = intval($_GET['id']);

// Check if product is part of any pending or processing order
$stmt = $pdo->prepare("
    SELECT COUNT(*) FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE oi.product_id = ? AND o.status IN ('pending', 'processing')
");
$stmt->execute([$id]);
$pendingCount = $stmt->fetchColumn();

if ($pendingCount > 0) {
    // Product linked to active orders, show error message
    $_SESSION['error'] = "⚠️ Item cannot be deleted because it is part of an active order.";
    header("Location: products.php");
    exit;
}

// If no pending orders, proceed to delete product and image
$stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if ($product) {
    $image_path = '../uploads/' . $product['image'];
    if (file_exists($image_path)) {
        unlink($image_path);
    }

    // Delete product from database
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: products.php");
exit;
