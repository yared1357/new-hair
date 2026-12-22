<?php
require_once __DIR__ . '/includes/db_connect.php';

$result = $conn->query("SELECT logo_data, logo_mime FROM site_settings WHERE id = 1 LIMIT 1");
$logo = $result ? $result->fetch_assoc() : null;
$allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

if (!$logo || empty($logo['logo_data']) || !in_array($logo['logo_mime'], $allowedTypes, true)) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $logo['logo_mime']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
echo $logo['logo_data'];
