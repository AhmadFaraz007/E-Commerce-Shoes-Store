<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    echo "🛒 Your cart is empty! <a href='product.php'>Go shopping</a>";
    exit;
}

$msg = '';

// 1) Extract base product IDs from composite cart keys
$cartKeys = array_keys($_SESSION['cart']);
$baseIds  = array_map(function($key) {
    return (int) explode('_', $key)[0];
}, $cartKeys);
$baseIds  = array_unique($baseIds);

// 2) Fetch those products
$placeholders = implode(',', array_fill(0, count($baseIds), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($baseIds);
$fetched = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3) Index products by ID
$productLookup = [];
foreach ($fetched as $p) {
    $productLookup[$p['id']] = $p;
}

// 4) Build valid cart entries + calculate total
$total = 0;
$validEntries = [];
foreach ($_SESSION['cart'] as $cartKey => $item) {
    $parts  = explode('_', $cartKey);
    $prodId = (int)$parts[0];
    if (!isset($productLookup[$prodId])) {
        continue; // product removed from DB
    }
    $qty   = isset($item['quantity']) ? (int)$item['quantity'] : 0;
    if ($qty <= 0) continue;

    $size  = $item['size']  ?? 'N/A';
    $color = $item['color'] ?? 'N/A';
    $prod  = $productLookup[$prodId];
    $subtotal = $prod['price'] * $qty;
    $total   += $subtotal;

    $validEntries[] = [
        'product_id' => $prodId,
        'quantity'   => $qty,
        'size'       => $size,
        'color'      => $color,
        'price'      => $prod['price']
    ];
}

// 5) Handle order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address        = trim($_POST['address']);
    $phone          = trim($_POST['phone']);
    $payment_method = trim($_POST['payment_method']);
    $user_id        = $_SESSION['user_id'];

    if ($address === '' || $phone === '' || $payment_method === '') {
        $msg = "⚠️ Please fill in all required fields.";
    } else {
        // Insert into orders
        $stmt = $pdo->prepare(
            "INSERT INTO orders (user_id, total_amount, address, phone, payment_method)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$user_id, $total, $address, $phone, $payment_method]);
        $order_id = $pdo->lastInsertId();

        // Insert order items
        $stmt_item = $pdo->prepare(
            "INSERT INTO order_items
             (order_id, product_id, quantity, color, size, price)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        foreach ($validEntries as $e) {
            $stmt_item->execute([
                $order_id,
                $e['product_id'],
                $e['quantity'],
                $e['color'],
                $e['size'],
                $e['price']
            ]);
        }

        // ✅ Send auto message from admin to user
        $currentDate  = date("Y-m-d");
        $deliveryDate = date("Y-m-d", strtotime("+3 days"));
        $autoMessage  = "Thank you for your order. It has been received on $currentDate and will be delivered within 2 to 3 days (by $deliveryDate).";

        $stmt_msg = $pdo->prepare("INSERT INTO messages (sender, receiver_id, message, sent_at) VALUES (?, ?, ?, NOW())");
        $stmt_msg->execute(['admin', $user_id, $autoMessage]);

        // Clear cart and redirect
        $_SESSION['cart'] = [];
        header("Location: order_success.php?order_id=$order_id");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout – Mejor Shoes House</title>

</head>
<body>
    <link rel="stylesheet" href="checkout.css">;
<div class="container">
  <h2>Checkout</h2>
  <div class="total">🧾 Total Amount: Rs. <?= number_format($total,2) ?></div>
  <?php if ($msg): ?>
    <p class="msg"><?= htmlspecialchars($msg) ?></p>
  <?php endif; ?>
  <form method="POST">
    <label>Delivery Address:</label>
    <textarea name="address" rows="4" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
    <label>Phone Number:</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
    <label>Payment Method:</label>
    <select name="payment_method" required>
      <option value="">-- Select --</option>
      <option value="Cash on Delivery" <?= (($_POST['payment_method'] ?? '')==='Cash on Delivery')?'selected':'' ?>>Cash on Delivery</option>
      <option value="Easypaisa" <?= (($_POST['payment_method'] ?? '')==='Easypaisa')?'selected':'' ?>>Easypaisa</option>
      <option value="JazzCash" <?= (($_POST['payment_method'] ?? '')==='JazzCash')?'selected':'' ?>>JazzCash</option>
    </select>
    <button type="submit">✅ Place Order</button>
  </form>
  <a href="cart.php">← Back to Cart</a>
</div>
</body>
</html>
