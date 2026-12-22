<?php
/**
 * Process User Signup
 */
session_start();
require_once 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: signup.php');
    exit;
}

$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$phone = isset($_POST['full_phone']) ? trim($_POST['full_phone']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Validation
if (empty($full_name) || empty($phone) || empty($password)) {
    $_SESSION['signup_error'] = 'Please fill in all required fields';
    header('Location: signup.php');
    exit;
}

// Check if phone already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE phone = ?");
$stmt->bind_param("s", $phone);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    $_SESSION['signup_error'] = 'This phone number is already registered';
    header('Location: signup.php');
    exit;
}

// Hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare("INSERT INTO users (full_name, phone, email, password_hash) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $full_name, $phone, $email, $password_hash);

if ($stmt->execute()) {
    $_SESSION['signup_success'] = 'Account created successfully! Please login.';
    header('Location: login.php');
    exit;
} else {
    $_SESSION['signup_error'] = 'Failed to create account. Please try again.';
    header('Location: signup.php');
    exit;
}
