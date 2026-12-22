<?php
$c = new mysqli('localhost', 'root', '', 'salon_bookings');
if ($c->connect_error) die('FAIL');
$c->query("CREATE TABLE IF NOT EXISTS contact_message (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255) NOT NULL, phone VARCHAR(50) NOT NULL, email VARCHAR(255), message TEXT NOT NULL, status ENUM('unread', 'read') DEFAULT 'unread', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
echo "DONE";
?>
