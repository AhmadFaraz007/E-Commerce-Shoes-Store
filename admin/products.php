<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch all products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products - Mejor Shoes House</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 0 10px #ccc; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #6c5ce7; color: white; }
        img { max-width: 80px; }
        a { text-decoration: none; color: #6c5ce7; font-weight: bold; }
        .actions a { margin-right: 10px; }
        .add-product { margin-bottom: 15px; display: inline-block; background: #6c5ce7; color: white; padding: 10px 15px; border-radius: 5px; }
        .error-msg { color: red; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

<h1>Manage Products</h1>

<?php
// Display error message if exists
if (isset($_SESSION['error'])) {
    echo '<div class="error-msg">' . htmlspecialchars($_SESSION['error']) . '</div>';
    unset($_SESSION['error']);
}
?>

<a href="add_product.php" class="add-product">+ Add New Product</a>

<table>
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Size</th><th>Color</th><th>Image</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['id']) ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['category']) ?></td>
            <td>Rs. <?= number_format($p['price'], 2) ?></td>
            <td><?= htmlspecialchars($p['size']) ?></td>
            <td><?= htmlspecialchars($p['color']) ?></td>
            <td><img src="../uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"></td>
            <td class="actions">
                <a href="edit_product.php?id=<?= $p['id'] ?>">Edit</a>
                <a href="delete_product.php?id=<?= $p['id'] ?>" onclick="return confirm('Are you sure to delete this product?');" style="color:red;">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
