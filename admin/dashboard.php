<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch orders with user info
$stmt = $pdo->query("
    SELECT orders.*, users.username, users.phone 
    FROM orders 
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.order_date DESC
");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dummy stats (you can use real ones from database)
$stats = [
    'total_orders' => 20,
    'completed_orders' => 10,
    'pending_orders' => 7,
    'new_orders' => 3,
    'total_revenue' => 120000,
    'pending_amount' => 35000,
    'total_customers' => 50,
    'orders_today' => 4,
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Major Shoes House</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .content > div { display: none; }
        .content > div.active { display: block; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <li onclick="showSection('dashboard')">📊 Dashboard Summary</li>
        <li onclick="showSection('addProduct')">➕ Add New Product</li>
        <li onclick="showSection('manageProducts')">🛍️ Manage Products</li>
        <li onclick="showSection('manageUsers')">👤 Manage Users</li>
        <li onclick="showSection('addUser')">+ Add New User</li>
        <li onclick="showSection('orders')">📦 Orders</li>
        <li onclick="showSection('messages')">📥 View Messages</li>
    </ul>
</div>

<div class="content">
    <a href="logout.php" class="logout">Logout🚫</a>

    <!-- Dashboard Summary -->
    <div id="dashboard" class="active">
        <h2>Admin Dashboard Summary</h2>
        <ul>
            <li><strong>Total Orders:</strong> <span id="total_orders"><?= $stats['total_orders'] ?></span></li>
            <li><strong>Completed Orders:</strong> <span id="completed_orders"><?= $stats['completed_orders'] ?></span></li>
            <li><strong>Pending Orders:</strong> <span id="pending_orders"><?= $stats['pending_orders'] ?></span></li>
            <li><strong>New Orders (last 24h):</strong> <span id="new_orders"><?= $stats['new_orders'] ?></span></li>
            <li><strong>Total Revenue:</strong> <span id="total_revenue">Rs. <?= number_format($stats['total_revenue'], 2) ?></span></li>
            <li><strong>Pending Amount:</strong> <span id="pending_amount">Rs. <?= number_format($stats['pending_amount'], 2) ?></span></li>
            <li><strong>Total Customers:</strong> <span id="total_customers"><?= $stats['total_customers'] ?></span></li>
            <li><strong>Orders Today:</strong> <span id="orders_today"><?= $stats['orders_today'] ?></span></li>
        </ul>
    </div>

    <!-- Add Product -->
    <div id="addProduct">
        <h2>Add New Product</h2>
        <a href="add_product.php" class="btn">➕ Go to Add Product Page</a>
    </div>

    <!-- Orders Table -->
    <div id="orders">
        <h2>Orders</h2>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Phone</th>
                    <th>Total Amount</th>
                    <th>Address</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Update Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
<?php foreach ($orders as $order): ?>
<tr>
    <td><?= htmlspecialchars($order['id']) ?></td>
    <td><?= htmlspecialchars($order['username']) ?></td>
    <td><?= htmlspecialchars($order['phone']) ?></td>
    <td>Rs. <?= number_format($order['total_amount'], 2) ?></td>
    <td><?= htmlspecialchars($order['address']) ?></td>
    <td><?= htmlspecialchars($order['order_date']) ?></td>
    <td>
        <span class="status <?= htmlspecialchars($order['status'] ?? 'Pending') ?>">
            <?= htmlspecialchars($order['status'] ?? 'Pending') ?>
        </span>
    </td>
    <td>
        <form method="POST" action="update_order_status.php" style="display:inline;">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
            <select name="status">
                <option value="Pending" <?= ($order['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                <option value="Shipped" <?= ($order['status'] == 'Shipped') ? 'selected' : '' ?>>Shipped</option>
                <option value="Delivered" <?= ($order['status'] == 'Delivered') ? 'selected' : '' ?>>Delivered</option>
            </select>
            <button type="submit">Update</button>
        </form>
    </td>
    <td>
        <!-- View Details link -->
        <a href="order_details.php?id=<?= $order['id'] ?>">🔍 View</a>
        <!-- DELETE form -->
        <form method="POST" action="/mejor/admin/delete_order.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete order #<?= $order['id'] ?>?');">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
            <button type="submit" style="background:none;border:none;cursor:pointer;">🗑️</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</tbody>

        </table>
    </div>

    <!-- Manage Products -->
    <div id="manageProducts">
        <h2>Manage Products</h2>
        <iframe src="products.php" style="width:100%; height:600px; border:none;"></iframe>
    </div>

    <!-- Manage Users -->
    <div id="manageUsers">
        <h2>Manage Users</h2>
        <iframe src="users.php" style="width:100%; height:600px; border:none;"></iframe>
    </div>

    <!-- Add New User -->
    <div id="addUser">
        <h2>Add New User</h2>
        <iframe src="add_user.php" style="width:100%; height:600px; border:none;"></iframe>
    </div>

    <!-- View Messages -->
    <div id="messages">
        <h2>View Messages</h2>
        <a href="admin_messages.php" class="btn" style="background:#fd79a8;">📥 Go to Messages Page</a>
    </div>
</div>

<script>
function showSection(sectionId) {
    document.querySelectorAll('.content > div').forEach(div => div.classList.remove('active'));
    document.getElementById(sectionId).classList.add('active');
}

fetch('api_stats.php')
    .then(res => res.json())
    .then(data => {
        if (!data.error) {
            document.getElementById('total_orders').textContent = data.total_orders;
            document.getElementById('completed_orders').textContent = data.completed_orders;
            document.getElementById('pending_orders').textContent = data.pending_orders;
            document.getElementById('new_orders').textContent = data.new_orders;
            document.getElementById('total_revenue').textContent = 'Rs. ' + Number(data.total_revenue).toFixed(2);
            document.getElementById('pending_amount').textContent = 'Rs. ' + Number(data.pending_amount).toFixed(2);
            document.getElementById('total_customers').textContent = data.total_customers;
            document.getElementById('orders_today').textContent = data.orders_today;
        }
    });
</script>

</body>
</html>
