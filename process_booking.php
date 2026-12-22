<?php
/**
 * Process Booking Form Submission (JSON Version)
 * Handles AJAX booking requests and saves to JSON file
 */

header('Content-Type: application/json');

// Initialize response
$response = [
    'success' => false,
    'message' => ''
];

try {
    // Check if request is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method");
    }

    // Get and sanitize input data
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    $booking_date = isset($_POST['booking_date']) ? trim($_POST['booking_date']) : '';
    $booking_time = isset($_POST['booking_time']) ? trim($_POST['booking_time']) : '';
    $style_service = isset($_POST['style_service']) ? trim($_POST['style_service']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    // Validate required fields
    if (empty($name)) throw new Exception('Please enter your name');
    if (empty($phone)) throw new Exception('Please enter your phone number');
    if (empty($booking_date)) throw new Exception('Please select a booking date');
    if (empty($booking_time)) throw new Exception('Please select a booking time');
    if (empty($style_service)) throw new Exception('Please select a service');

    // Validate date is in the future
    $selected_date = strtotime($booking_date);
    $today = strtotime(date('Y-m-d'));

    if ($selected_date < $today) {
        throw new Exception('Please select a future date');
    }

    // Validate email if provided
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Please enter a valid email address');
    }

    // Define data file path
    $dataFile = __DIR__ . '/data/bookings.json';
    
    // Create data directory if it doesn't exist
    if (!file_exists(dirname($dataFile))) {
        mkdir(dirname($dataFile), 0755, true);
    }

    // Load existing bookings
    $bookings = [];
    if (file_exists($dataFile)) {
        $jsonContent = file_get_contents($dataFile);
        if ($jsonContent) {
            $bookings = json_decode($jsonContent, true);
            if (!is_array($bookings)) {
                $bookings = [];
            }
        }
    }

    // Generate new ID
    $newId = 1;
    if (!empty($bookings)) {
        foreach ($bookings as $b) {
            if (isset($b['id']) && $b['id'] >= $newId) {
                $newId = $b['id'] + 1;
            }
        }
    }

    // Create new booking record
    $newBooking = [
        'id' => $newId,
        'name' => htmlspecialchars($name),
        'phone' => htmlspecialchars($phone),
        'email' => htmlspecialchars($email),
        'booking_date' => $booking_date,
        'booking_time' => $booking_time,
        'style_service' => htmlspecialchars($style_service),
        'message' => htmlspecialchars($message),
        'status' => 'pending',
        'created_at' => date('Y-m-d H:i:s')
    ];

    // Add to array
    // Add to beginning of array so newest shows first
    array_unshift($bookings, $newBooking);

    // Save back to file
    if (file_put_contents($dataFile, json_encode($bookings, JSON_PRETTY_PRINT))) {
        $response['success'] = true;
        $response['message'] = 'Booking submitted successfully! We will contact you soon to confirm your appointment.';
        $response['booking_id'] = $newId;
    } else {
        throw new Exception("Failed to save booking data.");
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
