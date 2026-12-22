<?php
/**
 * Cancel Booking Logic (User side)
 */
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

    // Verify the booking belongs to the user and is cancellable
    $check = $conn->prepare("SELECT id FROM bookings WHERE id = ? AND user_id = ? AND status IN ('pending', 'confirmed')");
    $check->bind_param("ii", $booking_id, $user_id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $update = $conn->prepare("UPDATE bookings SET status = 'cancelled', cancellation_reason = ?, cancelled_by = 'user' WHERE id = ?");
        $update->bind_param("si", $reason, $booking_id);
        
        if ($update->execute()) {
            $_SESSION['cancel_success'] = "Booking cancelled successfully.";
        } else {
            $_SESSION['cancel_error'] = "Failed to cancel booking. Please contact support.";
        }
    } else {
        $_SESSION['cancel_error'] = "Booking not found or cannot be cancelled.";
    }
}

header('Location: bookings.php');
exit;
