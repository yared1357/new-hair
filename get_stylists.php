<?php
/**
 * AJAX - Get active stylists for public display
 */
header('Content-Type: application/json');
require_once 'includes/db_connect.php';
require_once 'includes/stylist_images.php';

ensureStylistImageColumns($conn);

$query = "SELECT id, name, experience, photo, photo_data IS NOT NULL AS has_photo FROM stylists WHERE status = 'active' ORDER BY id ASC";
$result = $conn->query($query);
$stylists = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $legacyPhoto = trim((string) ($row['photo'] ?? ''));
        $photoUrl = !empty($row['has_photo'])
            ? 'get_stylist_image.php?id=' . (int) $row['id']
            : ($legacyPhoto !== '' ? 'assets/images/stylists/' . rawurlencode(basename($legacyPhoto)) : '');
        $stylists[] = [
            'id' => (int) $row['id'],
            'name' => $row['name'],
            'experience' => $row['experience'],
            'photo' => $photoUrl,
        ];
    }
}

echo json_encode($stylists);
