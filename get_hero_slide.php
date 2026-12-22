<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/hero_slides.php';

ensureHeroSlidesStorage($conn);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit;
}

$stmt = $conn->prepare('SELECT image_data, image_path, image_mime FROM hero_slides WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$slide = $stmt->get_result()->fetch_assoc();
$stmt->close();
$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

if (!$slide || !in_array($slide['image_mime'], $allowedMimeTypes, true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $slide['image_mime']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=3600');
if (!empty($slide['image_path'])) {
    $fileName = basename($slide['image_path']);
    if (!preg_match('/\A[0-9a-f]{32}\.(?:jpg|png|webp)\z/', $fileName)) {
        http_response_code(404);
        exit;
    }
    $imagePath = __DIR__ . '/assets/images/hero-slides/' . $fileName;
    if (!is_file($imagePath) || !is_readable($imagePath)) {
        http_response_code(404);
        exit;
    }
    readfile($imagePath);
    exit;
}

if ($slide['image_data'] === null) {
    http_response_code(404);
    exit;
}
echo $slide['image_data'];
