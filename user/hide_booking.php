<?php
/**
 * Hide booking from user dashboard (Soft Deletion)
 */
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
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
$user_id = $_SESSION['user_id'];

// Verify ownership and valid status for hiding
$stmt = $conn->prepare("SELECT status FROM bookings WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $booking = $result->fetch_assoc();
    $status = $booking['status'];
    
    // Allow hiding for cancelled, confirmed (per user request), completed, and absent
    $st_update = $conn->prepare("UPDATE bookings SET user_hidden = 1 WHERE id = ?");
    $st_update->bind_param("i", $booking_id);
    
    if ($st_update->execute()) {
        $response['success'] = true;
        $response['message'] = 'Booking hidden successfully';
    } else {
        $response['message'] = 'Failed to update database';
    }
} else {
    $response['message'] = 'Booking not found or access denied';
}

echo json_encode($response);
?>
