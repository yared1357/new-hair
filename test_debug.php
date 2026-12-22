<?php
// Turn on all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Starting DB Connection Test (SQLite)...\n";

if (class_exists('PDO')) {
    echo "PDO Class Exists.\n";
    $drivers = PDO::getAvailableDrivers();
    echo "Available Drivers: " . implode(', ', $drivers) . "\n";
    
    if (in_array('sqlite', $drivers)) {
        echo "SQLite Driver Found. Attempting connection...\n";
        try {
            // Create a test database file
            $dsn = "sqlite:test_db.sqlite";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ];
            
            $pdo = new PDO($dsn, null, null, $options);
            echo "SQLite Connection Successful!\n";
            
            // Create table test
            $pdo->exec("CREATE TABLE IF NOT EXISTS test (id INTEGER PRIMARY KEY, name TEXT)");
            echo "Table created successfully.\n";
            
            // Clean up
            unset($pdo);
            unlink('test_db.sqlite');
            
        } catch (PDOException $e) {
            echo "SQLite Connection Failed: " . $e->getMessage() . "\n";
        }
    } else {
        echo "SQLite Driver NOT Found!\n";
    }
} else {
    echo "PDO Class NOT Found.\n";
}
?>
