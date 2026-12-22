<?php
/**
 * Get Booking Details (MySQL Version)
 */
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($booking_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ID']);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

require_once __DIR__ . '/../includes/calendar_utils.php';

if ($booking = $result->fetch_assoc()) {
    $eth = EthiopicCalendar::gregToEth($booking['booking_date']);
    $booking['eth_date_formatted'] = "{$eth['day']} {$eth['month_name']}, {$eth['year']}";
    $booking['eth_time_formatted'] = EthiopicCalendar::convertTimeToEth($booking['booking_time']);
    echo json_encode(['success' => true, 'booking' => $booking]);
} else {
    echo json_encode(['success' => false, 'message' => 'Booking not found']);
}
