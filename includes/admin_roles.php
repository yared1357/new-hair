<?php
function ensureSuperAdminRole(mysqli $conn): void
{
    $column = $conn->query("SHOW COLUMNS FROM admin_users LIKE 'is_super_admin'");
    if ($column && $column->num_rows === 0) {
        $conn->query("ALTER TABLE admin_users ADD COLUMN is_super_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER full_name");
    }

    $conn->query("UPDATE admin_users SET is_super_admin = 1 WHERE username = 'admin'");
}

function isSuperAdmin(mysqli $conn, int $adminId): bool
{
    ensureSuperAdminRole($conn);

    $stmt = $conn->prepare("SELECT is_super_admin FROM admin_users WHERE id = ?");
    $stmt->bind_param("i", $adminId);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();

    return $admin && (int) $admin['is_super_admin'] === 1;
}