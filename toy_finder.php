<?php

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['error' => 'Use the Toy Finder form to search.']);
    exit;
}

require_once __DIR__ . '/partials/toy_finder.php';
$filters = toy_finder_filters($_POST);
if ($filters === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Choose an age, skill, and budget from the options.']);
    exit;
}

try {
    require __DIR__ . '/koneksi.php';
    if (is_file(__DIR__ . '/ai_config.php')) require_once __DIR__ . '/ai_config.php';
    $apiKey = trim(getenv('GEMINI_API_KEY') ?: (defined('GEMINI_API_KEY') ? GEMINI_API_KEY : ''));
    echo json_encode(toy_finder_recommend(toy_finder_candidates($conn, $filters), $filters, $apiKey), JSON_INVALID_UTF8_SUBSTITUTE);
} catch (Throwable $error) {
    error_log('toy finder: ' . $error->getMessage());
    http_response_code(503);
    echo json_encode(['error' => 'The Toy Finder is temporarily unavailable. Please try again.']);
}
