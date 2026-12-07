<?php

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['error' => 'Gunakan formulir AI Toy Finder.']);
    exit;
}

require_once __DIR__ . '/partials/toy_finder.php';
$request = toy_finder_request($_POST);
if ($request === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Ceritakan kebutuhanmu dalam 1 sampai 500 karakter.']);
    exit;
}

try {
    require __DIR__ . '/koneksi.php';
    if (is_file(__DIR__ . '/ai_config.php')) require_once __DIR__ . '/ai_config.php';
    $apiKey = trim(getenv('GEMINI_API_KEY') ?: (defined('GEMINI_API_KEY') ? GEMINI_API_KEY : ''));
    echo json_encode(toy_finder_recommend(toy_finder_candidates($conn), $request, $apiKey), JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $error) {
    error_log('toy finder: ' . $error->getMessage());
    http_response_code(503);
    echo json_encode(['error' => 'Rekomendasi belum bisa dimuat. Coba lagi sebentar.']);
}
