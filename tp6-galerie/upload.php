<?php

declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$folder = 'uploads/';

if (!is_dir($folder)) {
    mkdir($folder, 0755, true);
}

if (!isset($_FILES['image'])) {
    header('Location: index.php?erreur=No file uploaded');
    exit;
}

$file = $_FILES['image'];

if ($file['error'] !== UPLOAD_ERR_OK) {
    header('Location: index.php?erreur=Upload error');
    exit;
}

$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
$fileInfo = finfo_open(FILEINFO_MIME_TYPE);
$detectedType = finfo_file($fileInfo, $file['tmp_name']);
finfo_close($fileInfo);

if (!in_array($detectedType, $allowedTypes, true)) {
    header('Location: index.php?erreur=Invalid type (JPG, PNG, GIF only)');
    exit;
}

if ($file['size'] > 2 * 1024 * 1024) {
    header('Location: index.php?erreur=File too large (max 2MB)');
    exit;
}

$extension = strtolower((string) pathinfo((string) $file['name'], PATHINFO_EXTENSION));
$uniqueName = uniqid('img_', true) . '_' . time() . '.' . $extension;
$destination = $folder . $uniqueName;

if (move_uploaded_file($file['tmp_name'], $destination)) {
    header('Location: index.php?success=1');
    exit;
}

header('Location: index.php?erreur=Save error');
exit;
