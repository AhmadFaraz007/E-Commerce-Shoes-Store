<?php
session_start();
require_once '../config/db.php';

// Initialize cart if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// If cart items were added as simple integers in older versions, convert them
foreach ($_SESSION['cart'] as $key => $item) {
    if (!is_array($item)) {
        $_SESSION['cart'][$key] = [
            'quantity' => (int)$item,
            'size'     => 'N/A',
            'color'    => 'N/A'
        ];
    }
}

// Add product to cart via GET parameters (fallback if product.php isn’t used)
if (isset($_GET['add']) && is_numeric($_GET['add'])) {
    $baseId = (int)$_GET['add'];
    $size   = trim($_GET['size']  ?? 'N/A');
    $color  = trim($_GET['color'] ?? 'N/A');
    // Create a unique key combining ID, size, and color
    $cartKey = $baseId . '_' . $size . '_' . $color;

    if (!isset($_SESSION['cart'][$cartKey])) {
        $_SESSION['cart'][$cartKey] = [
            'quantity' => 1,
            'size'     => $size,
            'color'    => $color
        ];
    } else {
        $_SESSION['cart'][$cartKey]['quantity']++;
    }

    header("Location: cart.php");
    exit;
}

// Remove a specific item
if (isset($_GET['remove'])) {
    $removeKey = $_GET['remove'];
    if (isset($_SESSION['cart'][$removeKey])) {
        unset($_SESSION['cart'][$removeKey]);
    }
    header("Location: cart.php");
    exit;
}

// Clear entire cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit;
}

// Fetch product IDs from cart for DB query
$productIds = [];
foreach (array_keys($_SESSION['cart']) as $key) {
    // split on underscore to get the base product ID
    $parts = explode('_', $key);
    $productIds[] = (int)$parts[0];
}
$productIds = array_filter(array_unique($productIds));

$productsData = [];
$total = 0.0;

if (!empty($productIds)) {
    // Prepare placeholders for PDO
    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($productIds);
    $fetched = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Index by product ID for easy lookup
    foreach ($fetched as $prod) {
        $productsData[$prod['id']] = $prod;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - Mejor Shoes House</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f2f3f7;
            padding: 30px;
            margin: 0;
        }
        h2 {
            color: #6c5ce7;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }
        .btn {
            background: #6c5ce7;
            color: #fff;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        .btn:hover {
            background: #5947d1;
        }
        .remove-btn {
            background: #e74c3c;
        }
        .actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }
        .details {
            font-size: 14px;
            color: #555;
        }
        .empty {
            font-size: 18px;
        }

        @media (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            tr {
                margin-bottom: 15px;
                border: 1px solid #ccc;
                border-radius: 8px;
                background: #fff;
                box-shadow: 0 0 8px rgba(0,0,0,0.05);
            }
            td {
                padding: 12px;
                text-align: right;
                position: relative;
            }
            td:before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: bold;
                color: #333;
            }
        }
    </style>
</head>
<body>

<h2>Your Cart 🛒</h2>

<?php if (empty($_SESSION['cart']) || empty($productsData)): ?>
    <p class="empty">Your cart is empty. <a href="product.php">Shop Now</a></p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Product</th>
                <th>Size / Color</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($_SESSION['cart'] as $key => $item):
            // Extract base product ID
            $parts = explode('_', $key);
            $prodId = (int)$parts[0];
            // Skip if product not found (e.g. removed from DB)
            if (!isset($productsData[$prodId])) continue;

            $product = $productsData[$prodId];
            $qty     = $item['quantity'] ?? 0;
            $size    = $item['size']     ?? 'N/A';
            $color   = $item['color']    ?? 'N/A';
            $subtotal = $qty * $product['price'];
            $total += $subtotal;
        ?>
            <tr>
                <td data-label="Image">
                    <img src="../uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                </td>
                <td data-label="Product"><?= htmlspecialchars($product['name']) ?></td>
                <td data-label="Size / Color" class="details"><?= htmlspecialchars($size) ?> / <?= htmlspecialchars($color) ?></td>
                <td data-label="Price">Rs. <?= number_format($product['price'], 2) ?></td>
                <td data-label="Qty"><?= $qty ?></td>
                <td data-label="Subtotal">Rs. <?= number_format($subtotal, 2) ?></td>
                <td data-label="Action">
                    <a href="cart.php?remove=<?= urlencode($key) ?>" class="btn remove-btn"
                       onclick="return confirm('Remove this item?')">Remove</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="5" style="text-align:right;"><strong>Total:</strong></td>
            <td colspan="2"><strong>Rs. <?= number_format($total, 2) ?></strong></td>
        </tr>
        </tbody>
    </table>

    <div class="actions">
        <a href="cart.php?clear=true" class="btn remove-btn" onclick="return confirm('Clear entire cart?')">Clear Cart</a>
        <a href="checkout.php" class="btn">Proceed to Checkout</a>
        <a href="product.php" class="btn">Continue Shopping</a>
    </div>
<?php endif; ?>

</body>
</html>
