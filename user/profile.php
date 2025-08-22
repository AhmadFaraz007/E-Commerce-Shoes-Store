<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';

    $address = $_POST['address'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($phone) && !empty($address)) {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
           
            $update->execute([$username, $phone, $address, $hashed, $user_id]);
        } else {
            $update = $pdo->prepare("UPDATE users SET username = ?, phone = ?, address = ? WHERE id = ?");
            $update->execute([$username, $phone, $address, $user_id]);
        }

        $success = "✅ Profile updated successfully!";
        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
            background: #f9f9f9;
        }
        form {
            max-width: 500px;
            margin: auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
        h2 {
            text-align: center;
            color: #6c5ce7;
        }
        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: #6c5ce7;
            color: white;
            border: none;
            border-radius: 5px;
            width: 100%;
            font-size: 16px;
        }
        .success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<h2>Update Profile</h2>

<?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>

<form method="post">
    <label>Username:</label>
    <input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>" required>



    <label>Address:</label>
    <input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>" required>

    <label>New Password: <small>(Leave blank to keep current password)</small></label>
    <input type="password" name="password">

    <button type="submit">Update Profile</button>
</form>

</body>
</html>
