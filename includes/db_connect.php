<?php
/**
 * Database Connection Script
 * Eyoba Men's Hair Salon
 */

$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP password is empty
$dbname = 'salon_bookings';

// Enable error reporting for mysqli - Skipped for compatibility
// mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Create connection
// We do not catch exceptions here so that the including script can handle them
// properly (e.g., returning JSON error vs displaying HTML error)
$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset("utf8mb4");

function sendLongDataInChunks(mysqli_stmt $statement, int $parameterIndex, string $data, int $chunkSize = 65536): void
{
	$length = strlen($data);
	for ($offset = 0; $offset < $length; $offset += $chunkSize) {
		$statement->send_long_data($parameterIndex, substr($data, $offset, $chunkSize));
	}
}
?>
