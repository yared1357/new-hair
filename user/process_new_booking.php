<?php
/**
 * Process New Booking (User side)
 */
session_start();
require_once '../includes/db_connect.php';

require_once '../includes/calendar_utils.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Receive Ethiopian Date and convert to Gregorian
    $eth_day = isset($_POST['eth_day']) ? (int)$_POST['eth_day'] : 1;
    $eth_month = isset($_POST['eth_month']) ? (int)$_POST['eth_month'] : 1;
    $eth_year = isset($_POST['eth_year']) ? (int)$_POST['eth_year'] : 2018;
    
    $booking_date = EthiopicCalendar::ethToGreg($eth_year, $eth_month, $eth_day);
    
    $booking_time = $_POST['booking_time'];
    $style_service = $_POST['style_service'];
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    $stylist_id = $_POST['stylist_id'] ?? '';
    // If 'any' is selected, we store it as NULL in the DB
    if ($stylist_id === 'any' || empty($stylist_id)) {
        $stylist_id = null;
    } else {
        $stylist_id = intval($stylist_id);
    }

    // Get user details for duplication in bookings table (to keep existing schema functional)
    $stmt = $conn->prepare("SELECT full_name, phone, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        $name = $user['full_name'];
        $phone = $user['phone'];
        $email = $user['email'];

        $sql = "INSERT INTO bookings (user_id, stylist_id, name, phone, email, booking_date, booking_time, style_service, message, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisssssss", $user_id, $stylist_id, $name, $phone, $email, $booking_date, $booking_time, $style_service, $message);

        if ($stmt->execute()) {
            $_SESSION['book_success'] = "Appointment booked successfully! We will review it shortly.";
            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['book_error'] = "Failed to process booking. Please try again. " . $conn->error;
        }
    } else {
        $_SESSION['book_error'] = "User session error. Please login again.";
    }
}

header('Location: book_now.php');
exit;
