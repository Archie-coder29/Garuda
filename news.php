<?php
session_start();
require 'koneksi.php';
require 'partials/article_links.php';
require 'partials/routes.php';
require 'partials/site.php';
require 'partials/article_translation.php';
$articleLanguage = article_language();

$slug = is_string($_GET['article'] ?? null) ? $_GET['article'] : '';
$id = ctype_digit($slug) ? (int) $slug : (int) ($_GET['id'] ?? 0);
$lookup = "id = $id";
if ($slug !== '' && !ctype_digit($slug)) {
    $safeSlug = mysqli_real_escape_string($conn, $slug);
    $lookup = "LOWER(TRIM(slug)) = LOWER('$safeSlug')";
}
$res = mysqli_query($conn, "SELECT * FROM articles WHERE $lookup AND LOWER(status) = 'published' ORDER BY id LIMIT 1");
$a = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : null;
$BASE = $slug !== '' ? '../' : '';
if ($a) {
    redirect_legacy_detail('news.php', article_path($a));
} else {
    http_response_code(404);
}

$newsletter = null;
if ($a) {
    $_SESSION['newsletter_token'] = $_SESSION['newsletter_token'] ?? bin2hex(random_bytes(32));
    $newsletterToken = $_SESSION['newsletter_token'];
    $newsletterPath = $BASE . article_path($a);
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_token'])) {
        require __DIR__ . '/partials/newsletter.php';
        $error = newsletter_signup($conn, $_POST, $newsletterToken);
        $_SESSION['newsletter_result'] = [
            'success' => $error === '',
            'text' => $error === '' ? 'Thanks for signing up!' : $error,
        ];
        header('Location: ' . $newsletterPath . '#newsletter', true, 303);
        exit;
    }
    $newsletter = $_SESSION['newsletter_result'] ?? null;
    unset($_SESSION['newsletter_result']);
}

$externalUrl = article_external_url($a['external_url'] ?? '');
$shareUrl = $a ? ($externalUrl ?: site_url(article_path($a))) : '';
if ($a && $externalUrl === '') {
    $CANONICAL_PATH = article_path($a);
} else {
    $ROBOTS = 'noindex, follow';
}
$konten_html = '';
if ($a && $externalUrl === '') {
    $konten_html = prepare_article_body($a['konten'], $a['judul'], $articleLanguage, $translationUnavailable, $BASE);
}

$img = catalog_image_path($a['gambar'] ?? null);
$img_alt = $img === 'Images/logo.jpg' ? 'Garuda Toys' : (trim($a['alt_gambar'] ?? '') ?: $a['judul']);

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
function articleLink($a, $base) {
    $url = article_external_url($a['external_url'] ?? '');
    return $url !== '' ? $url : $base . article_path($a);
}

$PAGE_TITLE = ($a ? $a['judul'] : 'News not found') . ' - Toko Mainan Garuda';
if ($a) {
    $META_DESC = mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($konten_html ?: $a['konten']))), 0, 155);
    $META_KEYWORDS = strtolower($a['kategori']) . ', ' . (!empty($a['tags']) ? $a['tags'] . ', ' : '') . 'wooden educational toys, parenting tips, Montessori toys';
}
$ACTIVE = 'news';

// Previous / next article (by id, within published articles)
$prev_a = $next_a = null;
if ($a) {
    $pid = (int) $a['id'];
    $pr = mysqli_query($conn, "SELECT id, judul, slug, external_url FROM articles WHERE id < $pid AND LOWER(status)='published' ORDER BY id DESC LIMIT 1");
    if ($pr) { $prev_a = mysqli_fetch_assoc($pr); }
    $nr = mysqli_query($conn, "SELECT id, judul, slug, external_url FROM articles WHERE id > $pid AND LOWER(status)='published' ORDER BY id ASC LIMIT 1");
    if ($nr) { $next_a = mysqli_fetch_assoc($nr); }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = <?= json_encode($BASE) ?>; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include 'partials/customer_header.php'; ?>

<?php if ($a): ?>
<!-- Secondary bar: breadcrumb + reading meta (mirrors the site's existing sub-bar pattern) -->
<div class="bg-primary-container/10 border-b border-surface-container store-header-offset">
<div class="max-w-7xl mx-auto px-gutter py-3 flex items-start gap-3">
<div class="flex min-w-0 flex-1 flex-wrap items-center justify-between gap-x-3 gap-y-2 self-center">
<nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-2 font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">
<a class="hover:text-primary transition-colors flex items-center gap-1.5" href="<?= $BASE ?>./"><span class="material-symbols-outlined text-[14px]">home</span><span>Home</span></a>
<span class="text-outline/60 text-[10px]">/</span>
<a class="hover:text-primary transition-colors" href="<?= $BASE ?>news">News</a>
<span class="text-outline/60 text-[10px]">/</span>
<span class="text-primary font-semibold truncate max-w-[220px] sm:max-w-md"><?= htmlspecialchars($a['judul']) ?></span>
</nav>
<div class="flex items-center gap-3 font-label-sm text-label-sm">
<span class="inline-flex items-center gap-1 text-[#4E9F3D] bg-[#4E9F3D]/10 px-2.5 py-0.5 rounded-full border border-[#4E9F3D]/20"><span class="material-symbols-outlined text-[13px]">check_circle</span> Reviewed Article</span>
<span class="text-outline">•</span>
<span class="text-on-surface-variant flex items-center gap-1"><span class="material-symbols-outlined text-[14px] text-primary">schedule</span><?= readTime($a['konten']) ?> min read</span>
</div>
</div>
<?php include 'partials/news_translate.php'; ?>
</div>
</div>
<?php endif; ?>

<main class="w-full bg-background min-h-screen<?= !$a ? ' store-header-offset' : '' ?>">
<div class="max-w-7xl mx-auto px-gutter py-space-lg">

<?php if (!$a): ?>
<div class="py-24 flex flex-col items-center justify-center text-center gap-3 text-on-surface-variant">
    <span class="material-symbols-outlined text-[56px] text-outline">search_off</span>
    <h1 class="font-headline-md text-on-surface font-semibold">News not found</h1>
    <a href="<?= $BASE ?>news" class="mt-2 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-lg font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors"><span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to News</a>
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
            <a href="https://wa.me/?text=<?= urlencode($a['judul'] . ' - ' . $shareUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-[#4E9F3D]/10 text-[#4E9F3D] hover:bg-[#4E9F3D] hover:text-white transition-all flex items-center justify-center" title="Share via WhatsApp">
                <span class="material-symbols-outlined text-[18px]">chat</span>
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($shareUrl) ?>" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-full bg-secondary-container/60 text-on-secondary-container hover:bg-secondary hover:text-on-secondary transition-all flex items-center justify-center" title="Share on Facebook">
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
            <img src="<?= htmlspecialchars($BASE . $img) ?>" alt="<?= htmlspecialchars($img_alt) ?>" class="w-full h-full object-cover">
        </div>
        <?php if ($img !== 'Images/logo.jpg' && !empty($a['alt_gambar'])): ?>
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
                <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed"><?= htmlspecialchars(mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($konten_html ?: $a['konten']))), 0, 180)) ?>…</p>
            </div>
        </div>
    </div>

    <div id="articleBody" lang="<?= !empty($translationUnavailable) ? 'und' : $articleLanguage ?>" class="article-content font-body-lg text-body-lg text-on-surface leading-relaxed"><?php if ($externalUrl !== ''): ?>
        <a href="<?= htmlspecialchars($externalUrl) ?>"<?= article_external_attributes($externalUrl) ?>>Read the original article</a>
    <?php else: ?>
        <?= $konten_html ?>
    <?php endif; ?></div>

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
        <a class="p-4 rounded-xl border border-surface-container hover:border-primary bg-surface-container-lowest hover:bg-primary-container/5 transition-all flex flex-col gap-2" href="<?= htmlspecialchars(articleLink($prev_a, $BASE)) ?>"<?= !empty(article_external_url($prev_a['external_url'])) ? article_external_attributes(articleLink($prev_a, $BASE)) : '' ?>>
            <span class="text-[11px] font-bold text-primary uppercase tracking-wider flex items-center gap-1"><span class="material-symbols-outlined text-[13px]">arrow_back</span> Previous Article</span>
            <p class="font-label-md text-on-surface font-semibold line-clamp-2"><?= htmlspecialchars($prev_a['judul']) ?></p>
        </a>
        <?php else: ?><div></div><?php endif; ?>
        <?php if ($next_a): ?>
        <a class="p-4 rounded-xl border border-surface-container hover:border-primary bg-surface-container-lowest hover:bg-primary-container/5 transition-all flex flex-col gap-2 text-right" href="<?= htmlspecialchars(articleLink($next_a, $BASE)) ?>"<?= !empty(article_external_url($next_a['external_url'])) ? article_external_attributes(articleLink($next_a, $BASE)) : '' ?>>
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
<div class="lg:sticky lg:top-24 lg:max-h-[calc(100vh-7rem)] lg:overflow-y-auto flex flex-col gap-space-md">

    <!-- Table of contents (auto-built from headings in the article) -->
    <div id="tocBox" class="hidden bg-surface-container-lowest rounded-2xl p-5 shadow-[0_6px_20px_rgba(0,0,0,0.04)]">
        <h3 class="font-label-md text-label-md font-bold text-on-surface uppercase tracking-wider flex items-center gap-2 pb-3 mb-3 border-b border-surface-container">
            <span class="material-symbols-outlined text-primary text-[18px]">list</span> Table of Contents
        </h3>
        <nav id="tocNav" class="flex flex-col gap-1 font-label-sm text-label-sm text-on-surface-variant"></nav>
    </div>

    <!-- Produk & artikel terkait (AI) -->
    <?php $REL_TYPE = 'article'; $REL_ID = (int) $a['id']; include 'partials/related_sidebar.php'; ?>

    <!-- Newsletter -->
    <div id="newsletter" class="bg-primary-container/15 rounded-2xl p-6 border border-primary-container/30">
        <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center mb-3">
            <span class="material-symbols-outlined text-primary text-[18px]">mail</span>
        </div>
        <h3 class="font-label-lg font-bold text-on-surface mb-1">Garuda Parenting Club</h3>
        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed mb-4">Sign up to hear from Garuda Toys about play guides and store updates.</p>
        <?php if ($newsletter): ?>
            <p role="status" class="mb-3 font-body-sm <?= $newsletter['success'] ? 'text-primary' : 'text-error' ?>"><?= htmlspecialchars($newsletter['text']) ?></p>
        <?php endif; ?>
        <form class="flex flex-col gap-2.5" method="post" action="<?= htmlspecialchars($newsletterPath) ?>">
            <input type="hidden" name="newsletter_token" value="<?= htmlspecialchars($newsletterToken) ?>">
            <label class="sr-only" for="newsletter-email">Email address</label>
            <input class="w-full font-body-sm text-body-sm px-4 py-2.5 rounded-xl bg-surface-container-lowest border border-surface-container focus:outline-none focus:ring-2 focus:ring-primary-container" id="newsletter-email" name="newsletter_email" autocomplete="email" placeholder="Enter your email..." maxlength="254" required type="email">
            <button class="w-full py-2.5 px-4 bg-primary hover:bg-primary-container hover:text-on-primary-container text-on-primary font-label-sm text-label-sm font-bold rounded-xl transition-all" type="submit">Join Now</button>
        </form>
    </div>

</div>
</aside>
<!-- ============================== END SIDEBAR ============================== -->

</div>

<?php endif; ?>
</div>
</main>

<style>
.article-content h1,.article-content h2,.article-content h3{font-weight:600;line-height:1.3;margin:1.4em 0 .6em;color:#1b1c1c;}
.article-content h1{font-size:28px;} .article-content h2{font-size:23px;} .article-content h3{font-size:19px;}
.article-content h2,.article-content h3{scroll-margin-top:calc(var(--store-header-height) + .5rem);}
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

<script src="<?= $BASE ?>assets/cart.js?v=3"></script>
<script>
function copyArticleLink() {
  const url = document.querySelector('link[rel=canonical]')?.href || window.location.href;
  navigator.clipboard.writeText(url).then(() => alert('Link copied to clipboard!'));
}
// Auto-build a Table of Contents from h2/h3 headings inside the article body
document.addEventListener('DOMContentLoaded', function () {
  const body = document.getElementById('articleBody');
  const tocBox = document.getElementById('tocBox');
  const tocNav = document.getElementById('tocNav');
  if (!body || !tocBox || !tocNav) return;
  const headings = body.querySelectorAll('h2, h3');
  if (headings.length === 0) return;
  headings.forEach((h, index) => {
    const id = h.id || 'section-' + (index + 1);
    h.id = id;
    const link = document.createElement('a');
    link.href = '#' + id;
    link.textContent = h.textContent;
    link.className = 'py-1.5 px-2 rounded-lg hover:bg-primary-container/15 hover:text-primary transition-colors border-l-2 border-transparent hover:border-primary' + (h.tagName === 'H3' ? ' ml-3 text-[12px]' : ' font-medium');
    link.addEventListener('click', function (e) {
      e.preventDefault();
      history.replaceState(null, '', link.hash);
      h.scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth', block: 'start' });
    });
    tocNav.appendChild(link);
  });
  tocBox.classList.remove('hidden');
  const initialHeading = Array.from(headings).find(h => '#' + h.id === window.location.hash);
  if (initialHeading) initialHeading.scrollIntoView();
});
</script>
</body>
</html>
