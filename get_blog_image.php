<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/blog_repository.php';

ensureBlogPostsStorage($conn);
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit;
}

$stmt = $conn->prepare('SELECT image_data, image_mime FROM blog_posts WHERE id = ? AND image_data IS NOT NULL');
$stmt->bind_param('i', $id);
$stmt->execute();
$image = $stmt->get_result()->fetch_assoc();
$stmt->close();

$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
if (!$image || !in_array($image['image_mime'], $allowedMimeTypes, true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $image['image_mime']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=3600');
echo $image['image_data'];
