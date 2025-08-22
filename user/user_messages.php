<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// 1) Fetch contact‐form messages and any manual admin replies
$stmt1 = $pdo->prepare("
    SELECT 
       'contact'            AS source,
       id                   AS msg_id,
       'You'                AS sender,
       message              AS body,
       created_at           AS sent_at
    FROM contact_messages
    WHERE user_id = ?
    UNION ALL
    SELECT
       'contact'            AS source,
       id                   AS msg_id,
       'Admin'              AS sender,
       reply                AS body,
       replied_at           AS sent_at
    FROM contact_messages
    WHERE user_id = ? AND reply IS NOT NULL
");

// 2) Fetch automatic order notifications from messages table
$stmt2 = $pdo->prepare("
    SELECT
       'order'               AS source,
       id                    AS msg_id,
       sender                AS sender,
       message               AS body,
       sent_at               AS sent_at
    FROM messages
    WHERE receiver_id = ?
");

// Execute
$stmt1->execute([$user_id, $user_id]);
$contacts = $stmt1->fetchAll(PDO::FETCH_ASSOC);

$stmt2->execute([$user_id]);
$orders = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Merge both feeds
$feed = array_merge($contacts, $orders);

// Sort by datetime descending
usort($feed, function($a, $b) {
    return strtotime($b['sent_at']) - strtotime($a['sent_at']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Messages & Notifications</title>
    <link rel="stylesheet" href="user_messages.css">
    <style>
      body { padding:20px; background:#f8f9fa; font-family:'Poppins',sans-serif; margin:0; }
      h1 { color:#6c5ce7; margin-bottom:20px; }
      .card { background:#fff; border-radius:8px; padding:15px 20px; margin-bottom:15px;
               box-shadow:0 2px 8px rgba(0,0,0,0.1); transition:box-shadow .3s; }
      .card:hover { box-shadow:0 4px 12px rgba(0,0,0,0.15); }
      .header { font-weight:600; margin-bottom:8px; color:#333; font-size:.9rem; }
      .body   { color:#444; font-size:1rem; white-space:pre-wrap; }
      .no-items { text-align:center; color:#666; font-style:italic; margin-top:40px; }
      a.back-link { display:inline-block; margin-bottom:20px; color:#6c5ce7; text-decoration:none; }
      a.back-link:hover { text-decoration:underline; }
      
    </style>
</head>
<body>
  <a href="index.php" class="back-link">← Back to Home</a>
  <h1>Your Messages & Notifications</h1>

  <?php if (empty($feed)): ?>
    <p class="no-items">You have no messages or notifications yet.</p>
  <?php else: ?>
    <?php foreach ($feed as $item): ?>
      <div class="card">
        <div class="header">
          <?= $item['sender'] === 'You'
              ? 'You wrote on '.date('d M Y, H:i', strtotime($item['sent_at']))
              : ($item['source']==='order'
                  ? 'Notification on '.date('d M Y, H:i', strtotime($item['sent_at']))
                  : 'Admin replied on '.date('d M Y, H:i', strtotime($item['sent_at'])))
          ?>
        </div>
        <div class="body"><?= nl2br(htmlspecialchars($item['body'])) ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
