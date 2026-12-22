<?php
/**
 * Process User Login
 */
session_start();
require_once 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$phone = isset($_POST['full_phone']) ? trim($_POST['full_phone']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($phone) || empty($password)) {
    $_SESSION['login_error'] = 'Please enter both phone and password';
    header('Location: login.php');
    exit;
}

// Find user
$stmt = $conn->prepare("SELECT id, full_name, phone, password_hash, profile_image FROM users WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user['password_hash'])) {
    // Password is correct
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_phone'] = $user['phone'];
    $_SESSION['user_image'] = $user['profile_image'];
    
    // Update last login
    $update = $conn->prepare("UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
    $update->bind_param("i", $user['id']);
    $update->execute();
    
    header('Location: user/dashboard.php');
    exit;
} else {
    $_SESSION['login_error'] = 'Invalid phone number or password';
    header('Location: login.php');
    exit;
}
