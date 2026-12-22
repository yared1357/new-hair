<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Your admin session has expired. Please sign in again.']);
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/blog_repository.php';

try {
    ensureBlogPostsStorage($conn);

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'list') {
        echo json_encode(listBlogPosts($conn), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
        exit;
    }

    $action = $_POST['action'] ?? '';
    $title = trim((string) ($_POST['title'] ?? ''));
    $content = (string) ($_POST['content'] ?? '');
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if (in_array($action, ['add', 'edit'], true) && ($title === '' || mb_strlen($title) > 255)) {
        http_response_code(422);
        echo json_encode(['success' => false, 'message' => 'Enter a post title with no more than 255 characters.']);
        exit;
    }

    $imagePaths = [];
    $imageMime = null;
    $destinations = [];
    $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $imageDirectory = __DIR__ . '/../assets/images/blog/';

    if (!empty($_FILES['images']['name']) && is_array($_FILES['images']['name'])) {
        if (count($_FILES['images']['name']) > 8) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Choose no more than 8 images.']);
            exit;
        }
        if (!is_dir($imageDirectory) && !mkdir($imageDirectory, 0755, true) && !is_dir($imageDirectory)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'The blog image directory could not be created.']);
            exit;
        }

        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
        foreach ($_FILES['images']['name'] as $index => $unusedName) {
            $error = $_FILES['images']['error'][$index];
            if ($error === UPLOAD_ERR_NO_FILE) continue;
            if ($error !== UPLOAD_ERR_OK) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'One of the image uploads did not complete.']);
                exit;
            }

            $image = [
                'tmp_name' => $_FILES['images']['tmp_name'][$index],
                'size' => $_FILES['images']['size'][$index],
            ];
            if ($image['size'] > 20 * 1024 * 1024) {
                http_response_code(413);
                echo json_encode(['success' => false, 'message' => 'Choose images no larger than 20 MB each.']);
                exit;
            }
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($image['tmp_name']);
            if (!in_array($mime, $allowedMimeTypes, true)) {
                http_response_code(415);
                echo json_encode(['success' => false, 'message' => 'Use JPEG, PNG, WebP, or GIF images.']);
                exit;
            }

            $fileName = 'blog_' . bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
            $destination = $imageDirectory . $fileName;
            if (!move_uploaded_file($image['tmp_name'], $destination)) {
                foreach ($destinations as $uploadedDestination) {
                    if (is_file($uploadedDestination)) unlink($uploadedDestination);
                }
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'One of the uploaded images could not be saved.']);
                exit;
            }
            $destinations[] = $destination;
            $imagePaths[] = 'assets/images/blog/' . $fileName;
            if ($imageMime === null) $imageMime = $mime;
        }
    }

    $imagePath = $imagePaths[0] ?? null;
    $imagesJson = !empty($imagePaths) ? json_encode($imagePaths, JSON_UNESCAPED_SLASHES) : null;

    if ($action === 'add') {
        $date = date('Y-m-d');
        $author = mb_substr((string) ($_SESSION['admin_name'] ?? 'Admin'), 0, 120);
        $stmt = $conn->prepare('INSERT INTO blog_posts (title, content, image_path, image_data, image_mime, images_json, date, author) VALUES (?, ?, ?, NULL, ?, ?, ?, ?)');
        $stmt->bind_param('sssssss', $title, $content, $imagePath, $imageMime, $imagesJson, $date, $author);
        $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();
        echo json_encode(['success' => true, 'id' => $newId]);
        exit;
    }

    if ($action === 'edit') {
        if (!$id || $id < 1) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'A valid post ID is required to update a post.']);
            exit;
        }

        if ($imagePath !== null) {
            $previousStmt = $conn->prepare('SELECT image_path, images_json FROM blog_posts WHERE id = ?');
            $previousStmt->bind_param('i', $id);
            $previousStmt->execute();
            $previousRow = $previousStmt->get_result()->fetch_assoc();
            $previousStmt->close();
            $previousPath = is_string($previousRow['image_path'] ?? null) ? $previousRow['image_path'] : null;
            $previousImages = json_decode((string) ($previousRow['images_json'] ?? ''), true);
            if (!is_array($previousImages)) $previousImages = [];

            $stmt = $conn->prepare('UPDATE blog_posts SET title = ?, content = ?, image_path = ?, image_data = NULL, image_mime = ?, images_json = ? WHERE id = ?');
            $stmt->bind_param('sssssi', $title, $content, $imagePath, $imageMime, $imagesJson, $id);
        } else {
            $stmt = $conn->prepare('UPDATE blog_posts SET title = ?, content = ? WHERE id = ?');
            $stmt->bind_param('ssi', $title, $content, $id);
        }
        $stmt->execute();
        $updated = $stmt->affected_rows > 0;
        $stmt->close();

        if (!$updated) {
            $stmt = $conn->prepare('SELECT id FROM blog_posts WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $exists = $stmt->get_result()->num_rows > 0;
            $stmt->close();
            if (!$exists) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'This post no longer exists. Reload the page and try again.']);
                exit;
            }
        }

        if ($imagePath !== null) {
            $oldPaths = array_merge([$previousPath ?? null], $previousImages ?? []);
            foreach (array_unique(array_filter($oldPaths)) as $oldPath) {
                if (!in_array($oldPath, $imagePaths, true) && preg_match('/\Aassets\/images\/blog\/blog_[0-9a-f]{32}\.(?:jpg|png|webp|gif)\z/', $oldPath)) {
                    $oldFile = __DIR__ . '/../' . $oldPath;
                    if (is_file($oldFile)) unlink($oldFile);
                }
            }
        }

        echo json_encode(['success' => true, 'id' => $id]);
        exit;
    }

    if ($action === 'delete') {
        if (!$id || $id < 1) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'A valid post ID is required to delete a post.']);
            exit;
        }
        $previousStmt = $conn->prepare('SELECT image_path, images_json FROM blog_posts WHERE id = ?');
        $previousStmt->bind_param('i', $id);
        $previousStmt->execute();
        $previousRow = $previousStmt->get_result()->fetch_assoc();
        $previousStmt->close();
        $previousPath = is_string($previousRow['image_path'] ?? null) ? $previousRow['image_path'] : null;
        $previousImages = json_decode((string) ($previousRow['images_json'] ?? ''), true);
        if (!is_array($previousImages)) $previousImages = [];

        $stmt = $conn->prepare('DELETE FROM blog_posts WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();
        if (!$deleted) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'This post no longer exists. Reload the page and try again.']);
            exit;
        }
        foreach (array_unique(array_filter(array_merge([$previousPath], $previousImages))) as $oldPath) {
            if (preg_match('/\Aassets\/images\/blog\/blog_[0-9a-f]{32}\.(?:jpg|png|webp|gif)\z/', $oldPath)) {
                $oldFile = __DIR__ . '/../' . $oldPath;
                if (is_file($oldFile)) unlink($oldFile);
            }
        }
        echo json_encode(['success' => true]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Unknown blog action.']);
} catch (Throwable $error) {
    error_log('[manage_blog] ' . $error->getMessage() . ' in ' . $error->getFile() . ':' . $error->getLine());
    foreach ($destinations ?? [] as $destination) {
        if (is_file($destination)) unlink($destination);
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Blog operation failed. Check the server log for details.']);
}
