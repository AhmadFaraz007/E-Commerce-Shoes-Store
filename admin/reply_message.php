<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$message_id = (int)$_GET['id'];

// Fetch message details
$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->execute([$message_id]);
$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {
    die("Message not found");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reply = trim($_POST['reply'] ?? '');

    if ($reply === '') {
        $error = "Reply message cannot be empty.";
    } else {
        $stmt = $pdo->prepare("UPDATE contact_messages SET reply = ?, replied_at = NOW() WHERE id = ?");
        $stmt->execute([$reply, $message_id]);

        $_SESSION['success'] = "Reply sent successfully.";
        header("Location: admin_messages.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reply to Message</title>
</head>
<link rel="stylesheet" href="reply_messages.css">
<body>
    <h2>Reply to Message from <?= htmlspecialchars($message['name']) ?></h2>

    <p><strong>Email:</strong> <?= htmlspecialchars($message['email']) ?></p>
    <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($message['message'])) ?></p>

    <?php if ($error): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div>
            <label for="reply">Your Reply:</label><br>
            <textarea name="reply" id="reply" rows="5" cols="50" required><?= htmlspecialchars($message['reply'] ?? '') ?></textarea>
        </div>
        <button type="submit">Send Reply</button>
    </form>
    <br>
    <a href="admin_messages.php">Back to Messages</a>
</body>
</html>
