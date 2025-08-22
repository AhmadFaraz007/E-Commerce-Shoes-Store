<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $message) {
        // Save message to DB
        $stmt = $pdo->prepare("INSERT INTO contact_messages (user_id, name, email, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $name, $email, $message]);
        

        // Or send email to admin (optional)
        /*
        $to = 'admin@yourdomain.com';
        $subject = 'New Contact Message from ' . $name;
        $headers = "From: $email\r\nReply-To: $email\r\n";
        mail($to, $subject, $message, $headers);
        */

        $_SESSION['contact_success'] = "Thank you for contacting us! We'll get back to you soon.";
    } else {
        $_SESSION['contact_error'] = "Please fill all fields correctly.";
    }
} else {
    $_SESSION['contact_error'] = "Invalid request.";
}

header("Location: index.php");
exit;
