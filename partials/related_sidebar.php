<?php
/* Butuh: $conn, $BASE, $REL_TYPE ('product' | 'article'), $REL_ID */
require_once __DIR__ . '/../related.php';
require_once __DIR__ . '/routes.php';
$rel = rel_get($conn, $REL_TYPE, $REL_ID);
$sections = [
    'product' => ['Related Products', 'toys'],
    'article' => ['Related Articles', 'menu_book'],
];
// Halaman artikel: artikel dulu. Halaman produk: produk dulu.
if ($REL_TYPE === 'article') $sections = array_reverse($sections, true);
?>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-space-md content-start">
<?php foreach ($sections as $t => [$title, $icon]): if (!$rel[$t]) continue; ?>
    <section class="bg-surface-container-lowest rounded-2xl p-4 shadow-[0_10px_30px_rgba(0,0,0,0.04)] flex flex-col gap-2">
        <h2 class="font-headline-sm text-on-surface font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[20px]"><?= $icon ?></span><?= $title ?>
        </h2>
        <?php foreach ($rel[$t] as $r):
            $isProduct = $t === 'product';
            $name = $isProduct ? $r['nama_produk'] : $r['judul'];
            $url  = $BASE . ($isProduct ? product_path($r) : article_path($r));
            $pic  = $BASE . 'Images/' . (!empty($r['gambar']) && $r['gambar'] !== 'default_article.jpg' ? $r['gambar'] : 'logo.jpg');
        ?>
        <a href="<?= htmlspecialchars($url) ?>" class="group flex items-center gap-3 rounded-xl p-1.5 hover:bg-surface-container-low transition-colors">
            <img src="<?= htmlspecialchars($pic) ?>" alt="<?= htmlspecialchars($r['alt_gambar'] ?? $name) ?>" loading="lazy" class="w-16 h-16 rounded-xl object-cover bg-surface-container shrink-0" onerror="this.onerror=null;this.src='<?= $BASE ?>Images/logo.jpg'">
            <span class="flex flex-col min-w-0">
                <span class="font-body-md text-on-surface font-semibold line-clamp-2 group-hover:text-primary"><?= htmlspecialchars($name) ?></span>
                <span class="font-label-sm text-label-sm text-primary"><?= $isProduct ? 'Rp ' . number_format($r['harga'], 0, ',', '.') : htmlspecialchars($r['kategori']) ?></span>
            </span>
        </a>
        <?php endforeach; ?>
    </section>
<?php endforeach; ?>
</div>
<?php if ($rel['stale']): ?>
<script>
fetch(<?= json_encode($BASE . 'related-refresh') ?>, {
  method: 'POST',
  body: new URLSearchParams({ type: <?= json_encode($REL_TYPE) ?>, id: <?= (int) $REL_ID ?> })
}).then(r => r.json()).then(r => console.log('related:', r.status)).catch(() => {});
</script>
<?php endif; ?>