<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Your admin session has expired. Please sign in again.']);
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/stylist_images.php';
$legacyPhotoDirectory = __DIR__ . '/../assets/images/stylists/';
$newPhotoPath = null;

function removeManagedStylistPhoto(?string $fileName, string $directory): void
{
    if (!is_string($fileName) || !preg_match('/\A[0-9a-f]{32}\.(?:jpg|png|webp|gif)\z/', $fileName)) {
        return;
    }

    $path = $directory . $fileName;
    if (is_file($path) && !unlink($path)) {
        error_log('[manage_stylists] Could not remove replaced stylist photo: ' . $fileName);
    }
}

try {
    ensureStylistImageColumns($conn);

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['action'] ?? '') === 'list') {
        $result = $conn->query('SELECT id, name, experience, email, status, photo, photo_data IS NOT NULL AS has_photo FROM stylists ORDER BY id DESC');
        $stylists = [];
        while ($row = $result->fetch_assoc()) {
            $legacyPhoto = trim((string) ($row['photo'] ?? ''));
            $photoUrl = !empty($row['has_photo'])
                ? '../get_stylist_image.php?id=' . (int) $row['id']
                : ($legacyPhoto !== '' ? '../assets/images/stylists/' . rawurlencode(basename($legacyPhoto)) : '');
            $stylists[] = [
                'id' => (int) $row['id'],
                'name' => $row['name'],
                'experience' => $row['experience'],
                'email' => $row['email'],
                'status' => $row['status'],
                'photo' => $photoUrl,
                'photo_file' => $legacyPhoto !== '' ? basename($legacyPhoto) : '',
            ];
        }
        echo json_encode($stylists, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
        exit;
    }

    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

    if ($action === 'add' || $action === 'edit') {
        $nameInput = $_POST['name'] ?? '';
        $experienceInput = $_POST['experience'] ?? '';
        $emailInput = $_POST['email'] ?? '';
        $name = is_string($nameInput) ? trim($nameInput) : '';
        $experience = is_string($experienceInput) ? trim($experienceInput) : '';
        $email = is_string($emailInput) ? trim($emailInput) : '';
        $status = ($_POST['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';

        if ($name === '' || mb_strlen($name) > 100) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'Enter a stylist name with no more than 100 characters.']);
            exit;
        }
        if ($action === 'edit' && (!$id || $id < 1)) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'A valid stylist ID is required to edit.']);
            exit;
        }

        $photoFileName = null;
        $photoMime = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = $_FILES['photo'];
            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            if ($upload['error'] !== UPLOAD_ERR_OK) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'The photo upload did not complete.']);
                exit;
            }
            if ($upload['size'] > 20 * 1024 * 1024) {
                http_response_code(413);
                echo json_encode(['success' => false, 'message' => 'Choose a photo no larger than 20 MB.']);
                exit;
            }
            $photoMime = (new finfo(FILEINFO_MIME_TYPE))->file($upload['tmp_name']);
            if (!in_array($photoMime, $allowedMimeTypes, true)) {
                http_response_code(415);
                echo json_encode(['success' => false, 'message' => 'Use a JPEG, PNG, WebP, or GIF photo.']);
                exit;
            }
            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
            ];
            if (!is_dir($legacyPhotoDirectory) && !mkdir($legacyPhotoDirectory, 0755, true) && !is_dir($legacyPhotoDirectory)) {
                throw new RuntimeException('The stylist photo directory could not be created.');
            }
            $photoFileName = bin2hex(random_bytes(16)) . '.' . $extensions[$photoMime];
            $newPhotoPath = $legacyPhotoDirectory . $photoFileName;
            if (!move_uploaded_file($upload['tmp_name'], $newPhotoPath)) {
                $newPhotoPath = null;
                http_response_code(500);
                echo json_encode(['success' => false, 'message' => 'The uploaded photo could not be saved.']);
                exit;
            }
        }

        if ($action === 'add') {
            if ($photoFileName !== null) {
                $stmt = $conn->prepare('INSERT INTO stylists (name, experience, email, status, photo, photo_data, photo_mime) VALUES (?, ?, ?, ?, ?, NULL, NULL)');
                $stmt->bind_param('sssss', $name, $experience, $email, $status, $photoFileName);
            } else {
                $stmt = $conn->prepare('INSERT INTO stylists (name, experience, email, status) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('ssss', $name, $experience, $email, $status);
            }
            $stmt->execute();
            $newPhotoPath = null;
            echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
            $stmt->close();
            exit;
        }

        $previousPhoto = null;
        if ($photoFileName !== null) {
            $stmt = $conn->prepare('SELECT photo FROM stylists WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $previousPhotoRow = $stmt->get_result()->fetch_assoc();
            $previousPhoto = $previousPhotoRow['photo'] ?? null;
            $stmt->close();

            $stmt = $conn->prepare('UPDATE stylists SET name = ?, experience = ?, email = ?, status = ?, photo = ?, photo_data = NULL, photo_mime = NULL WHERE id = ?');
            $stmt->bind_param('sssssi', $name, $experience, $email, $status, $photoFileName, $id);
        } else {
            $stmt = $conn->prepare('UPDATE stylists SET name = ?, experience = ?, email = ?, status = ? WHERE id = ?');
            $stmt->bind_param('ssssi', $name, $experience, $email, $status, $id);
        }
        $stmt->execute();
        $updated = $stmt->affected_rows > 0;
        $stmt->close();
        if (!$updated) {
            $stmt = $conn->prepare('SELECT id FROM stylists WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $updated = $stmt->get_result()->num_rows > 0;
            $stmt->close();
        }
        if (!$updated) {
            if ($newPhotoPath !== null && is_file($newPhotoPath)) {
                unlink($newPhotoPath);
                $newPhotoPath = null;
            }
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'This stylist no longer exists. Reload the page and try again.']);
            exit;
        }
        $newPhotoPath = null;
        if ($photoFileName !== null) {
            removeManagedStylistPhoto(is_string($previousPhoto) ? $previousPhoto : null, $legacyPhotoDirectory);
        }
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'delete') {
        if (!$id || $id < 1) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'A valid stylist ID is required.']);
            exit;
        }
        $stmt = $conn->prepare('SELECT photo FROM stylists WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $previousPhotoRow = $stmt->get_result()->fetch_assoc();
        $previousPhoto = $previousPhotoRow['photo'] ?? null;
        $stmt->close();

        $stmt = $conn->prepare('DELETE FROM stylists WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();
        if (!$deleted) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'This stylist no longer exists.']);
            exit;
        }
        removeManagedStylistPhoto(is_string($previousPhoto) ? $previousPhoto : null, $legacyPhotoDirectory);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'toggle_status') {
        $newStatus = ($_POST['status'] ?? '') === 'inactive' ? 'inactive' : 'active';
        if (!$id || $id < 1) {
            http_response_code(422);
            echo json_encode(['success' => false, 'message' => 'A valid stylist ID is required.']);
            exit;
        }
        $stmt = $conn->prepare('UPDATE stylists SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $newStatus, $id);
        $stmt->execute();
        $updated = $stmt->affected_rows > 0;
        $stmt->close();
        echo json_encode(['success' => true, 'updated' => $updated]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Unknown stylist action.']);
} catch (Throwable $error) {
    if ($newPhotoPath !== null && is_file($newPhotoPath) && !unlink($newPhotoPath)) {
        error_log('[manage_stylists] Could not remove failed-upload photo: ' . basename($newPhotoPath));
    }
    http_response_code(500);
    $diagnosticId = bin2hex(random_bytes(4));
    error_log('[manage_stylists][' . $diagnosticId . '] ' . $error);
    $isLocalRequest = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
    $message = $isLocalRequest
        ? 'Stylist operation failed: ' . $error->getMessage()
        : 'Stylist operation failed. Reference: ' . $diagnosticId;
    echo json_encode(['success' => false, 'message' => $message]);
}
