<?php
/**
 * Database update script for user authentication and enhanced bookings
 */
require_once 'includes/db_connect.php';

echo "<h2>Updating Database for User Authentication</h2>";

// 1. Create 'users' table (customers)
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_phone (phone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Table 'users' created successfully or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating users table: " . $conn->error . "</p>";
}

// 2. Add 'user_id' column to 'bookings' table for associations
$check_column = "SHOW COLUMNS FROM bookings LIKE 'user_id'";
$result = $conn->query($check_column);
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE bookings ADD COLUMN user_id INT DEFAULT NULL AFTER id,
            ADD CONSTRAINT fk_user_booking FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✓ Column 'user_id' added to 'bookings' table</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding user_id column: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Column 'user_id' already exists in 'bookings' table</p>";
}

// 3. Add 'cancellation_reason' column to 'bookings' table
$check_column = "SHOW COLUMNS FROM bookings LIKE 'cancellation_reason'";
$result = $conn->query($check_column);
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE bookings ADD COLUMN cancellation_reason TEXT DEFAULT NULL AFTER status";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✓ Column 'cancellation_reason' added to 'bookings' table</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding cancellation_reason column: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Column 'cancellation_reason' already exists in 'bookings' table</p>";
}

// 4. Add user booking history and cancellation source columns
foreach ([
    'user_hidden' => 'TINYINT(1) NOT NULL DEFAULT 0',
    'cancelled_by' => "ENUM('user','admin') NULL DEFAULT NULL",
] as $column => $definition) {
    $check_column = "SHOW COLUMNS FROM bookings LIKE '$column'";
    $result = $conn->query($check_column);
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE bookings ADD COLUMN $column $definition");
    }
}
$conn->query("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending','confirmed','completed','cancelled','absent') DEFAULT 'pending'");

echo "<hr>";
echo "<p>Update completed successfully!</p>";

$conn->close();
?>
