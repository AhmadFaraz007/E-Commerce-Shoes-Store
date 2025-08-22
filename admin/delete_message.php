<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $messageId = $_POST['message_id'] ?? null;

    if ($messageId) {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$messageId]);

        $_SESSION['success'] = "Message deleted successfully.";
    }
}

// Redirect back to admin_message.php
header("Location: admin_messages.php");
exit;
