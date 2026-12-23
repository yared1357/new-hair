<?php
/**
 * Authentication Handler (JSON Version)
 * Processes admin login
 */

session_start();

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// Get and sanitize input
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validate input
if (empty($username) || empty($password)) {
    $_SESSION['login_error'] = 'Please enter both phone number and password';
    header('Location: login.php');
    exit;
}

// Include database connection
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/admin_roles.php';
ensureSuperAdminRole($conn);

// Prepare and execute query
$stmt = $conn->prepare("SELECT id, username, password_hash, full_name, is_super_admin, is_active, must_change_password FROM admin_users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$foundUser = $result->fetch_assoc();

if ($foundUser && (int) $foundUser['is_active'] === 1 && password_verify($password, $foundUser['password_hash'])) {
    if ((int) $foundUser['must_change_password'] === 1) {
        session_regenerate_id(true);
        $_SESSION['admin_temp_id'] = (int) $foundUser['id'];
        header('Location: first_login_password.php');
        exit;
    }

    // Password is correct, create session
    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_id'] = $foundUser['id'];
    $_SESSION['admin_username'] = $foundUser['username'];
    $_SESSION['admin_name'] = $foundUser['full_name'];
    $_SESSION['admin_is_super_admin'] = (int) $foundUser['is_super_admin'] === 1;
    
    // Update last login
    $updateStmt = $conn->prepare("UPDATE admin_users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
    $updateStmt->bind_param("i", $foundUser['id']);
    $updateStmt->execute();
    
    // Redirect to dashboard
    header('Location: dashboard.php');
    exit;
} else {
    // Invalid credentials
    $_SESSION['login_error'] = 'Invalid phone number or password, or this admin account is disabled';
    header('Location: login.php');
    exit;
}
?>
