<?php
/**
 * Update User Profile Logic
 */
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    if (empty($full_name)) {
        $_SESSION['prof_error'] = "Full name is required.";
        header('Location: profile.php');
        exit;
    }

    $profile_image = null;
    
    // Handle File Upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
            $upload_path = __DIR__ . '/../assets/images/profiles/' . $new_filename;
            
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                $profile_image = $new_filename;
                
                // Optional: Delete old image
                $stmt = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_assoc();
                $old_image = $res ? $res['profile_image'] : null;
                
                if ($old_image && file_exists(__DIR__ . '/../assets/images/profiles/' . $old_image)) {
                    unlink(__DIR__ . '/../assets/images/profiles/' . $old_image);
                }
            }
        }
    }

    if ($profile_image) {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, profile_image = ? WHERE id = ?");
        $stmt->bind_param("sssi", $full_name, $email, $profile_image, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
        $stmt->bind_param("ssi", $full_name, $email, $user_id);
    }

    if ($stmt->execute()) {
        $_SESSION['user_name'] = $full_name;
        if ($profile_image) $_SESSION['user_image'] = $profile_image;
        $_SESSION['prof_success'] = "Profile updated successfully!";
    } else {
        $_SESSION['prof_error'] = "Failed to update profile.";
    }
}

header('Location: profile.php');
exit;
