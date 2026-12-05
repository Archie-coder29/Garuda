<?php

require __DIR__ . '/partials/site.php';
require __DIR__ . '/partials/routes.php';
require __DIR__ . '/partials/article_links.php';

try {
    require __DIR__ . '/koneksi.php';
    $products = mysqli_query($conn, 'SELECT id, nama_produk FROM products ORDER BY id');
    $articles = mysqli_query(
        $conn,
        "SELECT id, slug, external_url FROM articles WHERE LOWER(status) = 'published' ORDER BY id"
    );
    if (!$products || !$articles) {
        throw new RuntimeException('Sitemap query failed.');
    }
} catch (Throwable $error) {
    http_response_code(503);
    exit;
}

$paths = ['', 'shop', 'about', 'news'];
while ($product = mysqli_fetch_assoc($products)) {
    $paths[] = product_path($product);
}
$seen = [];
while ($article = mysqli_fetch_assoc($articles)) {
    $path = article_path($article);
    if (!isset($seen[$path]) && article_external_url($article['external_url'] ?? '') === '') {
        $paths[] = $path;
    }
    $seen[$path] = true;
}

header('Content-Type: application/xml; charset=UTF-8');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($paths as $path) {
    echo '  <url><loc>' . htmlspecialchars(site_url($path), ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc></url>\n";
}
echo "</urlset>\n";
