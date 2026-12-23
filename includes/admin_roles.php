<?php
function ensureSuperAdminRole(mysqli $conn): void
{
    $column = $conn->query("SHOW COLUMNS FROM admin_users LIKE 'is_super_admin'");
    if ($column && $column->num_rows === 0) {
        $conn->query("ALTER TABLE admin_users ADD COLUMN is_super_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER full_name");
    }

    foreach ([
        'is_active' => 'TINYINT(1) NOT NULL DEFAULT 1',
        'must_change_password' => 'TINYINT(1) NOT NULL DEFAULT 0',
        'reset_code_hash' => 'CHAR(64) DEFAULT NULL',
        'reset_code_expires_at' => 'DATETIME DEFAULT NULL',
        'reset_attempts' => 'TINYINT UNSIGNED NOT NULL DEFAULT 0',
    ] as $name => $definition) {
        $existingColumn = $conn->query("SHOW COLUMNS FROM admin_users LIKE '$name'");
        if ($existingColumn && $existingColumn->num_rows === 0) {
            $conn->query("ALTER TABLE admin_users ADD COLUMN $name $definition");
        }
    }

    $conn->query("UPDATE admin_users SET is_super_admin = (username = '0926862255')");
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