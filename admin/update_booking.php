<?php
/**
 * Update Booking Status (MySQL Version)
 */
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Invalid request method';
    echo json_encode($response);
    exit;
}

$booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';
$reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

// Validate status
$valid_statuses = ['pending', 'confirmed', 'completed', 'cancelled', 'absent'];
if (!in_array($status, $valid_statuses)) {
    $response['message'] = 'Invalid status';
    echo json_encode($response);
    exit;
}

if ($status === 'cancelled') {
    $stmt = $conn->prepare("UPDATE bookings SET status = ?, cancellation_reason = ?, cancelled_by = 'admin' WHERE id = ?");
    $stmt->bind_param("ssi", $status, $reason, $booking_id);
} else {
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $booking_id);
}

if ($stmt->execute()) {
    $response['success'] = true;
    $response['message'] = 'Booking status updated successfully';
} else {
    $response['message'] = 'Failed to update database';
}

echo json_encode($response);
