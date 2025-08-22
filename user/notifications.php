<?php
session_start();
require_once '../config/db.php';

// ✅ Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch notifications
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notifications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Notifications</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 30px; }
        h2 { color: #333; }
        ul { list-style-type: none; padding: 0; }
        li { background: #fff; padding: 12px 18px; margin-bottom: 10px; border-left: 4px solid #007bff; box-shadow: 0 0 3px rgba(0,0,0,0.1); }
        li.unread { font-weight: bold; border-left-color: orange; }
        small { color: #777; font-size: 12px; display: block; margin-top: 5px; }
        #clearBtn {
            margin-top: 20px;
            padding: 10px 15px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h2>🔔 Your Notifications</h2>

    <?php if (empty($notifications)): ?>
        <p>No notifications yet.</p>
    <?php else: ?>
        <ul id="notifList">
        <?php foreach ($notifications as $note): ?>
            <li class="<?= $note['is_read'] ? '' : 'unread' ?>">
                <?= htmlspecialchars($note['message']) ?>
                <small><?= $note['created_at'] ?></small>
            </li>
        <?php endforeach; ?>
        </ul>

        <!-- ✅ Clear All Button -->
        <button id="clearBtn">🧹 Clear All Notifications</button>
    <?php endif; ?>

    <!-- ✅ Mark all as read (after displaying) -->
    <?php $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?")->execute([$user_id]); ?>

    <script>
    document.getElementById('clearBtn')?.addEventListener('click', function () {
        if (confirm("Are you sure you want to delete all notifications?")) {
            fetch('clear_notifications.php', {
                method: 'POST'
            })
            .then(res => res.text())
            .then(response => {
                alert(response);
                document.getElementById('notifList').innerHTML = "";
                document.getElementById('notifList').insertAdjacentHTML('beforebegin', '<p>No notifications yet.</p>');
                document.getElementById('clearBtn').remove();
            })
            .catch(err => {
                alert("Something went wrong.");
                console.error(err);
            });
        }
    });
    </script>
</body>
</html>
