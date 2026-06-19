<?php
/**
 * Profile photo upload API
 */

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method.'], 405);
}

requireAuth();

if (!isset($_FILES['profile_photo']) || $_FILES['profile_photo']['error'] === UPLOAD_ERR_NO_FILE) {
    jsonResponse(['success' => false, 'message' => 'Please select a photo to upload.']);
}

$file = $_FILES['profile_photo'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    jsonResponse(['success' => false, 'message' => 'Upload failed. Please try again.']);
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedTypes, true)) {
    jsonResponse(['success' => false, 'message' => 'Only JPG, PNG, WEBP, or GIF images are allowed.']);
}

if ($file['size'] > 2 * 1024 * 1024) {
    jsonResponse(['success' => false, 'message' => 'Image must be smaller than 2MB.']);
}

$extensions = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];
$ext = $extensions[$mimeType];

try {
    $pdo = getDBConnection();
    $userId = (int) $_SESSION['user_id'];

    $uploadDir = __DIR__ . '/../uploads/profiles/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $stmt = $pdo->prepare('SELECT profile_photo FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $oldPhoto = $stmt->fetchColumn();

    $filename = 'user_' . $userId . '_' . time() . '.' . $ext;
    $filepath = $uploadDir . $filename;
    $dbPath = 'uploads/profiles/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        jsonResponse(['success' => false, 'message' => 'Failed to save uploaded file.'], 500);
    }

    $stmt = $pdo->prepare('UPDATE users SET profile_photo = ? WHERE id = ?');
    $stmt->execute([$dbPath, $userId]);

    if ($oldPhoto && file_exists(__DIR__ . '/../' . $oldPhoto)) {
        unlink(__DIR__ . '/../' . $oldPhoto);
    }

    jsonResponse([
        'success' => true,
        'message' => 'Profile photo updated successfully.',
        'photo_url' => $dbPath,
    ]);
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Upload failed. Please try again.'], 500);
}
