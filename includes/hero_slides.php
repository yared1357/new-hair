<?php
function ensureHeroSlidesStorage(mysqli $conn): void
{
    $conn->query("CREATE TABLE IF NOT EXISTS hero_slides (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        title VARCHAR(180) DEFAULT NULL,
        description TEXT DEFAULT NULL,
        image_data MEDIUMBLOB DEFAULT NULL,
        image_path VARCHAR(255) DEFAULT NULL,
        image_mime VARCHAR(50) NOT NULL,
        sort_order INT NOT NULL DEFAULT 0,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_hero_slides_order (is_active, sort_order, id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $imagePathColumn = $conn->query("SHOW COLUMNS FROM hero_slides LIKE 'image_path'");
    if ($imagePathColumn && $imagePathColumn->num_rows === 0) {
        $conn->query('ALTER TABLE hero_slides ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER image_data');
    }

    $imageDataColumn = $conn->query("SHOW COLUMNS FROM hero_slides LIKE 'image_data'");
    if ($imageDataColumn) {
        $definition = $imageDataColumn->fetch_assoc();
        if ($definition && strtoupper((string) $definition['Null']) === 'NO') {
            $conn->query('ALTER TABLE hero_slides MODIFY image_data MEDIUMBLOB DEFAULT NULL');
        }
    }
}

function getHeroSlides(mysqli $conn, bool $activeOnly = true): array
{
    ensureHeroSlidesStorage($conn);
    $query = 'SELECT id, title, description, image_mime, sort_order, is_active FROM hero_slides';
    if ($activeOnly) {
        $query .= ' WHERE is_active = 1';
    }
    $query .= ' ORDER BY sort_order ASC, id ASC';
    $result = $conn->query($query);
    $slides = [];

    while ($slide = $result->fetch_assoc()) {
        $slides[] = [
            'id' => (int) $slide['id'],
            'title' => (string) ($slide['title'] ?? ''),
            'description' => (string) ($slide['description'] ?? ''),
            'image' => 'get_hero_slide.php?id=' . (int) $slide['id'],
            'sort_order' => (int) $slide['sort_order'],
            'is_active' => (bool) $slide['is_active'],
        ];
    }

    return $slides;
}

function removeManagedHeroSlideImage(?string $fileName, string $directory): void
{
    if (!is_string($fileName) || !preg_match('/\A[0-9a-f]{32}\.(?:jpg|png|webp)\z/', $fileName)) {
        return;
    }

    $path = $directory . $fileName;
    if (is_file($path) && !unlink($path)) {
        error_log('[hero_slides] Could not remove replaced slide image: ' . $fileName);
    }
}
