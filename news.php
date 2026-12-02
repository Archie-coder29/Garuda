<?php
session_start();
require 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$res = mysqli_query($conn, "SELECT * FROM articles WHERE id = '$id'");
$a = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : null;

// If this article is an external link, redirect straight to it.
if ($a && !empty($a['external_url'])) {
    header('Location: ' . $a['external_url']);
    exit;
}

function resolveArticleImage($row) {
    if (!$row || empty($row['gambar']) || $row['gambar'] === 'default_article.jpg') {
        return 'Images/logo.jpg';
    }
    return 'Images/' . ltrim($row['gambar'], '/');
}

function resolveArticleAlt($row) {
    if (!$row) {
        return 'Toko Mainan Garuda article';
    }
    if (!empty($row['alt_gambar'])) {
        return trim($row['alt_gambar']);
    }
    $kat = !empty($row['kategori']) ? ' - ' . $row['kategori'] : '';
    return trim($row['judul'] . $kat);
}

$img = $a ? resolveArticleImage($a) : 'Images/logo.jpg';
$img_alt = $a ? resolveArticleAlt($a) : 'Toko Mainan Garuda';

function penulisInitials($nama) {
    $parts = preg_split('/\s+/', trim((string) $nama));
    $first = isset($parts[0][0]) ? $parts[0][0] : '';
    $second = isset($parts[1][0]) ? $parts[1][0] : '';
    return strtoupper($first . $second);
}
function readTime($konten) {
    $words = str_word_count(strip_tags((string) $konten));
    return max(1, (int) ceil($words / 200));
}
function articleLink($a) {
    if (!empty($a['external_url'])) { return htmlspecialchars($a['external_url']); }
    return 'news.php?id=' . (int) $a['id'];
}

$PAGE_TITLE = ($a ? $a['judul'] : 'News not found') . ' - Toko Mainan Garuda';
if ($a) {
    $META_DESC = mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($a['konten']))), 0, 155);
    $META_KEYWORDS = strtolower($a['kategori']) . ', ' . (!empty($a['tags']) ? $a['tags'] . ', ' : '') . 'wooden educational toys, parenting tips, Montessori toys';
}
$BASE = '';
$ACTIVE = 'news';

// Previous / next article (by id, within published articles)
$prev_a = $next_a = null;
$related = [];
$toys = [];
if ($a) {
    $pid = (int) $a['id'];
    $pr = mysqli_query($conn, "SELECT id, judul FROM articles WHERE id < $pid AND LOWER(status)='published' ORDER BY id DESC LIMIT 1");
    if ($pr) { $prev_a = mysqli_fetch_assoc($pr); }
    $nr = mysqli_query($conn, "SELECT id, judul FROM articles WHERE id > $pid AND LOWER(status)='published' ORDER BY id ASC LIMIT 1");
    if ($nr) { $next_a = mysqli_fetch_assoc($nr); }

    // Related articles: same category first, fill with latest others
    $kat = mysqli_real_escape_string($conn, $a['kategori']);
    $rr = mysqli_query($conn, "SELECT * FROM articles WHERE id <> $pid AND LOWER(status)='published' AND kategori='$kat' ORDER BY tanggal_rilis DESC LIMIT 3");
    if ($rr) { while ($row = mysqli_fetch_assoc($rr)) { $related[] = $row; } }
    if (count($related) < 3) {
        $need = 3 - count($related);
        $exclude = implode(',', array_merge([$pid], array_column($related, 'id')));
        $rr2 = mysqli_query($conn, "SELECT * FROM articles WHERE id NOT IN ($exclude) AND LOWER(status)='published' ORDER BY tanggal_rilis DESC LIMIT $need");
        if ($rr2) { while ($row = mysqli_fetch_assoc($rr2)) { $related[] = $row; } }
    }

    // A couple of toys to cross-sell alongside the article
    $tq = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 2");
    if ($tq) { while ($row = mysqli_fetch_assoc($tq)) { $toys[] = $row; } }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<?php include 'partials/head.php'; ?>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include 'partials/customer_header.php'; ?>

<?php if ($a): ?>
<!-- Secondary bar: breadcrumb + reading meta (mirrors the site's existing sub-bar pattern) -->
<div class="bg-primary-container/10 border-b border-surface-container pt-20">
<div class="max-w-7xl mx-auto px-gutter py-3 flex flex-wrap items-center justify-between gap-3">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-sm text-label-sm text-on-surface-variant overflow-x-auto whitespace-nowrap">
<a class="hover:text-primary transition-colors flex items-center gap-1.5" href="home.php"><span class="material-symbols-outlined text-[14px]">home</span><span>Home</span></a>
<span class="text-outline/60 text-[10px]">/</span>
<a class="hover:text-primary transition-colors" href="articles.php">News</a>
<span class="text-outline/60 text-[10px]">/</span>
<span class="text-primary font-semibold truncate max-w-[220px] sm:max-w-md"><?= htmlspecialchars($a['judul']) ?></span>
</nav>
<div class="flex items-center gap-3 font-label-sm text-label-sm">
<span class="inline-flex items-center gap-1 text-[#4E9F3D] bg-[#4E9F3D]/10 px-2.5 py-0.5 rounded-full border border-[#4E9F3D]/20"><span class="material-symbols-outlined text-[13px]">check_circle</span> Reviewed Article</span>
<span class="text-outline">•</span>
<span class="text-on-surface-variant flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">schedule</span><?= readTime($a['konten']) ?> min read</span>
</div>
</div>
</div>
<?php endif; ?>

<main class="w-full bg-background min-h-screen">
<div class="max-w-7xl mx-auto px-gutter py-space-lg">

<?php if (!$a): ?>
<div class="py-24 flex flex-col items-center justify-center text-center gap-3 text-on-surface-variant">
    <span class="material-symbols-outlined text-[56px] text-outline">search_off</span>
    <h1 class="font-headline-md text-on-surface font-semibold">News not found</h1>
    <a href="articles.php" class="mt-2 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-lg font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors"><span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to News</a>
</div>
<?php else: ?>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl">

<!-- ============================== ARTICLE COLUMN ============================== -->
<article class="lg:col-span-8 bg-surface-container-lowest rounded-[28px] p-6 sm:p-10 shadow-[0_10px_30px_rgba(0,0,0,0.04)]">

    <!-- Category badges -->
    <div class="flex flex-wrap items-center gap-2 mb-4">
        <span class="px-3.5 py-1 text-[11px] font-semibold tracking-wide uppercase bg-primary-container/30 text-on-primary-container rounded-full border border-primary-container/40"><?= htmlspecialchars($a['kategori']) ?></span>
        <?php if (!empty($a['tags'])): $first_tag = trim(explode(',', $a['tags'])[0]); if ($first_tag): ?>
        <span class="px-3 py-1 text-[11px] font-medium text-on-surface-variant bg-surface-container rounded-full">#<?= htmlspecialchars($first_tag) ?></span>
        <?php endif; endif; ?>
    </div>

    <!-- Title -->
    <h1 class="font-headline-xl text-[28px] sm:text-[34px] text-on-surface font-semibold leading-tight tracking-tight mb-6"><?= htmlspecialchars($a['judul']) ?></h1>

    <!-- Author & meta + share bar -->
    <div class="flex flex-wrap items-center justify-between gap-4 py-4 border-y border-surface-container mb-8">
        <div class="flex items-center gap-3.5">
            <div class="relative shrink-0">
                <div class="w-12 h-12 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed font-bold ring-2 ring-primary-container/40"><?= htmlspecialchars(penulisInitials($a['penulis'])) ?></div>
                <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-[#4E9F3D] rounded-full ring-2 ring-surface-container-lowest" title="Verified"></span>
            </div>
            <div>
                <div class="font-label-lg font-bold text-on-surface flex items-center gap-1.5">
                    <?= htmlspecialchars($a['penulis']) ?>
                    <span class="material-symbols-outlined text-primary text-[15px]" title="Verified author">verified</span>
                </div>
                <div class="font-label-sm text-label-sm text-on-surface-variant flex items-center gap-2">
                    <span><?= htmlspecialchars($a['kategori']) ?> Contributor</span>
                    <span>•</span>
                    <time><?= date('d F Y', strtotime($a['tanggal_rilis'])) ?></time>
                </div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-[11px] font-medium text-outline mr-1 hidden sm:inline">Share:</span>
            <a href="https://wa.me/?text=<?= urlencode($a['judul'] . ' - ' . articleLink($a)) ?>" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-[#4E9F3D]/10 text-[#4E9F3D] hover:bg-[#4E9F3D] hover:text-white transition-all flex items-center justify-center" title="Share via WhatsApp">
                <span class="material-symbols-outlined text-[18px]">chat</span>
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(articleLink($a)) ?>" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-secondary-container/60 text-on-secondary-container hover:bg-secondary hover:text-on-secondary transition-all flex items-center justify-center" title="Share on Facebook">
                <span class="material-symbols-outlined text-[18px]">thumb_up</span>
            </a>
            <button type="button" onclick="copyArticleLink()" class="w-9 h-9 rounded-full bg-primary-container/20 text-primary hover:bg-primary hover:text-on-primary transition-all flex items-center justify-center" title="Copy link">
                <span class="material-symbols-outlined text-[18px]">link</span>
            </button>
        </div>
    </div>

    <!-- Hero / Header image -->
    <figure class="mb-8">
        <div class="w-full aspect-[16/9] rounded-2xl overflow-hidden bg-surface-container-low shadow-sm">
            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($img_alt) ?>" class="w-full h-full object-cover" onerror="if(!this.dataset.fb){this.dataset.fb=1;this.src='Images/logo.jpg';}else if(this.dataset.fb==1){this.dataset.fb=2;this.src='Images/logo.png';}">
        </div>
        <?php if (!empty($a['alt_gambar'])): ?>
        <figcaption class="mt-2 text-center font-label-sm text-outline"><?= htmlspecialchars($a['alt_gambar']) ?></figcaption>
        <?php endif; ?>
    </figure>

    <!-- Key takeaway callout -->
    <div class="bg-primary-container/10 border-l-4 border-primary rounded-r-2xl p-5 mb-8">
        <div class="flex items-start gap-3.5">
            <div class="w-8 h-8 rounded-lg bg-primary-container/40 text-on-primary-container flex items-center justify-center shrink-0 mt-0.5">
                <span class="material-symbols-outlined text-[18px]">lightbulb</span>
            </div>
            <div>
                <h4 class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold mb-1">Key Takeaway</h4>
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed"><?= htmlspecialchars(mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($a['konten']))), 0, 180)) ?>…</p>
            </div>
        </div>
    </div>

    <?php
    // Content is authored in the admin rich-text editor (HTML). Render as HTML.
    $konten_html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $a['konten']);
    if ($konten_html === strip_tags($konten_html)) {
        $konten_html = nl2br(htmlspecialchars($a['konten']));
    }
    ?>
    <div id="articleBody" class="article-content font-body-lg text-body-lg text-on-surface leading-relaxed"><?= $konten_html ?></div>

    <!-- Tags -->
    <?php if (!empty($a['tags'])): ?>
    <div class="mt-10 pt-6 border-t border-surface-container flex flex-wrap items-center gap-2">
        <span class="font-label-sm text-label-sm font-semibold text-on-surface-variant mr-1 flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">sell</span>Topics:</span>
        <?php foreach (array_filter(array_map('trim', explode(',', $a['tags']))) as $tag): ?>
        <span class="text-[11px] font-medium bg-surface-container hover:bg-primary-container/20 px-3 py-1.5 rounded-lg border border-surface-container transition-colors">#<?= htmlspecialchars($tag) ?></span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Extended author box -->
    <div class="mt-8 p-6 bg-primary-container/10 rounded-2xl border border-primary-container/20 flex flex-col sm:flex-row items-center sm:items-start gap-5">
        <div class="w-16 h-16 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed font-bold text-xl ring-4 ring-surface-container-lowest shrink-0"><?= htmlspecialchars(penulisInitials($a['penulis'])) ?></div>
        <div class="text-center sm:text-left">
            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3 mb-1">
                <h4 class="font-label-lg font-bold text-on-surface"><?= htmlspecialchars($a['penulis']) ?></h4>
                <span class="text-[11px] font-semibold text-primary bg-primary-container/30 px-2.5 py-0.5 rounded-full inline-block">Garuda Contributor</span>
            </div>
            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">Writes about <?= htmlspecialchars(strtolower($a['kategori'])) ?> and mindful, screen-free play for Toko Mainan Garuda's parenting community.</p>
        </div>
    </div>

    <!-- Prev / Next -->
    <?php if ($prev_a || $next_a): ?>
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
        <?php if ($prev_a): ?>
        <a class="p-4 rounded-xl border border-surface-container hover:border-primary bg-surface-container-lowest hover:bg-primary-container/5 transition-all flex flex-col gap-2" href="news.php?id=<?= $prev_a['id'] ?>">
            <span class="text-[11px] font-bold text-primary uppercase tracking-wider flex items-center gap-1"><span class="material-symbols-outlined text-[13px]">arrow_back</span> Previous Article</span>
            <p class="font-label-md text-on-surface font-semibold line-clamp-2"><?= htmlspecialchars($prev_a['judul']) ?></p>
        </a>
        <?php else: ?><div></div><?php endif; ?>
        <?php if ($next_a): ?>
        <a class="p-4 rounded-xl border border-surface-container hover:border-primary bg-surface-container-lowest hover:bg-primary-container/5 transition-all flex flex-col gap-2 text-right" href="news.php?id=<?= $next_a['id'] ?>">
            <span class="text-[11px] font-bold text-primary uppercase tracking-wider flex items-center justify-end gap-1">Next Article <span class="material-symbols-outlined text-[13px]">arrow_forward</span></span>
            <p class="font-label-md text-on-surface font-semibold line-clamp-2"><?= htmlspecialchars($next_a['judul']) ?></p>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</article>
<!-- ============================== END ARTICLE COLUMN ============================== -->

<!-- ============================== SIDEBAR ============================== -->
<aside class="lg:col-span-4 flex flex-col gap-space-md">
<div class="lg:sticky lg:top-24 flex flex-col gap-space-md">

    <!-- Table of contents (auto-built from headings in the article) -->
    <div id="tocBox" class="hidden bg-surface-container-lowest rounded-2xl p-5 shadow-[0_6px_20px_rgba(0,0,0,0.04)]">
        <h3 class="font-label-md text-label-md font-bold text-on-surface uppercase tracking-wider flex items-center gap-2 pb-3 mb-3 border-b border-surface-container">
            <span class="material-symbols-outlined text-primary text-[18px]">list</span> Table of Contents
        </h3>
        <nav id="tocNav" class="flex flex-col gap-1 font-label-sm text-label-sm text-on-surface-variant"></nav>
    </div>

    <!-- Cross-sell: recommended toys -->
    <?php if (count($toys) > 0): ?>
    <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-[0_6px_20px_rgba(0,0,0,0.04)]">
        <div class="flex items-center justify-between mb-4">
            <div>
                <span class="text-[10px] font-bold tracking-widest text-primary uppercase">From the Shop</span>
                <h3 class="font-label-lg font-bold text-on-surface">Toys Worth Exploring</h3>
            </div>
            <span class="w-8 h-8 rounded-full bg-primary-container/30 text-on-primary-container flex items-center justify-center"><span class="material-symbols-outlined text-[16px]">extension</span></span>
        </div>
        <div class="flex flex-col gap-3">
        <?php foreach ($toys as $t):
            $timg = !empty($t['gambar']) ? 'Images/' . $t['gambar'] : 'Images/logo.jpg';
            $talt = !empty($t['alt_gambar']) ? $t['alt_gambar'] : ($t['nama_produk'] . ' - wooden educational toy');
        ?>
        <a href="product/detail.php?id=<?= $t['id'] ?>" class="flex items-center gap-3 p-2.5 rounded-xl bg-surface-container-low hover:bg-primary-container/10 transition-all group">
            <img src="<?= htmlspecialchars($timg) ?>" alt="<?= htmlspecialchars($talt) ?>" class="w-14 h-14 rounded-lg object-cover bg-surface-container-lowest border border-surface-container shrink-0" onerror="this.src='Images/logo.jpg'">
            <div class="flex-1 min-w-0">
                <h4 class="font-label-sm text-label-sm font-bold text-on-surface truncate group-hover:text-primary"><?= htmlspecialchars($t['nama_produk']) ?></h4>
                <span class="font-label-sm text-label-sm font-extrabold text-primary">Rp <?= number_format($t['harga'], 0, ',', '.') ?></span>
            </div>
            <span class="material-symbols-outlined text-[16px] text-outline group-hover:text-primary">chevron_right</span>
        </a>
        <?php endforeach; ?>
        </div>
        <a href="shop.php" class="block text-center w-full mt-4 py-2.5 px-4 bg-primary hover:bg-primary-container hover:text-on-primary-container text-on-primary rounded-full font-label-sm text-label-sm font-semibold transition-all">Open the Shop <span class="material-symbols-outlined text-[14px] align-middle">arrow_forward</span></a>
    </div>
    <?php endif; ?>

    <!-- Newsletter -->
    <div class="bg-primary-container/15 rounded-2xl p-6 border border-primary-container/30">
        <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center mb-3">
            <span class="material-symbols-outlined text-primary text-[18px]">mail</span>
        </div>
        <h3 class="font-label-lg font-bold text-on-surface mb-1">Garuda Parenting Club</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">Get weekly screen-free play guides and a 15% discount on our wooden toy collection.</p>
        <form class="flex flex-col gap-2.5" onsubmit="event.preventDefault(); this.reset(); alert('Thanks for subscribing!');">
            <input class="w-full font-body-sm text-body-sm px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-surface-container focus:outline-none focus:ring-2 focus:ring-primary-container" placeholder="Enter your email..." required type="email">
            <button class="w-full py-2.5 px-4 bg-primary hover:bg-primary-container hover:text-on-primary-container text-on-primary font-label-sm text-label-sm font-bold rounded-xl transition-all" type="submit">Join Now</button>
        </form>
    </div>

</div>
</aside>
<!-- ============================== END SIDEBAR ============================== -->

</div>

<!-- ============================== RELATED ARTICLES ============================== -->
<?php if (count($related) > 0): ?>
<section class="mt-16 pt-12 border-t border-surface-container">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-3">
        <div>
            <span class="font-label-sm text-label-sm font-bold uppercase tracking-wider text-primary block">Keep Reading</span>
            <h2 class="font-headline-md text-on-surface font-semibold mt-1">More Articles You Might Like</h2>
        </div>
        <a class="font-label-sm text-label-sm font-semibold text-primary hover:text-on-primary-container inline-flex items-center gap-1 group" href="articles.php">
            View all News &amp; Guides <span class="material-symbols-outlined text-[14px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
        <?php foreach ($related as $r):
            $rimg = resolveArticleImage($r);
            $ralt = resolveArticleAlt($r);
        ?>
        <a href="<?= articleLink($r) ?>" <?= !empty($r['external_url']) ? 'target="_blank" rel="noopener"' : '' ?> class="group bg-surface-container-lowest rounded-2xl border border-surface-container overflow-hidden shadow-[0_6px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_10px_28px_rgba(122,88,47,0.1)] hover:-translate-y-1 transition-all duration-300 flex flex-col">
            <div class="h-40 overflow-hidden relative">
                <img src="<?= htmlspecialchars($rimg) ?>" alt="<?= htmlspecialchars($ralt) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="if(!this.dataset.fb){this.dataset.fb=1;this.src='Images/logo.jpg';}else if(this.dataset.fb==1){this.dataset.fb=2;this.src='Images/logo.png';}">
                <span class="absolute top-3 left-3 bg-surface/90 backdrop-blur-sm text-primary text-[10px] font-bold px-2.5 py-1 rounded-full"><?= htmlspecialchars($r['kategori']) ?></span>
            </div>
            <div class="p-5 flex-grow flex flex-col justify-between">
                <div>
                    <span class="font-label-sm text-[11px] text-outline flex items-center gap-1.5 mb-2"><span class="material-symbols-outlined text-[13px] text-primary">schedule</span><?= readTime($r['konten']) ?> min read</span>
                    <h3 class="font-label-lg text-on-surface font-bold leading-snug group-hover:text-primary transition-colors line-clamp-2"><?= htmlspecialchars($r['judul']) ?></h3>
                </div>
                <div class="mt-4 pt-3 border-t border-surface-container flex items-center justify-between font-label-sm text-label-sm text-primary font-semibold">
                    <span>Read More</span>
                    <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>
</div>
</main>

<style>
.article-content h1,.article-content h2,.article-content h3{font-weight:600;line-height:1.3;margin:1.4em 0 .6em;color:#1b1c1c;}
.article-content h1{font-size:28px;} .article-content h2{font-size:23px;} .article-content h3{font-size:19px;}
.article-content p{margin:0 0 1.1em;}
.article-content a{color:#7a582f;text-decoration:underline;}
.article-content ul,.article-content ol{margin:0 0 1.1em 1.5em;} .article-content ul{list-style:disc;} .article-content ol{list-style:decimal;}
.article-content img{max-width:100%;height:auto;border-radius:14px;margin:1em 0;}
.article-content video,.article-content iframe{max-width:100%;border-radius:14px;margin:1em 0;}
.article-content table{border-collapse:collapse;width:100%;margin:1em 0;}
.article-content th,.article-content td{border:1px solid #d3c4b7;padding:8px 12px;}
.article-content blockquote{border-left:4px solid #c49a6c;background:#f6f3f2;border-radius:0 14px 14px 0;padding:1em 1.25em;color:#4f453b;margin:1.2em 0;font-style:italic;}
</style>

<?php include 'partials/customer_footer.php'; ?>
<?php include 'partials/news_translate.php'; ?>

<script src="assets/cart.js"></script>
<script>
function copyArticleLink() {
  navigator.clipboard.writeText(window.location.href).then(() => alert('Link copied to clipboard!'));
}
// Auto-build a Table of Contents from h2/h3 headings inside the article body
document.addEventListener('DOMContentLoaded', function () {
  const body = document.getElementById('articleBody');
  const tocBox = document.getElementById('tocBox');
  const tocNav = document.getElementById('tocNav');
  if (!body || !tocBox || !tocNav) return;
  const headings = body.querySelectorAll('h2, h3');
  if (headings.length === 0) return;
  let i = 0;
  headings.forEach(h => {
    i++;
    const id = 'section-' + i;
    h.id = id;
    const link = document.createElement('a');
    link.href = '#' + id;
    link.textContent = h.textContent;
    link.className = 'py-1.5 px-2 rounded-lg hover:bg-primary-container/15 hover:text-primary transition-colors border-l-2 border-transparent hover:border-primary' + (h.tagName === 'H3' ? ' ml-3 text-[12px]' : ' font-medium');
    link.addEventListener('click', function (e) {
      e.preventDefault();
      document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    tocNav.appendChild(link);
  });
  tocBox.classList.remove('hidden');
});
</script>
</body>
</html>