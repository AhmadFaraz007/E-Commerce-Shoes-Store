<?php
session_start();
require_once('../config/db.php');

// Check if user logged in
if (!isset($_SESSION['user_id'])) {
    die('Please login to place an order.');
}

// Get product_id from GET
$product_id = $_GET['product_id'] ?? null;
if (!$product_id) {
    die('Invalid product.');
}

// Fetch product info
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    die('Product not found.');
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantity = (int)($_POST['quantity'] ?? 1);
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($quantity < 1 || empty($address) || empty($phone)) {
        $error = 'Please fill all fields correctly.';
    } else {
        // Insert order into DB
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, product_id, quantity, address, phone, status, order_date) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$_SESSION['user_id'], $product_id, $quantity, $address, $phone]);
        $success = "Order placed successfully! Thank you.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Order Product - <?= htmlspecialchars($product['name']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #fafafa; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 8px #ccc; }
        h1 { color: #6c5ce7; }
        label { display: block; margin-top: 10px; }
        input[type="number"], textarea, input[type="text"] {
            width: 100%; padding: 8px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            margin-top: 15px; padding: 10px 15px; background: #6c5ce7; border: none; color: white;
            border-radius: 5px; cursor: pointer;
        }
        .error { color: red; margin-top: 10px; }
        .success { color: green; margin-top: 10px; }
        a { display: inline-block; margin-top: 15px; color: #6c5ce7; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h1>Order: <?= htmlspecialchars($product['name']) ?></h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST">
        <label>Quantity:
            <input type="number" name="quantity" value="1" min="1" required>
        </label>

        <label>Delivery Address:
            <textarea name="address" rows="4" required></textarea>
        </label>

        <label>Phone Number:
            <input type="text" name="phone" required>
        </label>

        <button type="submit">Place Order</button>
    </form>
    <?php endif; ?>

    <a href="product.php">Back to Products</a>
</div>
</body>
</html>
