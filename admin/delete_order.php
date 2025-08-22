<?php
ob_start();
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/db.php';

// Debug log
file_put_contents(__DIR__ . '/debug_delete.log', print_r([
    'POST' => $_POST,
    'REQUEST_METHOD' => $_SERVER['REQUEST_METHOD'],
    'SESSION' => $_SESSION
], true), FILE_APPEND);

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    $pdo->prepare("DELETE FROM order_items WHERE order_id = ?")->execute([$order_id]);
    $pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$order_id]);
    header("Location: dashboard.php?section=orders&msg=Order+deleted");
    exit;
}

echo "Invalid request or insufficient permissions.";
