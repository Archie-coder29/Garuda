<?php
session_start();
require 'koneksi.php';
require_once 'partials/routes.php';
require 'partials/store_videos.php';

// Filter inputs
$f_kategori = isset($_GET['kategori']) ? trim($_GET['kategori']) : '';
$f_usia     = isset($_GET['usia']) ? trim($_GET['usia']) : '';

// Build product query with optional filters
$where = [];
if ($f_kategori !== '') { $where[] = "kategori = '" . mysqli_real_escape_string($conn, $f_kategori) . "'"; }
if ($f_usia !== '')     { $where[] = "usia = '" . mysqli_real_escape_string($conn, $f_usia) . "'"; }
$where_sql = count($where) ? ('WHERE ' . implode(' AND ', $where)) : '';

$produk = mysqli_query($conn, "SELECT * FROM products $where_sql ORDER BY id DESC");
$total_produk = $produk ? mysqli_num_rows($produk) : 0;

// Collect products into array so both mobile and desktop layouts can render cleanly
$products_data = [];
if ($produk) {
    while ($r = mysqli_fetch_assoc($produk)) {
        $products_data[] = $r;
    }
}

// Categories (keep in sync with the admin product forms)
$cat_list = ['Sensory Skills', 'Fine Motor Skills', 'Gross Motor Skills', 'Cognitive'];

// Fixed age ranges for the age filter
$usia_list = ['0-6 Months', '6-12 Months', '1-2 Years', '3-4 Years', '5+ Years'];

$active_filters_count = ($f_kategori !== '' ? 1 : 0) + ($f_usia !== '' ? 1 : 0);

$CANONICAL_PATH = 'shop';
$PAGE_TITLE = 'Shop Educational Toys - Toko Mainan Garuda';
$META_DESC = 'Shop educational toys by age or skill. Explore wooden toys, play sets, and games from the Garuda Toys catalog.';
$META_KEYWORDS = 'wooden educational toys, Montessori wooden toys, non-toxic wooden toys for kids, age-appropriate toys for children, Indonesian handcrafted toys, SNI certified toys';
$BASE = '';
$ACTIVE = 'shop';
$USE_STORE_VIDEOS = true;
$showAnimalJumping = $active_filters_count === 0;
if ($showAnimalJumping) {
    $animalJumpingProductPath = store_animal_jumping_product_path($conn);
    if ($animalJumpingProductPath !== null) {
        $animalJumpingHref = $animalJumpingProductPath;
        $animalJumpingLabel = 'View Animal Jumping';
    } else {
        $playtimeVideoArticle = store_playtime_article_path($conn);
        $animalJumpingHref = $playtimeVideoArticle ?? '#productCatalogContainer';
        $animalJumpingLabel = $playtimeVideoArticle ? 'Read about play and social skills' : 'Explore the toy collection';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .shop-mobile-filters { top: var(--store-header-height); }
</style>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen store-header-offset pb-12">
<?php if ($showAnimalJumping): ?>
<section id="animal-jumping-video" class="max-w-7xl mx-auto px-4 md:px-gutter py-4 md:py-6 store-video-section" aria-labelledby="animal-jumping-heading">
    <div class="store-video-feature store-video-feature--animal">
        <div class="store-video-feature-copy">
            <h2 id="animal-jumping-heading">Animal <span>Jumping</span></h2>
            <p class="store-video-copy">Watch the green and pink bouncers in action.</p>
            <a class="store-video-feature-cta" href="<?= htmlspecialchars($animalJumpingHref) ?>"><?= htmlspecialchars($animalJumpingLabel) ?> <span aria-hidden="true">&rarr;</span></a>
        </div>
        <div class="store-video-feature-media">
            <?php render_store_video('animal-jumping'); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<div class="flex flex-col w-full">
<div class="relative w-full md:overflow-hidden">
<div class="hidden md:block absolute -top-24 right-1/4 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="hidden md:block absolute top-48 -left-20 w-80 h-80 bg-secondary-container/20 rounded-full blur-3xl pointer-events-none"></div>

<!-- =========================================================
     MOBILE STICKY SEARCH, FILTER & CATEGORY CHIPS (< md)
     ========================================================= -->
<div class="shop-mobile-filters md:hidden sticky z-30 bg-surface/95 backdrop-blur-md px-4 pt-2.5 pb-2 shadow-[0_4px_16px_rgba(79,97,111,0.04)]">
    <div class="flex items-center gap-2">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-outline">search</span>
            <input id="searchInputMobile" class="w-full h-11 pl-10 pr-4 bg-surface-container-lowest text-on-surface placeholder:text-outline/70 font-body-md text-body-md rounded-full outline-none focus:ring-2 focus:ring-primary-container/40 transition-all shadow-[0_2px_8px_rgba(0,0,0,0.03)]" placeholder="Search wooden educational toys..." type="text"/>
        </div>
        <button type="button" aria-label="Filter by age" onclick="toggleMobileAgeDrawer()" class="relative h-11 w-11 shrink-0 rounded-full bg-surface-container-lowest flex items-center justify-center text-secondary shadow-[0_2px_8px_rgba(0,0,0,0.03)] active:scale-95 transition-transform">
            <span class="material-symbols-outlined text-[20px]">tune</span>
            <?php if ($active_filters_count > 0): ?>
            <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-primary text-on-primary font-label-sm text-[10px] flex items-center justify-center font-bold"><?= $active_filters_count ?></span>
            <?php endif; ?>
        </button>
    </div>

    <!-- Collapsible Age Filter Drawer on Mobile -->
    <div id="mobileAgeDrawer" class="<?= $f_usia !== '' ? 'flex' : 'hidden' ?> flex-wrap items-center gap-1.5 pt-2.5">
        <span class="font-label-sm text-[11px] text-outline mr-1">Age:</span>
        <a href="shop<?= $f_kategori !== '' ? '?kategori=' . urlencode($f_kategori) : '' ?>" class="px-3 py-1 rounded-full font-label-sm text-[11px] <?= $f_usia === '' ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-low text-secondary' ?>">All Ages</a>
        <?php foreach ($usia_list as $u):
            $qs = [];
            if ($f_kategori !== '') $qs['kategori'] = $f_kategori;
            $qs['usia'] = $u;
        ?>
        <a href="shop?<?= http_build_query($qs) ?>" class="px-3 py-1 rounded-full font-label-sm text-[11px] <?= $f_usia === $u ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-low text-secondary' ?>"><?= htmlspecialchars($u) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Category Chips Horizontal Carousel -->
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-2.5 pb-1 -mx-4 px-4">
        <a href="shop<?= $f_usia !== '' ? '?usia=' . urlencode($f_usia) : '' ?>" class="shrink-0 h-8 px-4 rounded-full <?= $f_kategori === '' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-secondary hover:text-primary' ?> font-label-md text-label-md flex items-center gap-1.5 active:scale-95 transition-all">
            <span class="material-symbols-outlined text-[16px]">widgets</span>
            <span>All</span>
        </a>
        <?php foreach ($cat_list as $c):
            $qs = ['kategori' => $c];
            if ($f_usia !== '') $qs['usia'] = $f_usia;
            $is_active_cat = ($f_kategori === $c);
        ?>
        <a href="shop?<?= http_build_query($qs) ?>" class="shrink-0 h-8 px-3.5 rounded-full <?= $is_active_cat ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'bg-surface-container-lowest text-secondary hover:text-primary' ?> font-label-md text-label-md flex items-center gap-1 active:scale-95 transition-all">
            <span><?= htmlspecialchars($c) ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Mobile Sub-Header & Layout Switcher (< md) -->
<div class="md:hidden px-4 pt-3 pb-2 flex items-center justify-between">
    <div class="flex items-center gap-1.5">
        <span class="font-headline-sm text-body-lg font-semibold text-on-surface"><span id="mobileCountLabel"><?= $total_produk ?></span> Products</span>
        <span class="font-label-sm text-label-sm text-outline font-medium tracking-normal">• Educational Toys</span>
    </div>
    <div class="flex items-center gap-2">
        <button type="button" id="mobileSortBtn" onclick="cycleMobileSort()" class="h-8 px-2.5 rounded-full bg-surface-container-low text-secondary flex items-center gap-1 font-label-md text-label-md active:bg-surface-container-high transition-colors">
            <span class="material-symbols-outlined text-[16px] text-primary">swap_vert</span>
            <span id="mobileSortLabel">Newest</span>
            <span class="material-symbols-outlined text-[14px]">expand_more</span>
        </button>
        <div class="flex items-center bg-surface-container-low rounded-full p-0.5">
            <button type="button" id="btnGrid2" onclick="setMobileGrid(2)" class="w-7 h-7 rounded-full bg-surface-container-lowest text-primary flex items-center justify-center shadow-xs" title="Two columns">
                <span class="material-symbols-outlined text-[16px]">grid_view</span>
            </button>
            <button type="button" id="btnGrid1" onclick="setMobileGrid(1)" class="w-7 h-7 rounded-full text-outline flex items-center justify-center opacity-70" title="One column">
                <span class="material-symbols-outlined text-[16px]">view_agenda</span>
            </button>
        </div>
    </div>
</div>

<!-- Mobile Quality Assurance Value Micro-Banner (< md) -->
<div class="md:hidden px-4 mb-3">
    <div class="bg-gradient-to-r from-primary-fixed-dim/30 via-surface-container-lowest to-secondary-container/40 p-2.5 rounded-2xl flex items-center gap-2.5 shadow-[0_2px_10px_rgba(122,88,47,0.05)]">
        <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary-container shrink-0 flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px]">verified</span>
        </div>
        <div class="flex-1 min-w-0">
            <p class="font-label-md text-label-md font-semibold text-on-surface leading-tight">Legally Sourced Teak &amp; Mahogany FSC®</p>
            <p class="font-label-sm text-[10px] text-secondary truncate">Non-toxic, lead-free, odorless water-based paint.</p>
        </div>
        <span class="material-symbols-outlined text-primary text-[18px] shrink-0">arrow_forward_ios</span>
    </div>
</div>

<!-- =========================================================
     MAIN CONTENT CONTAINER (Desktop Header + Shared Catalog)
     ========================================================= -->
<div class="max-w-7xl mx-auto px-4 md:px-gutter py-1 md:py-space-md w-full relative z-10 flex flex-col gap-4 md:gap-space-lg">

<!-- DESKTOP Breadcrumbs & Headline (hidden on mobile) -->
<section class="hidden md:flex flex-col gap-space-xs pt-2">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="home">
<span class="material-symbols-outlined text-[16px]">home</span><span>Home</span>
</a>
<span class="text-outline/60 text-xs">/</span>
<span class="text-primary font-semibold">Shop</span>
</nav>
<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mt-2">
<div class="flex flex-col gap-1 max-w-2xl">
<div class="flex items-center gap-2">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-primary font-bold">Curated Collection 2025</span>
<span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
<span class="font-label-sm text-label-sm text-outline">SNI ISO 8124 Standard</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold">All Products</h1>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
Explore our collection of natural, educational, child-friendly wooden toys handcrafted by Indonesian artisans, SNI-certified with food-grade water-based paint.
</p>
</div>
<div class="hidden lg:flex items-center gap-3 bg-surface-container-low px-4 py-2.5 rounded-2xl shadow-sm self-start md:self-auto">
<div class="w-9 h-9 rounded-full bg-primary-container/30 text-on-primary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">eco</span>
</div>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-surface-variant">Premium Natural Materials</span>
<span class="font-label-lg text-label-lg text-on-surface font-semibold">Legal Mahogany &amp; Teak Wood</span>
</div>
</div>
</div>
</section>

<details id="toy-finder" class="scroll-mt-28 rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 md:p-space-lg">
  <summary class="cursor-pointer font-headline-sm text-headline-sm font-semibold text-primary">AI Toy Finder</summary>
  <p class="mt-2 max-w-2xl text-on-surface-variant">Ceritakan mainan yang kamu cari. Kalau pilihan persisnya belum ada, kami carikan yang paling mirip dari stok toko.</p>
  <form method="post" action="toy_finder.php" class="mt-4 grid max-w-3xl gap-3" data-toy-finder-form>
    <label class="flex flex-col gap-1 font-semibold">
      Mainan seperti apa yang kamu cari?
      <textarea name="prompt" rows="3" required maxlength="500" class="w-full rounded-md border border-outline-variant bg-surface px-3 py-2 font-normal" placeholder="Anak 5 tahun, butuh mainan yang bisa dimainkan di mobil tanpa suara. Maksimal Rp150 ribu."></textarea>
    </label>
    <div class="flex flex-wrap items-center gap-2">
      <button type="button" class="rounded-full border border-outline-variant px-3 py-2 text-sm hover:border-primary" data-toy-example="Cari hadiah untuk anak 4 tahun yang suka menyusun benda. Budget Rp150 ribu.">Hadiah untuk anak</button>
      <button type="button" class="rounded-full border border-outline-variant px-3 py-2 text-sm hover:border-primary" data-toy-example="Anak 5 tahun, butuh mainan yang bisa dimainkan di mobil tanpa suara. Maksimal Rp150 ribu.">Mainan untuk perjalanan</button>
    </div>
    <button type="submit" class="min-h-11 justify-self-start rounded-full bg-primary px-4 font-semibold text-on-primary hover:bg-on-primary-container disabled:opacity-60">Cari rekomendasi</button>
  </form>
  <p class="mt-3 text-on-surface-variant" role="status" aria-live="polite" data-toy-finder-status hidden></p>
  <ul class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-3" data-toy-finder-results hidden></ul>
  <template data-toy-finder-result>
    <li class="min-w-0">
      <a class="flex h-full items-center gap-3 rounded-xl border border-outline-variant bg-surface-container-low p-2.5 hover:border-primary" data-toy-href>
        <img alt="" width="64" height="64" class="aspect-square w-16 shrink-0 rounded-md bg-white object-contain" data-toy-image>
        <span class="min-w-0">
          <strong class="block text-on-surface" data-toy-name></strong>
          <span class="block text-xs text-on-surface-variant" data-toy-details></span>
          <span class="block font-semibold text-primary" data-toy-price></span>
          <span class="text-xs text-on-surface-variant" data-toy-age-note hidden>Rentang usia produk berbeda</span>
          <span class="mt-2 text-sm text-on-surface" data-toy-reason></span>
          <span class="mt-1 text-sm text-on-surface-variant" data-toy-play hidden></span>
        </span>
      </a>
    </li>
  </template>
</details>

<!-- DESKTOP Control Bar: Search + Filters (hidden on mobile) -->
<section class="hidden md:flex bg-surface-container-lowest p-3.5 rounded-2xl shadow-sm flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
<div class="flex items-center gap-2.5 flex-1 max-w-xl">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input id="searchInput" class="w-full h-11 pl-11 pr-4 bg-surface-container-low rounded-full font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:shadow-md transition-all" placeholder="Search toy name..." type="text">
</div>
</div>
<form method="GET" action="shop" class="flex items-center gap-2.5 flex-wrap">
<div class="relative inline-flex items-center">
<select name="kategori" onchange="this.form.submit()" class="appearance-none h-11 pl-4 pr-9 bg-surface-container-low rounded-full font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer hover:bg-surface-container transition-colors">
<option value="">All Categories</option>
<?php foreach ($cat_list as $c): ?>
<option value="<?= htmlspecialchars($c) ?>" <?= $f_kategori === $c ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
<?php endforeach; ?>
</select>
<span class="material-symbols-outlined absolute right-2.5 pointer-events-none text-outline text-[18px]">category</span>
</div>
<div class="relative inline-flex items-center">
<select name="usia" onchange="this.form.submit()" class="appearance-none h-11 pl-4 pr-9 bg-surface-container-low rounded-full font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer hover:bg-surface-container transition-colors">
<option value="">All Ages</option>
<?php foreach ($usia_list as $u): ?>
<option value="<?= htmlspecialchars($u) ?>" <?= $f_usia === $u ? 'selected' : '' ?>><?= htmlspecialchars($u) ?></option>
<?php endforeach; ?>
</select>
<span class="material-symbols-outlined absolute right-2.5 pointer-events-none text-outline text-[18px]">expand_more</span>
</div>
<?php if ($f_kategori !== '' || $f_usia !== ''): ?>
<a href="shop" class="h-11 px-4 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high flex items-center gap-1.5 font-label-md transition-colors"><span class="material-symbols-outlined text-[18px]">close</span>Reset</a>
<?php endif; ?>
</form>
</section>

<div class="flex items-center justify-between gap-3">
<span class="hidden md:inline font-label-sm text-label-sm text-on-surface-variant">Showing <strong class="text-on-surface font-semibold"><?= $total_produk ?></strong> products</span>
<a class="text-primary font-label-lg font-semibold underline" href="#toy-demos">Watch toy demos</a>
</div>

<!-- =========================================================
     RESPONSIVE PRODUCT CATALOG GRID
     - Mobile (< md): 2-column compact ergonomic cards (toggleable to 1-col)
     - Desktop (>= md): 2/3/4-column desktop cards
     ========================================================= -->
<section class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3.5 md:gap-space-md w-full" id="productCatalogContainer">
<?php if ($total_produk > 0): ?>
<?php foreach ($products_data as $idx => $row):
    include 'partials/product_card.php';
?>
<?php endforeach; ?>
<?php else: ?>
<div class="col-span-full py-16 flex flex-col items-center justify-center text-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[48px] text-outline">inventory_2</span>
<p class="font-body-md">No products match your filters.</p>
</div>
<?php endif; ?>
</section>

<section id="toy-demos" class="store-video-section" aria-labelledby="toy-demos-heading">
    <h2 id="toy-demos-heading" class="store-video-heading">Watch the Toys in Action</h2>
    <div class="store-video-grid">
        <?php render_store_video_card('building-blocks', 'product/2-balok-susun-edukatif', 'View building blocks'); ?>
        <?php render_store_video_card('screen-free-play', 'product/1-diecast-mobil-balap', 'See a toy race car'); ?>
    </div>
</section>

<!-- Mobile Educational Trust & Brand Heritage Card (< md) -->
<section class="md:hidden my-2">
    <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-[0_8px_24px_rgba(79,97,111,0.06)] relative overflow-hidden">
        <div class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-primary-fixed/20 pointer-events-none"></div>
        <div class="flex items-center gap-2 mb-2">
            <div class="w-6 h-6 rounded-full bg-primary-fixed-dim/40 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[15px]">child_care</span>
            </div>
            <span class="font-label-md text-label-md font-semibold uppercase tracking-wider text-primary">Garuda Child Safety Standards</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm font-semibold text-on-surface mb-2">
            Safe Toys for Learning Through Play
        </h3>
        <div class="grid grid-cols-3 gap-2 pt-1 text-center">
            <div class="bg-surface-container-low/70 rounded-xl p-2 flex flex-col items-center">
                <span class="material-symbols-outlined text-primary text-[20px] mb-1">forest</span>
                <span class="font-label-sm text-[10px] font-bold text-on-surface">100% Solid Wood</span>
                <span class="font-label-sm text-[9px] text-secondary">Perhutani wood</span>
            </div>
            <div class="bg-surface-container-low/70 rounded-xl p-2 flex flex-col items-center">
                <span class="material-symbols-outlined text-primary text-[20px] mb-1">sanitizer</span>
                <span class="font-label-sm text-[10px] font-bold text-on-surface">Non-Toxic</span>
                <span class="font-label-sm text-[9px] text-secondary">Food-grade paint</span>
            </div>
            <div class="bg-surface-container-low/70 rounded-xl p-2 flex flex-col items-center">
                <span class="material-symbols-outlined text-primary text-[20px] mb-1">workspace_premium</span>
                <span class="font-label-sm text-[10px] font-bold text-on-surface">SNI ISO 8124</span>
                <span class="font-label-sm text-[9px] text-secondary">Edge safety tested</span>
            </div>
        </div>
    </div>
</section>

<!-- DESKTOP Trust Badges (hidden on mobile) -->
<section class="hidden md:block bg-surface-container-lowest rounded-2xl p-space-md lg:p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.04)] mb-space-md mt-space-md">
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg items-center">
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-2xl bg-secondary-container/40 text-secondary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[26px]">eco</span></div>
<div class="flex flex-col">
<span class="font-headline-sm text-[16px] text-on-surface font-semibold">100% Natural Non-Toxic Wood</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">SNI &amp; EN-71 certified paint, safe even if swallowed or chewed by children.</p>
</div>
</div>
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-2xl bg-primary-container/30 text-primary flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[26px]">published_with_changes</span></div>
<div class="flex flex-col">
<span class="font-headline-sm text-[16px] text-on-surface font-semibold">14-Day Replacement Warranty</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Manufacturing defects or cracks in the wood are replaced at no extra cost.</p>
</div>
</div>
<div class="flex items-center gap-4">
<div class="w-12 h-12 rounded-2xl bg-tertiary-fixed text-on-tertiary-container flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-[26px]">handshake</span></div>
<div class="flex flex-col">
<span class="font-headline-sm text-[16px] text-on-surface font-semibold">Support Local Artisans</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">Hand-carved by woodcraft communities in Jepara, Bantul, and Blitar.</p>
</div>
</div>
</div>
</section>

</div>
</div>
</div>
</main>

<?php include 'partials/customer_footer.php'; ?>

<script src="assets/cart.js?v=3"></script>
<script src="assets/toy-finder.js?v=<?= filemtime(__DIR__ . '/assets/toy-finder.js') ?>" defer></script>
<script>
// Toggle mobile age filter drawer
function toggleMobileAgeDrawer() {
  const drawer = document.getElementById('mobileAgeDrawer');
  if (drawer) drawer.classList.toggle('hidden');
}

// Toggle 2-column vs 1-column grid on mobile
function setMobileGrid(cols) {
  const grid = document.getElementById('productCatalogContainer');
  const btn2 = document.getElementById('btnGrid2');
  const btn1 = document.getElementById('btnGrid1');
  if (!grid) return;

  if (cols === 1) {
    grid.classList.remove('grid-cols-2');
    grid.classList.add('grid-cols-1');
    btn1?.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
    btn1?.classList.remove('text-outline', 'opacity-70');
    btn2?.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
    btn2?.classList.add('text-outline', 'opacity-70');
  } else {
    grid.classList.remove('grid-cols-1');
    grid.classList.add('grid-cols-2');
    btn2?.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
    btn2?.classList.remove('text-outline', 'opacity-70');
    btn1?.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
    btn1?.classList.add('text-outline', 'opacity-70');
  }
}

// Mobile quick sort rotation (Newest -> Harga Terendah -> Harga Tertinggi)
const mobileSortStates = [
  { key: 'default', label: 'Newest' },
  { key: 'price-asc', label: 'Lowest price' },
  { key: 'price-desc', label: 'Highest price' }
];
let mobileSortIdx = 0;
function cycleMobileSort() {
  mobileSortIdx = (mobileSortIdx + 1) % mobileSortStates.length;
  const state = mobileSortStates[mobileSortIdx];
  const labelEl = document.getElementById('mobileSortLabel');
  if (labelEl) labelEl.textContent = state.label;

  const container = document.getElementById('productCatalogContainer');
  if (!container) return;
  const items = Array.from(container.querySelectorAll('.product-item'));
  items.sort((a, b) => {
    if (state.key === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
    if (state.key === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
    return Number(a.dataset.order) - Number(b.dataset.order);
  });
  items.forEach(item => container.appendChild(item));
}

// Live search synced across both desktop and mobile inputs
function filterProductsByName(query) {
  const q = query.toLowerCase();
  let visibleCount = 0;
  document.querySelectorAll('.product-item').forEach(card => {
    const name = card.querySelector('.product-name')?.textContent.toLowerCase() || '';
    const match = name.includes(q);
    card.style.display = match ? 'flex' : 'none';
    if (match) visibleCount++;
  });
  const mCount = document.getElementById('mobileCountLabel');
  if (mCount) mCount.textContent = visibleCount;
}

document.getElementById('searchInput')?.addEventListener('input', function (e) {
  const mInput = document.getElementById('searchInputMobile');
  if (mInput) mInput.value = e.target.value;
  filterProductsByName(e.target.value);
});

document.getElementById('searchInputMobile')?.addEventListener('input', function (e) {
  const dInput = document.getElementById('searchInput');
  if (dInput) dInput.value = e.target.value;
  filterProductsByName(e.target.value);
});
</script>
</body>
</html>
