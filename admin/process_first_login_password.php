<?php
session_start();

$tempAdminId = filter_var($_SESSION['admin_temp_id'] ?? null, FILTER_VALIDATE_INT);
if (!$tempAdminId || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}
$csrf = (string) ($_POST['csrf'] ?? '');
if (empty($_SESSION['first_login_csrf']) || !hash_equals($_SESSION['first_login_csrf'], $csrf)) {
    $_SESSION['first_login_error'] = 'Your form session expired. Please try again.';
    header('Location: first_login_password.php');
    exit;
}

$newPassword = (string) ($_POST['new_password'] ?? '');
$confirmPassword = (string) ($_POST['confirm_password'] ?? '');
if (strlen($newPassword) < 4) {
    $_SESSION['first_login_error'] = 'Password must be at least 4 characters.';
    header('Location: first_login_password.php');
    exit;
}
if (!hash_equals($newPassword, $confirmPassword)) {
    $_SESSION['first_login_error'] = 'The passwords do not match.';
    header('Location: first_login_password.php');
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/admin_roles.php';
ensureSuperAdminRole($conn);

$stmt = $conn->prepare('SELECT id, username, full_name, is_super_admin, is_active, must_change_password FROM admin_users WHERE id = ?');
$stmt->bind_param('i', $tempAdminId);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$admin || (int) $admin['is_active'] !== 1 || (int) $admin['must_change_password'] !== 1) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

$passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
$update = $conn->prepare('UPDATE admin_users SET password_hash = ?, must_change_password = 0 WHERE id = ?');
$update->bind_param('si', $passwordHash, $tempAdminId);
if (!$update->execute()) {
    $_SESSION['first_login_error'] = 'Could not save your password. Please try again.';
    header('Location: first_login_password.php');
    exit;
}
$update->close();

session_regenerate_id(true);
unset($_SESSION['admin_temp_id']);
unset($_SESSION['first_login_csrf']);
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_id'] = (int) $admin['id'];
$_SESSION['admin_username'] = $admin['username'];
$_SESSION['admin_name'] = $admin['full_name'];
$_SESSION['admin_is_super_admin'] = (int) $admin['is_super_admin'] === 1;

header('Location: dashboard.php');
exit;
