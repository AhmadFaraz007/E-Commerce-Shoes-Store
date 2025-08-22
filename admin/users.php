<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - Mejor Shoes House</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px #ccc;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #6c5ce7;
            color: white;
        }
        .actions a {
            padding: 6px 10px;
            background: #6c5ce7;
            color: white;
            border-radius: 4px;
            margin-right: 5px;
            text-decoration: none;
        }
        .actions a.delete {
            background: #e74c3c;
        }
        .actions a:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<h2>Manage Users</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Country</th>
            <th>City</th>
            <th>Registered</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['first_name']) ?></td>
            <td><?= htmlspecialchars($u['last_name']) ?></td>
            <td><?= htmlspecialchars($u['country']) ?></td>
            <td><?= htmlspecialchars($u['city']) ?></td>
            <td><?= $u['created_at'] ?></td>
            <td class="actions">
          
                <a href="delete_user.php?id=<?= $u['id'] ?>" class="delete" onclick="return confirm('Are you sure to delete this user?');">Delete</a>
                
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
