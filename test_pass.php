<?php
$password = 'admin123';
$hash = '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa';

echo "Testing 'admin123' against stored hash:\n";
if (password_verify($password, $hash)) {
    echo "MATCH: The stored hash is correct.\n";
} else {
    echo "FAIL: The stored hash does NOT match 'admin123'.\n";
    echo "Generating new hash for 'admin123'...\n";
    echo password_hash($password, PASSWORD_DEFAULT) . "\n";
}
?>
