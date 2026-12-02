<?php
session_start();
require_once 'koneksi.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

$uid = (int) $_SESSION['user_id'];
$data = json_decode(file_get_contents('php://input'), true);

$nama    = trim((string) ($data['nama_lengkap'] ?? ''));
$telepon = trim((string) ($data['no_telepon'] ?? ''));
$alamat  = trim((string) ($data['alamat'] ?? ''));
$lat     = isset($data['lat']) && $data['lat'] !== '' ? (float) $data['lat'] : null;
$lng     = isset($data['lng']) && $data['lng'] !== '' ? (float) $data['lng'] : null;

if ($nama === '' || $telepon === '' || $alamat === '') {
    echo json_encode(['success' => false, 'message' => 'Nama, nomor telepon, dan alamat lengkap wajib diisi.']);
    exit;
}

// Auto-add latitude & longitude columns to users table if missing
$cols = [
    'latitude'  => "DECIMAL(10, 7) DEFAULT NULL",
    'longitude' => "DECIMAL(10, 7) DEFAULT NULL",
];
foreach ($cols as $col => $def) {
    $chk = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE '$col'");
    if ($chk && mysqli_num_rows($chk) === 0) {
        mysqli_query($conn, "ALTER TABLE users ADD COLUMN $col $def");
    }
}

$n_esc = mysqli_real_escape_string($conn, $nama);
$t_esc = mysqli_real_escape_string($conn, $telepon);
$a_esc = mysqli_real_escape_string($conn, $alamat);
$lat_sql = ($lat !== null) ? "'$lat'" : "NULL";
$lng_sql = ($lng !== null) ? "'$lng'" : "NULL";

$ok = mysqli_query($conn, "UPDATE users SET nama_lengkap = '$n_esc', no_telepon = '$t_esc', alamat = '$a_esc', latitude = $lat_sql, longitude = $lng_sql WHERE id = $uid");

if ($ok) {
    echo json_encode([
        'success'      => true,
        'nama_lengkap' => $nama,
        'no_telepon'   => $telepon,
        'alamat'       => $alamat,
        'lat'          => $lat,
        'lng'          => $lng,
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan alamat ke database.']);
}