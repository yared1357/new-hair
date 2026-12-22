<?php
/**
 * Database update script for Stylists Management
 */
require_once 'includes/db_connect.php';

echo "<h2>Updating Database for Stylists Management</h2>";

// 1. Create 'stylists' table
$sql = "CREATE TABLE IF NOT EXISTS stylists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    experience VARCHAR(100),
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Table 'stylists' created successfully or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating stylists table: " . $conn->error . "</p>";
}

// 2. Add 'stylist_id' column to 'bookings' table
$check_column = "SHOW COLUMNS FROM bookings LIKE 'stylist_id'";
$result = $conn->query($check_column);
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE bookings ADD COLUMN stylist_id INT DEFAULT NULL AFTER style_service,
            ADD CONSTRAINT fk_stylist_booking FOREIGN KEY (stylist_id) REFERENCES stylists(id) ON DELETE SET NULL";
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✓ Column 'stylist_id' added to 'bookings' table</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding stylist_id column: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Column 'stylist_id' already exists in 'bookings' table</p>";
}

// 3. Insert some sample stylists if table is empty
$check_stylists = "SELECT COUNT(*) as count FROM stylists";
$result = $conn->query($check_stylists);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    $sample_stylists = [
        ['Abebe Kebede', '10 Years Expert Barber'],
        ['Sara Teshome', '8 Years Color Specialist'],
        ['Dawit Girma', '5 Years Grooming Expert']
    ];
    
    $stmt = $conn->prepare("INSERT INTO stylists (name, experience) VALUES (?, ?)");
    foreach ($sample_stylists as $s) {
        $stmt->bind_param("ss", $s[0], $s[1]);
        $stmt->execute();
    }
    echo "<p style='color: green;'>✓ Sample stylists added</p>";
}

echo "<hr>";
echo "<p>Stylists update completed successfully!</p>";

$conn->close();
?>
