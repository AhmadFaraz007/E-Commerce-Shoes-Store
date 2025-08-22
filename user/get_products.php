<?php
session_start();
require_once '../config/db.php';

header('Content-Type: application/json');

$stmt = $pdo->query("SELECT id, name, price, image FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($products);
