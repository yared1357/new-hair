<?php
/**
 * Process Update Password
 * Validates and updates user password in JSON file
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: change_password.php');
    exit;
}

$current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
$new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
$confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

// Validation
if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
    $_SESSION['flash_error'] = 'All fields are required';
    header('Location: change_password.php');
    exit;
}

if ($new_password !== $confirm_password) {
    $_SESSION['flash_error'] = 'New passwords do not match';
    header('Location: change_password.php');
    exit;
}

if (strlen($new_password) < 4) {
    $_SESSION['flash_error'] = 'Password must be at least 4 characters long';
    header('Location: change_password.php');
    exit;
}

// Include database connection
require_once __DIR__ . '/../includes/db_connect.php';

// Find user and verify current password
$userId = $_SESSION['admin_id'];

// Get current password hash from DB
$stmt = $conn->prepare("SELECT password_hash FROM admin_users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    $_SESSION['flash_error'] = 'User not found';
    header('Location: change_password.php');
    exit;
}

// Verify current password
if (!password_verify($current_password, $user['password_hash'])) {
    $_SESSION['flash_error'] = 'Incorrect current password';
    header('Location: change_password.php');
    exit;
}

// Update password in DB
$new_hash = password_hash($new_password, PASSWORD_DEFAULT);
$updateStmt = $conn->prepare("UPDATE admin_users SET password_hash = ?, must_change_password = 0 WHERE id = ?");
$updateStmt->bind_param("si", $new_hash, $userId);

if ($updateStmt->execute()) {
    $_SESSION['flash_success'] = 'Password updated successfully!';
    header('Location: change_password.php');
    exit;
} else {
    $_SESSION['flash_error'] = 'Failed to update password. Database error: ' . $conn->error;
    header('Location: change_password.php');
    exit;
}
?>
