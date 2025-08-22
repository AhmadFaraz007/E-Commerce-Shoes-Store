<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact_id = $_POST['contact_id'];
    $reply = trim($_POST['reply']);

    if ($reply != '') {
        $stmt = $pdo->prepare("INSERT INTO message_replies (contact_id, sender, message, created_at) VALUES (?, 'user', ?, NOW())");
        $stmt->execute([$contact_id, $reply]);
    }

    header("Location: user_messages.php");
    exit;
}
