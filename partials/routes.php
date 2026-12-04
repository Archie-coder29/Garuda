<?php

function article_path(array $article): string {
    $slug = strtolower(trim((string) ($article['slug'] ?? '')));
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $slug) || ctype_digit($slug)) {
        $slug = (string) (int) $article['id'];
    }
    return 'news/' . $slug;
}

function product_path(array $product): string {
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($product['nama_produk'])), '-');
    return 'product/' . (int) $product['id'] . ($slug !== '' ? '-' . $slug : '');
}

function redirect_legacy_detail(string $file, string $path): void {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true) || basename($requestPath ?? '') !== $file) {
        return;
    }
    $query = $_GET;
    unset($query['id'], $query['article']);
    header('Location: ' . $path . ($query ? '?' . http_build_query($query) : ''), true, 302);
    exit;
}
