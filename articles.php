<?php
session_start();
require 'koneksi.php';
require 'partials/article_links.php';
require 'partials/routes.php';
require 'partials/site.php';
require 'partials/article_translation.php';
require 'partials/store_videos.php';
$articleLanguage = article_language();

// Published articles, newest first
$artikel = mysqli_query($conn, "SELECT * FROM articles WHERE LOWER(status) = 'published' ORDER BY tanggal_rilis DESC");
$articles = [];
if ($artikel) { while ($a = mysqli_fetch_assoc($artikel)) { $articles[] = $a; } }

$translationUnavailable = false;
foreach (array_chunk($articles, 12, true) as $batch) {
    $strings = [];
    $excerptIndexes = [];
    foreach ($batch as $index => $row) {
        $excerpt = trim(strip_tags($row['konten']));
        $articles[$index]['original_title'] = $row['judul'];
        $articles[$index]['excerpt'] = mb_substr($excerpt, 0, 220) . (mb_strlen($excerpt) > 220 ? '…' : '');
        $strings[] = $row['judul'];
        if ($articles[$index]['excerpt'] !== '') {
            $excerptIndexes[$index] = count($strings);
            $strings[] = $articles[$index]['excerpt'];
        }
    }
    $translations = !$translationUnavailable ? translate_article_strings($strings, $articleLanguage) : null;
    if ($translations === null) {
        $translationUnavailable = true;
        continue;
    }
    $offset = 0;
    foreach ($batch as $index => $row) {
        $articles[$index]['judul'] = $translations[$offset++];
        if (isset($excerptIndexes[$index])) {
            $articles[$index]['excerpt'] = $translations[$offset++];
        }
    }
}
$featured = $articles[0] ?? null;
$videoHub = STORE_VIDEOS;
$articlesBySlug = array_column($articles, null, 'slug');
foreach (SCREEN_TIME_VIDEO_ARTICLES as $slug) {
    $screenTimeArticle = $articlesBySlug[$slug] ?? null;
    if ($screenTimeArticle && article_external_url($screenTimeArticle['external_url'] ?? '') === '') {
        $videoHub['screen-free-play']['target'] = article_path($screenTimeArticle) . '#screen-free-play-video';
        break;
    }
}

function penulisInitials($nama) {
    $parts = preg_split('/\s+/', trim($nama));
    $first = isset($parts[0][0]) ? $parts[0][0] : '';
    $second = isset($parts[1][0]) ? $parts[1][0] : '';
    return strtoupper($first . $second);
}
function readTime($konten) {
    $words = str_word_count(strip_tags($konten));
    return max(1, (int) ceil($words / 200)) . ' min';
}
// Where should this article link to? External URL if set, else internal reader.
function articleLink($a) {
    $url = article_external_url($a['external_url'] ?? '');
    if ($url !== '') return htmlspecialchars($url);
    return htmlspecialchars(article_path($a));
}
function articleTarget($a) {
    $url = article_external_url($a['external_url'] ?? '');
    return $url !== '' ? article_external_attributes($url) : '';
}
function articleImageAlt($imagePath, $article) {
    if ($imagePath === 'Images/logo.jpg') {
        return 'Garuda Toys';
    }
    $description = trim($article['alt_gambar'] ?? '');
    return $description !== '' ? $description : $article['judul'];
}
function articleSearchText(array $article): string {
    $body = preg_replace('~<(script|style)\b[^>]*>.*?</\1\s*>~is', '', (string) ($article['konten'] ?? ''));
    $body = preg_replace('~</?(?:br|div|p|h[1-6]|li|tr|td|th|blockquote|section|figure|figcaption)\b[^>]*>~i', ' ', $body);
    $body = html_entity_decode(strip_tags($body), ENT_QUOTES | ENT_HTML5, 'UTF-8');

    return implode(' ', [
        $article['judul'],
        $article['original_title'],
        $article['kategori'] ?? '',
        $article['tags'] ?? '',
        $article['excerpt'],
        $body,
    ]);
}

$CANONICAL_PATH = 'news';
$PAGE_TITLE = 'News & Parenting Tips - Wooden Educational Toys | Toko Mainan Garuda';
$META_DESC = 'Parenting tips, Montessori guides, and reviews of non-toxic wooden educational toys for every age. Insights from Indonesian toy artisans.';
$META_KEYWORDS = 'best wooden toys for toddlers, Montessori toys benefits, how to choose safe toys for babies, age-appropriate toys for children, wooden educational toys, parenting tips';
$BASE = '';
$ACTIVE = 'news';
$USE_STORE_VIDEOS = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen store-header-offset">
<div class="flex flex-col w-full">
<div class="relative w-full overflow-hidden">
<div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[840px] h-[340px] bg-gradient-to-b from-primary-container/15 via-primary-fixed/20 to-transparent blur-3xl pointer-events-none -z-10"></div>

<div class="w-full max-w-7xl mx-auto px-gutter py-8 md:py-12 flex flex-col gap-space-xl">

<section class="flex flex-col gap-space-sm">
<div class="flex items-center justify-between gap-3">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-outline">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="home"><span class="material-symbols-outlined text-[16px]">home</span><span>Home</span></a>
<span class="text-outline-variant font-normal">/</span>
<span class="text-primary font-semibold">News</span>
</nav>
<?php include 'partials/news_translate.php'; ?>
</div>
<div class="inline-flex items-center gap-2 pt-2">
<span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
<span class="font-label-sm text-label-sm uppercase tracking-widest text-primary font-bold">Child Development &amp; Wooden Toys</span>
</div>
<h1 class="font-headline-xl text-headline-xl text-on-surface tracking-tight">The Garuda Toys Journal</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed max-w-3xl">
Find parenting ideas, tips for developing motor skills, and guides to wooden toys made by Indonesian artisans.
</p>
<!-- News search -->
<div class="relative max-w-lg mt-2" role="search">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]" aria-hidden="true">search</span>
<input id="newsSearch" class="w-full h-11 pl-11 pr-4 bg-surface-container-lowest rounded-full font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary-container shadow-sm transition-all" placeholder="Search by keyword or topic..." aria-label="Search news by keyword or topic" type="search">
</div>
<a class="store-video-link self-start" href="#video-hub">Browse videos</a>
</section>

<?php if ($featured): $featuredImage = catalog_image_path($featured['gambar'] ?? null); ?>
<section class="relative bg-surface-container-lowest rounded-lg p-space-md md:p-space-lg lg:p-10 shadow-[0_12px_40px_rgba(0,0,0,0.04)]" data-news-search="<?= htmlspecialchars(articleSearchText($featured)) ?>">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg lg:gap-10 items-center">
<a href="<?= articleLink($featured) ?>"<?= articleTarget($featured) ?> class="lg:col-span-7 relative group overflow-hidden rounded-lg aspect-[16/10] bg-surface-container-high shadow-[0_8px_24px_rgba(0,0,0,0.06)] block">
<img class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" src="<?= htmlspecialchars($featuredImage) ?>" alt="<?= htmlspecialchars(articleImageAlt($featuredImage, $featured)) ?>">
<div class="absolute inset-0 bg-gradient-to-t from-on-surface/40 via-transparent to-transparent"></div>
<div class="absolute top-4 left-4 flex flex-wrap items-center gap-2">
<span class="bg-surface/95 backdrop-blur-md text-primary font-label-sm text-label-sm px-3.5 py-1.5 rounded-full shadow-sm flex items-center gap-1.5"><span class="material-symbols-outlined text-[15px]">eco</span><?= htmlspecialchars($featured['kategori']) ?></span>
<?php if (!empty($featured['external_url'])): ?><span class="bg-primary/90 text-on-primary font-label-sm text-label-sm px-3 py-1.5 rounded-full shadow-sm flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">open_in_new</span>External</span><?php endif; ?>
</div>
<div class="absolute bottom-4 left-4 bg-on-surface/75 backdrop-blur-md text-surface font-label-sm text-label-sm px-3 py-1 rounded-full flex items-center gap-1.5"><span class="material-symbols-outlined text-[14px]">schedule</span><?= readTime($featured['konten']) ?> read</div>
</a>
<div class="lg:col-span-5 flex flex-col justify-center gap-space-md">
<div class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant flex-wrap">
<span class="font-semibold text-primary"><?= date('d F Y', strtotime($featured['tanggal_rilis'])) ?></span>
<span class="text-outline-variant">•</span>
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-primary">verified_user</span><?= htmlspecialchars($featured['penulis']) ?></span>
</div>
<a class="group" href="<?= articleLink($featured) ?>"<?= articleTarget($featured) ?>><h2 class="font-headline-lg text-headline-lg text-on-surface group-hover:text-primary transition-colors tracking-tight leading-snug"><?= htmlspecialchars($featured['judul']) ?></h2></a>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed"><?= htmlspecialchars(mb_substr($featured['excerpt'], 0, 220)) ?><?= mb_strlen($featured['excerpt']) > 220 ? '…' : '' ?></p>
<div class="pt-2 flex items-center flex-wrap gap-space-md">
<a class="inline-flex items-center gap-2 bg-primary text-on-primary font-label-lg text-label-lg px-6 py-3 rounded-full hover:bg-primary-container hover:text-on-primary-container transition-all shadow-[0_4px_16px_rgba(122,88,47,0.22)] transform hover:-translate-y-0.5 active:translate-y-0" href="<?= articleLink($featured) ?>"<?= articleTarget($featured) ?>>
<span>Read More</span><span class="material-symbols-outlined text-[18px]"><?= !empty($featured['external_url']) ? 'open_in_new' : 'arrow_forward' ?></span>
</a>
</div>
</div>
</div>
</section>
<?php endif; ?>

<?php $grid = $featured ? array_slice($articles, 1) : $articles; ?>
<section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg" id="articlesGrid">
<?php if (count($grid) > 0): ?>
<?php foreach ($grid as $row):
    $aimg = catalog_image_path($row['gambar'] ?? null);
?>
<article class="flex flex-col bg-surface-container-lowest rounded-lg p-5 shadow-[0_10px_30px_rgba(0,0,0,0.03)] hover:shadow-[0_16px_40px_rgba(122,88,47,0.08)] transition-all duration-300 group" data-news-search="<?= htmlspecialchars(articleSearchText($row)) ?>">
<a href="<?= articleLink($row) ?>"<?= articleTarget($row) ?> class="relative w-full aspect-[16/10] overflow-hidden rounded-2xl bg-surface-container-high mb-4 block">
<img class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-105" src="<?= htmlspecialchars($aimg) ?>" alt="<?= htmlspecialchars(articleImageAlt($aimg, $row)) ?>" loading="lazy">
<div class="absolute top-3 left-3 flex items-center gap-1.5">
<span class="bg-surface/90 backdrop-blur-sm text-primary font-label-sm text-label-sm px-3 py-1 rounded-full shadow-sm"><?= htmlspecialchars($row['kategori']) ?></span>
<?php if (!empty($row['external_url'])): ?><span class="bg-primary/90 text-on-primary font-label-sm text-label-sm px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1"><span class="material-symbols-outlined text-[13px]">open_in_new</span></span><?php endif; ?>
</div>
</a>
<div class="flex flex-col flex-1">
<a class="mb-2" href="<?= articleLink($row) ?>"<?= articleTarget($row) ?>><h3 class="font-headline-sm text-headline-sm text-on-surface group-hover:text-primary transition-colors line-clamp-2 leading-snug"><?= htmlspecialchars($row['judul']) ?></h3></a>
<p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mb-6"><?= htmlspecialchars(mb_substr($row['excerpt'], 0, 160)) ?><?= mb_strlen($row['excerpt']) > 160 ? '…' : '' ?></p>
<div class="mt-auto pt-4 border-t border-surface-container-low flex items-center justify-between">
<div class="flex items-center gap-2.5">
<div class="w-8 h-8 rounded-full bg-surface-container-high flex items-center justify-center text-primary font-bold text-xs"><?= htmlspecialchars(penulisInitials($row['penulis'])) ?></div>
<div class="flex flex-col">
<span class="font-label-md text-label-md text-on-surface font-semibold"><?= htmlspecialchars($row['penulis']) ?></span>
<span class="font-body-sm text-[11px] text-outline"><?= date('d M Y', strtotime($row['tanggal_rilis'])) ?></span>
</div>
</div>
<div class="flex items-center gap-1 text-outline font-label-sm text-label-sm"><span class="material-symbols-outlined text-[15px]">timer</span><span><?= readTime($row['konten']) ?></span></div>
</div>
</div>
</article>
<?php endforeach; ?>
<?php elseif (!$featured): ?>
<div class="col-span-full py-16 flex flex-col items-center justify-center text-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[48px] text-outline">article</span>
<p class="font-body-md">No articles have been published yet.</p>
</div>
<?php endif; ?>
</section>

<div id="newsEmpty" class="hidden py-10 text-center text-on-surface-variant" role="status">No news matches your search.</div>

<section id="video-hub" class="store-video-section" aria-labelledby="video-hub-heading">
    <h2 id="video-hub-heading" class="store-video-heading">Video Hub</h2>
    <div class="store-video-hub-grid">
        <?php foreach ($videoHub as $videoKey => $video): ?>
        <?php if ($video['target'] === null): ?>
        <div class="store-video-hub-card">
            <?php render_store_video($videoKey); ?>
            <span class="store-video-hub-title"><?= htmlspecialchars($video['title']) ?></span>
        </div>
        <?php continue; endif; ?>
        <a class="store-video-hub-card" href="<?= htmlspecialchars($video['target']) ?>" aria-labelledby="video-title-<?= htmlspecialchars($videoKey) ?>">
            <span class="store-video-hub-preview">
                <img src="<?= htmlspecialchars(store_video_path($videoKey, 'jpg')) ?>" alt="<?= htmlspecialchars($video['poster_alt']) ?>" loading="lazy" decoding="async">
                <span class="store-video-hub-play" aria-hidden="true"><span class="material-symbols-outlined">play_arrow</span></span>
            </span>
            <span class="store-video-hub-title" id="video-title-<?= htmlspecialchars($videoKey) ?>"><?= htmlspecialchars($video['title']) ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</section>

</div>
</div>
</div>
</main>

<?php include 'partials/customer_footer.php'; ?>

<script src="assets/cart.js?v=3"></script>
<script>
const newsSearch = document.getElementById('newsSearch');
const articlesGrid = document.getElementById('articlesGrid');
const newsEmpty = document.getElementById('newsEmpty');
const normalizeSearchText = value => value.toLowerCase().normalize('NFKD')
  .replace(/\p{M}/gu, '').replace(/[^\p{L}\p{N}]+/gu, ' ').trim();
const searchableArticles = Array.from(document.querySelectorAll('[data-news-search]'), element => ({
  element,
  text: normalizeSearchText(element.dataset.newsSearch),
}));

function filterNews() {
  const terms = normalizeSearchText(newsSearch.value).split(' ').filter(Boolean);
  let hasMatch = false;
  let gridHasMatch = false;
  for (const { element, text } of searchableArticles) {
    const matches = terms.every(term => text.includes(term));
    element.style.display = matches ? '' : 'none';
    hasMatch ||= matches;
    gridHasMatch ||= matches && element.parentElement === articlesGrid;
  }
  articlesGrid.style.display = terms.length && !gridHasMatch ? 'none' : '';
  newsEmpty.classList.toggle('hidden', terms.length === 0 || hasMatch);
}

newsSearch.addEventListener('input', filterNews);
filterNews();
</script>
</body>
</html>
