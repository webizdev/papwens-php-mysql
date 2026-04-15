<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJSON(['error' => 'Method not allowed'], 405);
}

// Fix path: api/ is inside public_html/api/, so uploads/ is one level up (../uploads/)
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (empty($_FILES['file'])) {
    sendJSON(['error' => 'No file uploaded'], 400);
}

$file = $_FILES['file'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($ext, $allowed)) {
    sendJSON(['error' => 'File type not allowed. Only JPG, PNG, GIF, WEBP allowed.'], 400);
}

if ($file['size'] > 5 * 1024 * 1024) {
    sendJSON(['error' => 'File too large. Maximum 5MB.'], 400);
}

$filename = time() . '-' . mt_rand(100000, 999999) . '.' . $ext;
$destination = $uploadDir . $filename;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    sendJSON(['error' => 'Failed to save file. Check folder permissions (chmod 755).', 'path' => $uploadDir], 500);
}

$url = '/uploads/' . $filename;
sendJSON(['success' => true, 'url' => $url]);
