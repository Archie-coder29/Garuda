<?php
/**
 * Media upload endpoint for the article rich-text editor (TinyMCE).
 * Accepts an uploaded file (field name "file"), stores it under /Images/articles/,
 * and returns JSON { location: "<public url>" } as TinyMCE expects.
 * Admin-only.
 */
session_start();
require '../koneksi.php';
header('Content-Type: application/json');

// Admin guard
if (!isset($_SESSION['user_id'])) { http_response_code(403); echo json_encode(['error' => 'unauthorized']); exit; }
$uid = (int) $_SESSION['user_id'];
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM users WHERE id = $uid"));
if (!$u || strtolower($u['role']) !== 'admin') { http_response_code(403); echo json_encode(['error' => 'forbidden']); exit; }

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'No file uploaded or upload failed.']);
    exit;
}

$file = $_FILES['file'];

// Max 10 MB (to allow short videos / files)
if ($file['size'] > 10 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['error' => 'File exceeds 10 MB limit.']);
    exit;
}

// Allowed types: images, video, and common documents
$allowed = [
    'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif',
    'video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/ogg' => 'ogv',
    'application/pdf' => 'pdf',
    'application/msword' => 'doc',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!isset($allowed[$mime])) {
    http_response_code(400);
    echo json_encode(['error' => 'Unsupported file type.']);
    exit;
}

$dir = __DIR__ . '/../Images/articles/';
if (!is_dir($dir)) { mkdir($dir, 0777, true); }

$ext  = $allowed[$mime];
$name = 'article_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save file.']);
    exit;
}

// Return an absolute-from-domain-root URL so the same stored HTML works from both the
// admin editor (/admin/...) and the public reader (news.php at the project root).
// Derive the project base from this script's location: strip trailing "/admin".
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])); // e.g. /Toko-Mainan-Garuda/admin
$projectBase = preg_replace('#/admin$#', '', $scriptDir);              // e.g. /Toko-Mainan-Garuda
if ($projectBase === '' ) { $projectBase = ''; }
$location = $projectBase . '/Images/articles/' . $name;
echo json_encode(['location' => $location]);
