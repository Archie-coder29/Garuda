<?php
// Endpoint latar belakang: memperbarui rekomendasi untuk satu halaman
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
require __DIR__ . '/koneksi.php';
require __DIR__ . '/related.php';
if (is_file(__DIR__ . '/ai_config.php')) require __DIR__ . '/ai_config.php';

if (($_POST['type'] ?? '') === 'faq') {
    require_once __DIR__ . '/partials/faq_articles.php';
    $faq = require __DIR__ . '/partials/home_faq.php';
    $apiKey = trim(getenv('GEMINI_API_KEY') ?: (defined('GEMINI_API_KEY') ? GEMINI_API_KEY : ''));
    try {
        echo json_encode(faq_articles_refresh($conn, $faq, $apiKey), JSON_INVALID_UTF8_SUBSTITUTE);
    } catch (Throwable $error) {
        error_log('faq recommendations: ' . $error->getMessage());
        http_response_code(502);
        echo json_encode(['status' => 'unavailable']);
    }
    exit;
}

$type = ($_POST['type'] ?? '') === 'article' ? 'article' : 'product';
try {
    $status = rel_refresh($conn, $type, (int) ($_POST['id'] ?? 0), defined('GEMINI_API_KEY') ? GEMINI_API_KEY : '');
} catch (Throwable $e) {
    error_log('related: ' . $e->getMessage());
    $status = 'error: ' . $e->getMessage();
}
echo json_encode(['status' => $status]);
