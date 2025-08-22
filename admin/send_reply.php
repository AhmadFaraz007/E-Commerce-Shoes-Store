<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    die("Access denied");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    $headers = "From: admin@mejorshoes.com\r\n";
    $headers .= "Content-type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo "Reply sent successfully!";
    } else {
        echo "Failed to send reply.";
    }
}
