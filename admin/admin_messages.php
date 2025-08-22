<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch all messages ordered by newest first
$stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Messages - Major Shoes House</title>
    <link rel="stylesheet" href="admin_messages.css">


</head>
<body>
<div class="container">
    <h1>Contact Messages</h1>
    <a href="dashboard.php" class="btn-back-dashboard">← Back to Dashboard</a>
    <?php if (isset($_SESSION['success'])): ?>
        <div class="success-message" style="color: var(--success); font-weight: 600; margin-bottom: 20px;">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (count($messages) === 0): ?>
        <div class="no-messages">No messages found.</div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Reply</th>
                    <th>Replied At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($messages as $msg): ?>
                <tr>
                    <td><?= htmlspecialchars($msg['id']) ?></td>
                    <td><?= htmlspecialchars($msg['name']) ?></td>
                    <td><?= htmlspecialchars($msg['email']) ?></td>
                    <td><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                    <td><?= nl2br(htmlspecialchars($msg['reply'] ?? '')) ?></td>
                    <td><?= htmlspecialchars($msg['replied_at'] ?? '-') ?></td>
                    <td>
                        <a href="reply_message.php?id=<?= $msg['id'] ?>" class="action-btn reply">Reply</a>

                        <form method="POST" action="delete_message.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                            <input type="hidden" name="message_id" value="<?= $msg['id'] ?>">
                            <button type="submit" class="action-btn delete">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
