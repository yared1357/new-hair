<?php
/**
 * Database Configuration for Eyoba Men's Hair Salon
 * MySQL connection settings for XAMPP
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'salon_bookings');

// Create connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8mb4 for emoji support
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// Test connection function
function testConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        
        if ($conn->connect_error) {
            return false;
        }
        
        $conn->close();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>
