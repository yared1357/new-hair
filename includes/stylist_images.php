<?php
function ensureStylistImageColumns(mysqli $conn): void
{
    $columns = [
        'photo_data' => 'MEDIUMBLOB NULL',
        'photo_mime' => 'VARCHAR(50) DEFAULT NULL',
    ];
    foreach ($columns as $column => $definition) {
        $result = $conn->query("SHOW COLUMNS FROM stylists LIKE '$column'");
        if ($result && $result->num_rows === 0) {
            $conn->query("ALTER TABLE stylists ADD COLUMN $column $definition");
        }
    }
}
