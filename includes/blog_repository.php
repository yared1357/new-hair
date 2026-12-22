<?php
function ensureBlogPostsStorage(mysqli $conn): void
{
    $conn->query("CREATE TABLE IF NOT EXISTS blog_posts (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        content MEDIUMTEXT NOT NULL,
        image_path VARCHAR(255) DEFAULT NULL,
        image_data MEDIUMBLOB DEFAULT NULL,
        image_mime VARCHAR(50) DEFAULT NULL,
        images_json LONGTEXT DEFAULT NULL,
        date DATE NOT NULL,
        author VARCHAR(120) DEFAULT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_blog_date (date)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    $imagesColumn = $conn->query("SHOW COLUMNS FROM blog_posts LIKE 'images_json'");
    if ($imagesColumn && $imagesColumn->num_rows === 0) {
        $conn->query("ALTER TABLE blog_posts ADD COLUMN images_json LONGTEXT DEFAULT NULL AFTER image_mime");
    }

    $conn->query("CREATE TABLE IF NOT EXISTS app_migrations (
        migration_key VARCHAR(120) NOT NULL PRIMARY KEY,
        applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    $migrationKey = 'blog_json_to_mysql_v1';
    $stmt = $conn->prepare('SELECT migration_key FROM app_migrations WHERE migration_key = ?');
    $stmt->bind_param('s', $migrationKey);
    $stmt->execute();
    $alreadyMigrated = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    if ($alreadyMigrated) {
        return;
    }

    $legacyFile = __DIR__ . '/../data/blog.json';
    if (is_file($legacyFile)) {
        $legacyPosts = json_decode((string) file_get_contents($legacyFile), true);
        if (is_array($legacyPosts)) {
            $insert = $conn->prepare('INSERT IGNORE INTO blog_posts (id, title, content, image_path, date, author) VALUES (?, ?, ?, ?, ?, ?)');
            foreach ($legacyPosts as $post) {
                if (!is_array($post) || !is_numeric($post['id'] ?? null)) {
                    continue;
                }
                $id = (int) $post['id'];
                $title = mb_substr((string) ($post['title'] ?? ''), 0, 255);
                $content = (string) ($post['content'] ?? '');
                $imagePath = (string) ($post['image'] ?? '');
                $date = is_string($post['date'] ?? null) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $post['date'])
                    ? $post['date']
                    : date('Y-m-d');
                $author = mb_substr((string) ($post['author'] ?? 'Admin'), 0, 120);
                if ($id < 1 || $title === '') {
                    continue;
                }
                $insert->bind_param('isssss', $id, $title, $content, $imagePath, $date, $author);
                $insert->execute();
            }
            $insert->close();
        }
    }

    $stmt = $conn->prepare('INSERT IGNORE INTO app_migrations (migration_key) VALUES (?)');
    $stmt->bind_param('s', $migrationKey);
    $stmt->execute();
    $stmt->close();
}

function listBlogPosts(mysqli $conn): array
{
    ensureBlogPostsStorage($conn);
    $result = $conn->query('SELECT id, title, content, image_path, image_mime, images_json, image_data IS NOT NULL AS has_image, date, author FROM blog_posts ORDER BY date DESC, id DESC');
    $posts = [];

    while ($post = $result->fetch_assoc()) {
        $storedImages = json_decode((string) ($post['images_json'] ?? ''), true);
        $images = is_array($storedImages) ? array_values(array_filter($storedImages, 'is_string')) : [];
        $legacyImage = !empty($post['has_image'])
            ? 'get_blog_image.php?id=' . (int) $post['id']
            : (string) ($post['image_path'] ?? '');
        if (empty($images) && $legacyImage !== '') {
            $images = [$legacyImage];
        }

        $posts[] = [
            'id' => (int) $post['id'],
            'title' => $post['title'],
            'content' => $post['content'],
            'image' => $images[0] ?? '',
            'images' => $images,
            'date' => $post['date'],
            'author' => $post['author'] ?? 'Admin',
        ];
    }

    return $posts;
}
