<?php
/**
 * Database Setup Script for Eyoba Men's Hair Salon
 * Run this file once to create the database and tables
 */

// Database credentials
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'salon_bookings';

// Create connection without database
$conn = new mysqli($host, $user, $pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Database Setup for Eyoba Men's Hair Salon</h2>";

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Database '$dbname' created successfully or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating database: " . $conn->error . "</p>";
}

// Select database
$conn->select_db($dbname);

// Create bookings table
$sql = "CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    stylist_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    booking_date DATE NOT NULL,
    booking_time VARCHAR(10) NOT NULL,
    style_service VARCHAR(100) NOT NULL,
    message TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_booking_date (booking_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Table 'bookings' created successfully or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating bookings table: " . $conn->error . "</p>";
}

foreach ([
    'cancellation_reason' => 'TEXT DEFAULT NULL',
    'user_hidden' => 'TINYINT(1) NOT NULL DEFAULT 0',
    'cancelled_by' => "ENUM('user','admin') NULL DEFAULT NULL",
] as $column => $definition) {
    $columnResult = $conn->query("SHOW COLUMNS FROM bookings LIKE '$column'");
    if ($columnResult && $columnResult->num_rows === 0) {
        $conn->query("ALTER TABLE bookings ADD COLUMN $column $definition");
    }
}
$conn->query("ALTER TABLE bookings MODIFY COLUMN status ENUM('pending','confirmed','completed','cancelled','absent') DEFAULT 'pending'");

// Create admin_users table
$sql = "CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    is_super_admin TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    reset_code_hash CHAR(64) DEFAULT NULL,
    reset_code_expires_at DATETIME DEFAULT NULL,
    reset_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Table 'admin_users' created successfully or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating admin_users table: " . $conn->error . "</p>";
}

// Create customer users table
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
$conn->query($sql);

$role_column = $conn->query("SHOW COLUMNS FROM admin_users LIKE 'is_super_admin'");
if ($role_column && $role_column->num_rows === 0) {
    $conn->query("ALTER TABLE admin_users ADD COLUMN is_super_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER full_name");
}
$adminColumns = [
    'is_active' => 'TINYINT(1) NOT NULL DEFAULT 1',
    'must_change_password' => 'TINYINT(1) NOT NULL DEFAULT 0',
    'reset_code_hash' => 'CHAR(64) DEFAULT NULL',
    'reset_code_expires_at' => 'DATETIME DEFAULT NULL',
    'reset_attempts' => 'TINYINT UNSIGNED NOT NULL DEFAULT 0',
];
foreach ($adminColumns as $column => $definition) {
    $columnResult = $conn->query("SHOW COLUMNS FROM admin_users LIKE '$column'");
    if ($columnResult && $columnResult->num_rows === 0) {
        $conn->query("ALTER TABLE admin_users ADD COLUMN $column $definition");
    }
}
$conn->query("UPDATE admin_users SET is_super_admin = (username = '0926862255')");

$sql = "CREATE TABLE IF NOT EXISTS site_settings (
    id TINYINT UNSIGNED PRIMARY KEY,
    site_name VARCHAR(120) NOT NULL,
    logo_path VARCHAR(255) DEFAULT NULL,
    logo_data MEDIUMBLOB DEFAULT NULL,
    logo_mime VARCHAR(50) DEFAULT NULL,
    primary_color CHAR(7) NOT NULL DEFAULT '#ffffff',
    button_color CHAR(7) NOT NULL DEFAULT '#f59e0b',
    body_bg_color CHAR(7) NOT NULL DEFAULT '#111827',
    body_text_color CHAR(7) NOT NULL DEFAULT '#ffffff',
    header_bg_color CHAR(7) NOT NULL DEFAULT '#0f172a',
    header_text_color CHAR(7) NOT NULL DEFAULT '#ffffff',
    footer_bg_color CHAR(7) NOT NULL DEFAULT '#0f172a',
    footer_text_color CHAR(7) NOT NULL DEFAULT '#94a3b8',
    business_address TEXT DEFAULT NULL,
    phone_numbers TEXT DEFAULT NULL,
    contact_items LONGTEXT DEFAULT NULL,
    facebook_url VARCHAR(255) DEFAULT NULL,
    instagram_url VARCHAR(255) DEFAULT NULL,
    x_url VARCHAR(255) DEFAULT NULL,
    youtube_url VARCHAR(255) DEFAULT NULL,
    tiktok_url VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql);
$conn->query("INSERT IGNORE INTO site_settings (id, site_name) VALUES (1, 'Eyoba Men''s Hair Styles')");
$siteSettingColumns = [
    'logo_data' => 'MEDIUMBLOB NULL',
    'logo_mime' => 'VARCHAR(50) DEFAULT NULL',
    'header_text_color' => "CHAR(7) NOT NULL DEFAULT '#ffffff'",
    'footer_text_color' => "CHAR(7) NOT NULL DEFAULT '#94a3b8'",
    'business_address' => 'TEXT DEFAULT NULL',
    'phone_numbers' => 'TEXT DEFAULT NULL',
    'contact_items' => 'LONGTEXT DEFAULT NULL',
    'facebook_url' => 'VARCHAR(255) DEFAULT NULL',
    'instagram_url' => 'VARCHAR(255) DEFAULT NULL',
    'x_url' => 'VARCHAR(255) DEFAULT NULL',
    'youtube_url' => 'VARCHAR(255) DEFAULT NULL',
    'tiktok_url' => 'VARCHAR(255) DEFAULT NULL',
];
foreach ($siteSettingColumns as $column => $definition) {
    $columnResult = $conn->query("SHOW COLUMNS FROM site_settings LIKE '$column'");
    if ($columnResult && $columnResult->num_rows === 0) {
        $conn->query("ALTER TABLE site_settings ADD COLUMN $column $definition");
    }
}

// Create services table
$sql = "CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price VARCHAR(50),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Table 'services' created successfully or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating services table: " . $conn->error . "</p>";
}

// Create gallery table
$sql = "CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Table 'gallery' created successfully or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating gallery table: " . $conn->error . "</p>";
}

$sql = "CREATE TABLE IF NOT EXISTS blog_posts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content MEDIUMTEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    image_data MEDIUMBLOB DEFAULT NULL,
    image_mime VARCHAR(50) DEFAULT NULL,
    date DATE NOT NULL,
    author VARCHAR(120) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_blog_date (date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
$conn->query($sql);
$conn->query("CREATE TABLE IF NOT EXISTS app_migrations (
    migration_key VARCHAR(120) PRIMARY KEY,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
$conn->query("CREATE TABLE IF NOT EXISTS hero_slides (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    image_data MEDIUMBLOB DEFAULT NULL,
    image_path VARCHAR(255) DEFAULT NULL,
    image_mime VARCHAR(50) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_hero_slides_order (is_active, sort_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Create stylists table
$sql = "CREATE TABLE IF NOT EXISTS stylists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    experience VARCHAR(100),
    email VARCHAR(100) DEFAULT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    photo VARCHAR(255) DEFAULT NULL,
    photo_data MEDIUMBLOB DEFAULT NULL,
    photo_mime VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Table 'stylists' created successfully or already exists</p>";
} else {
    echo "<p style='color: red;'>✗ Error creating stylists table: " . $conn->error . "</p>";
}

$stylistPhotoColumns = [
    'photo' => 'VARCHAR(255) DEFAULT NULL',
    'photo_data' => 'MEDIUMBLOB DEFAULT NULL',
    'photo_mime' => 'VARCHAR(50) DEFAULT NULL',
];
foreach ($stylistPhotoColumns as $column => $definition) {
    $columnResult = $conn->query("SHOW COLUMNS FROM stylists LIKE '$column'");
    if ($columnResult && $columnResult->num_rows === 0) {
        $conn->query("ALTER TABLE stylists ADD COLUMN $column $definition");
    }
}

// Remove image column if it exists
$check_img = "SHOW COLUMNS FROM stylists LIKE 'image'";
$res_img = $conn->query($check_img);
if ($res_img && $res_img->num_rows > 0) {
    $conn->query("ALTER TABLE stylists DROP COLUMN image");
    echo "<p style='color: blue;'>ℹ Removed image column from stylists</p>";
}

// Add email column if it doesn't exist
$check_email = "SHOW COLUMNS FROM stylists LIKE 'email'";
$res_email = $conn->query($check_email);
if ($res_email && $res_email->num_rows == 0) {
    $conn->query("ALTER TABLE stylists ADD COLUMN email VARCHAR(100) DEFAULT NULL AFTER experience");
    echo "<p style='color: blue;'>ℹ Added email column to stylists</p>";
}

// Check if experience column exists if table existed with specialization
$check_exp = "SHOW COLUMNS FROM stylists LIKE 'experience'";
$res_exp = $conn->query($check_exp);
if ($res_exp->num_rows == 0) {
    // Check if specialization exists to rename it
    $check_spec = "SHOW COLUMNS FROM stylists LIKE 'specialization'";
    $res_spec = $conn->query($check_spec);
    if($res_spec->num_rows > 0) {
        $conn->query("ALTER TABLE stylists CHANGE specialization experience VARCHAR(100)");
        echo "<p style='color: blue;'>ℹ Renamed specialization to experience</p>";
    } else {
        $conn->query("ALTER TABLE stylists ADD COLUMN experience VARCHAR(100) AFTER name");
        echo "<p style='color: blue;'>ℹ Added experience column</p>";
    }
}

// Check if stylist_id column exists in bookings table
$check_stylist_id = "SHOW COLUMNS FROM bookings LIKE 'stylist_id'";
$res_stylist_id = $conn->query($check_stylist_id);
if ($res_stylist_id->num_rows == 0) {
    if ($conn->query("ALTER TABLE bookings ADD COLUMN stylist_id INT DEFAULT NULL AFTER user_id")) {
        echo "<p style='color: blue;'>ℹ Added 'stylist_id' column to 'bookings' table</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding stylist_id column: " . $conn->error . "</p>";
    }
}

// Add foreign key constraint to bookings if it doesn't exist
$check_fk = "SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME = 'bookings' AND COLUMN_NAME = 'stylist_id' AND CONSTRAINT_NAME = 'fk_stylist_booking'";
$result = $conn->query($check_fk);
if ($result && $result->num_rows == 0) {
    if ($conn->query("ALTER TABLE bookings ADD CONSTRAINT fk_stylist_booking FOREIGN KEY (stylist_id) REFERENCES stylists(id) ON DELETE SET NULL")) {
        echo "<p style='color: blue;'>ℹ Added foreign key 'fk_stylist_booking'</p>";
    } else {
        echo "<p style='color: red;'>✗ Error adding foreign key: " . $conn->error . "</p>";
    }
}

// Check if default admin exists
$check_admin = "SELECT id FROM admin_users WHERE username = '0926862255'";
$result = $conn->query($check_admin);

if ($result->num_rows == 0) {
    // Create default admin user
    $default_password = 'admin123';
    $password_hash = password_hash($default_password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO admin_users (username, password_hash, full_name) 
            VALUES ('0926862255', '$password_hash', 'Administrator')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<p style='color: green;'>✓ Default admin user created successfully</p>";
        echo "<p style='background: #fff3cd; padding: 10px; border-left: 4px solid #ffc107;'>";
        echo "<strong>Default Admin Credentials:</strong><br>";
        echo "Phone Number: <strong>0926862255</strong><br>";
        echo "Password: <strong>admin123</strong><br>";
        echo "<em>Please change these credentials after first login!</em>";
        echo "</p>";
    } else {
        echo "<p style='color: red;'>✗ Error creating admin user: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Admin user already exists</p>";
}

// Insert sample bookings for testing (optional)
$check_bookings = "SELECT COUNT(*) as count FROM bookings";
$result = $conn->query($check_bookings);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    $sample_bookings = [
        ['John Doe', '+1 (555) 123-4567', 'john@example.com', '2026-01-15', '10:00 AM', 'Premium Haircut', 'Looking forward to my appointment!', 'confirmed'],
        ['Mike Smith', '+1 (555) 234-5678', 'mike@example.com', '2026-01-16', '2:00 PM', 'Beard Grooming', 'Need a beard trim', 'pending'],
        ['Robert Johnson', '+1 (555) 345-6789', NULL, '2026-01-17', '4:00 PM', 'Hair Styling', 'Special event styling needed', 'pending']
    ];
    
    $stmt = $conn->prepare("INSERT INTO bookings (name, phone, email, booking_date, booking_time, style_service, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($sample_bookings as $booking) {
        $stmt->bind_param("ssssssss", $booking[0], $booking[1], $booking[2], $booking[3], $booking[4], $booking[5], $booking[6], $booking[7]);
        $stmt->execute();
    }
    
    echo "<p style='color: green;'>✓ Sample bookings added for testing</p>";
}

// Insert sample stylists if empty
$check_stylists = "SELECT COUNT(*) as count FROM stylists";
$result = $conn->query($check_stylists);
$row = $result->fetch_assoc();

if ($row['count'] == 0) {
    $sample_stylists = [
        ['Abebe Kebede', '10 Years Expert Barber', 'abebe@example.com'],
        ['Sara Teshome', '8 Years Color Specialist', 'sara@example.com'],
        ['Dawit Girma', '5 Years Grooming Expert', 'dawit@example.com']
    ];
    $stmt = $conn->prepare("INSERT INTO stylists (name, experience, email) VALUES (?, ?, ?)");
    foreach ($sample_stylists as $s) {
        $stmt->bind_param("sss", $s[0], $s[1], $s[2]);
        $stmt->execute();
    }
    echo "<p style='color: green;'>✓ Sample stylists added</p>";
}

echo "<hr>";
echo "<h3 style='color: green;'>✓ Database setup completed successfully!</h3>";
echo "<p>You can now use the booking system and admin panel.</p>";
echo "<p><a href='index.php' style='background: #f59e0b; color: #0f172a; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-right: 10px;'>Go to Website</a>";
echo "<a href='admin/login.php' style='background: #1e293b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Go to Admin Login</a></p>";

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Eyoba Men's Hair Salon</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2 {
            color: #1e293b;
            border-bottom: 3px solid #f59e0b;
            padding-bottom: 10px;
        }
    </style>
</head>
<body>
</body>
</html>
