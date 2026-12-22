<?php
/**
 * Public Blog Fetch
 */
header('Content-Type: application/json');
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/blog_repository.php';

try {
    echo json_encode(listBlogPosts($conn), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (Throwable $error) {
    http_response_code(500);
    echo json_encode(['error' => 'Blog posts could not be loaded.']);
}
?>
