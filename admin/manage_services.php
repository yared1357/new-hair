<?php
/**
 * Manage Services Backend
 * Eyoba Men's Hair Salon
 */

session_start();
header('Content-Type: application/json; charset=utf-8');

// Admin check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Your admin session has expired. Please sign in again.']);
    exit;
}

$jsonFile = __DIR__ . '/../data/services.json';
$uploadDir = __DIR__ . '/../assets/images/services/';

// Ensure upload dir exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}
if (is_dir($uploadDir) && !is_writable($uploadDir)) {
    chmod($uploadDir, 0777);
}

// Helper to get data
function getServices($file) {
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    return json_decode($content, true) ?? [];
}

// Helper to save data
function saveServices($file, $data) {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json === false) return false;

    $tempFile = $file . '.tmp';
    if (file_put_contents($tempFile, $json, LOCK_EX) === false) return false;
    return rename($tempFile, $file);
}

function uploadServiceImage(array $file, string $uploadDir): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'path' => null];
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'The image upload failed.'];
    }
    if (($file['size'] ?? 0) > 20 * 1024 * 1024) {
        return ['success' => false, 'message' => 'Image size must not exceed 20 MB.'];
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];
    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowedTypes[$mimeType])) {
        return ['success' => false, 'message' => 'Upload a JPG, PNG, GIF, or WebP image.'];
    }

    $filename = 'service-' . bin2hex(random_bytes(8)) . '.' . $allowedTypes[$mimeType];
    $destination = rtrim($uploadDir, '/') . '/' . $filename;
    if (!is_writable($uploadDir)) {
        return ['success' => false, 'message' => 'The service image folder is not writable by the server.'];
    }
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'message' => 'Could not save the uploaded image. Check PHP upload and folder permissions.'];
    }

    return ['success' => true, 'path' => 'assets/images/services/' . $filename];
}

function deleteServiceImage(?string $imagePath): void {
    if (!$imagePath) return;
    $normalized = basename(str_replace('\\', '/', $imagePath));
    $fullPath = __DIR__ . '/../assets/images/services/' . $normalized;
    if (is_file($fullPath)) unlink($fullPath);
}

// Handle GET List
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'list') {
    echo json_encode(getServices($jsonFile));
    exit;
}

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $services = getServices($jsonFile);
    
    if ($action === 'add') {
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 255) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Enter a service name with no more than 255 characters.']);
            exit;
        }
        
        // Generate ID
        $maxId = 0;
        foreach ($services as $s) {
            if ($s['id'] > $maxId) $maxId = $s['id'];
        }
        
        $upload = uploadServiceImage($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], $uploadDir);
        if (!$upload['success']) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => $upload['message']]);
            exit;
        }

        $newService = [
            'id' => $maxId + 1,
            'name' => $name,
            'price' => !empty($_POST['price']) ? $_POST['price'] : null,
            'description' => $_POST['description'] ?? '',
            'image' => $upload['path'],
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        $services[] = $newService;
        if (saveServices($jsonFile, $services)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Save failed']);
        }
        exit;
    }
    
    if ($action === 'edit') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $name = trim((string) ($_POST['name'] ?? ''));
        if (!$id || $id < 1 || $name === '' || mb_strlen($name) > 255) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'A valid ID and service name are required.']);
            exit;
        }
        $found = false;
        
        $upload = uploadServiceImage($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], $uploadDir);
        if (!$upload['success']) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => $upload['message']]);
            exit;
        }

        foreach ($services as &$s) {
            if ((int) $s['id'] === (int) $id) {
                $oldImage = $s['image'] ?? null;
                $s['name'] = $name;
                $s['price'] = !empty($_POST['price']) ? $_POST['price'] : null;
                $s['description'] = $_POST['description'] ?? '';
                if ($upload['path']) {
                    $s['image'] = $upload['path'];
                    deleteServiceImage($oldImage);
                }
                $found = true;
                break;
            }
        }
        
        if ($found && saveServices($jsonFile, $services)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Update failed or ID not found']);
        }
        exit;
    }
    
    if ($action === 'delete') {
        $id = intval($_POST['id']);
        $filtered = [];
        $deleted = false;

        foreach ($services as $s) {
            if ($s['id'] === $id) {
                $deleted = true;
                deleteServiceImage($s['image'] ?? null);
            } else {
                $filtered[] = $s;
            }
        }

        if ($deleted) {
            if (saveServices($jsonFile, array_values($filtered))) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Save failed']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'ID not found']);
        }
        exit;
    }
}
?>
