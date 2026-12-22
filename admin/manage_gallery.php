<?php
/**
 * Manage Gallery Backend
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

$jsonFile = __DIR__ . '/../data/gallery.json';
$uploadDir = __DIR__ . '/../assets/images/gallery/';

// Ensure upload dir exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

function getGallery($file) {
    if (!file_exists($file)) return [];
    $content = file_get_contents($file);
    return json_decode($content, true) ?? [];
}

function saveGallery($file, $data) {
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

// GET List
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'list') {
    echo json_encode(getGallery($jsonFile));
    exit;
}

// POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $gallery = getGallery($jsonFile);
    
    if ($action === 'add') {
        $title = $_POST['title'] ?? '';
        $imageUrl = '';

        if (isset($_FILES['imageFile']) && $_FILES['imageFile']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['imageFile'];
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('gallery_') . '.' . $ext;
            $targetPath = $uploadDir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                // Start relative to root
                $imageUrl = 'assets/images/gallery/' . $filename; 
            } else {
                echo json_encode(['success' => false, 'message' => 'File move failed']);
                exit;
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No file uploaded']);
            exit;
        }

        // Generate ID
        $maxId = 0;
        foreach ($gallery as $item) {
            if ($item['id'] > $maxId) $maxId = $item['id'];
        }

        $newItem = [
            'id' => $maxId + 1,
            'title' => $title,
            'image' => $imageUrl
        ];

        $gallery[] = $newItem;
        
        if (saveGallery($jsonFile, $gallery)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Save failed']);
        }
        exit;
    }

    if ($action === 'delete') {
        $id = intval($_POST['id']);
        $filtered = [];
        $deleted = false;
        
        foreach ($gallery as $item) {
            if ($item['id'] === $id) {
                // If local file, delete it
                if (strpos($item['image'], 'assets/images/gallery/') !== false) {
                    $filepath = __DIR__ . '/../' . $item['image'];
                    if (file_exists($filepath)) {
                        unlink($filepath);
                    }
                }
                $deleted = true;
            } else {
                $filtered[] = $item;
            }
        }

        if ($deleted) {
            saveGallery($jsonFile, array_values($filtered));
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID not found']);
        }
        exit;
    }
    if ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $title = $_POST['title'] ?? '';
        $newImageUrl = '';

        if (isset($_FILES['imageFile']) && $_FILES['imageFile']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['imageFile'];
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('gallery_') . '.' . $ext;
            $targetPath = $uploadDir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $newImageUrl = 'assets/images/gallery/' . $filename;
            } else {
                echo json_encode(['success' => false, 'message' => 'File move failed']);
                exit;
            }
        }

        $updated = false;
        foreach ($gallery as &$item) {
            if ($item['id'] === $id) {
                $item['title'] = $title;
                if ($newImageUrl) {
                    // Delete old file if local and different
                    if (strpos($item['image'], 'assets/images/gallery/') !== false && $item['image'] !== $newImageUrl) {
                        $oldFilepath = __DIR__ . '/../' . $item['image'];
                        if (file_exists($oldFilepath)) {
                            unlink($oldFilepath);
                        }
                    }
                    $item['image'] = $newImageUrl;
                }
                $updated = true;
                break;
            }
        }

        if ($updated) {
            if (saveGallery($jsonFile, $gallery)) {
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
