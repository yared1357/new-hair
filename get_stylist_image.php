<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/stylist_images.php';

ensureStylistImageColumns($conn);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit;
}

$stmt = $conn->prepare('SELECT photo_data, photo_mime FROM stylists WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$photo = $stmt->get_result()->fetch_assoc();
$stmt->close();
$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

if (!$photo || empty($photo['photo_data']) || !in_array($photo['photo_mime'], $allowedMimeTypes, true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $photo['photo_mime']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=3600');
echo $photo['photo_data'];
