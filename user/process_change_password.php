<?php
/**
 * Process User Password Change
 */
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: change_password.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$current_password = $_POST['current_password'];
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

if ($new_password !== $confirm_password) {
    $_SESSION['pass_error'] = "New passwords do not match!";
    header('Location: change_password.php');
    exit;
}

// Get user data
$stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($current_password, $user['password_hash'])) {
    // Current password is correct
    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
    $update = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $update->bind_param("si", $new_hash, $user_id);
    
    if ($update->execute()) {
        $_SESSION['pass_success'] = "Password updated successfully!";
    } else {
        $_SESSION['pass_error'] = "Failed to update password. Please try again.";
    }
} else {
    $_SESSION['pass_error'] = "Current password is incorrect.";
}

header('Location: change_password.php');
exit;
