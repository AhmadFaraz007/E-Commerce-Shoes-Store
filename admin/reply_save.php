<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contact_id = $_POST['contact_id'];
    $reply = trim($_POST['reply']);

    if ($reply != '') {
        $stmt = $pdo->prepare("INSERT INTO message_replies (contact_id, sender, message) VALUES (?, 'admin', ?)");
        $stmt->execute([$contact_id, $reply]);
    }

    header("Location: admin_messages.php");
    exit;
}
