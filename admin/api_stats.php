<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$stmt = $pdo->query("
    SELECT 
        COUNT(*) AS total_orders,
        SUM(CASE WHEN status = 'Delivered' THEN 1 ELSE 0 END) AS completed_orders,
        SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_orders,
        SUM(CASE WHEN order_date >= NOW() - INTERVAL 1 DAY THEN 1 ELSE 0 END) AS new_orders,
        IFNULL(SUM(CASE WHEN status = 'Delivered' THEN total_amount ELSE 0 END), 0) AS total_revenue,
        IFNULL(SUM(CASE WHEN status = 'Pending' THEN total_amount ELSE 0 END), 0) AS pending_amount,
        COUNT(DISTINCT user_id) AS total_customers,
        SUM(CASE WHEN DATE(order_date) = CURDATE() THEN 1 ELSE 0 END) AS orders_today
    FROM orders
");
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($stats);
