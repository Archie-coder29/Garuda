<?php
session_start();
require 'koneksi.php';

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

// Distinct categories for filter dropdown & mobile chips
$cat_list = [];
$cq = mysqli_query($conn, "SELECT DISTINCT kategori FROM products WHERE kategori <> '' ORDER BY kategori ASC");
if ($cq) { while ($c = mysqli_fetch_assoc($cq)) { $cat_list[] = $c['kategori']; } }

// Fixed age ranges for the age filter
$usia_list = ['0-12 Months', '1-3 Years', '3-5 Years', '5+ Years'];

$active_filters_count = ($f_kategori !== '' ? 1 : 0) + ($f_usia !== '' ? 1 : 0);

$PAGE_TITLE = 'Shop Wooden Educational Toys - Toko Mainan Garuda';
$META_DESC = 'Browse SNI-certified, non-toxic wooden educational and Montessori toys by age range. Handcrafted by Indonesian artisans with food-grade water-based paint.';
$META_KEYWORDS = 'wooden educational toys, Montessori wooden toys, non-toxic wooden toys for kids, age-appropriate toys for children, Indonesian handcrafted toys, SNI certified toys';
$BASE = '';
$ACTIVE = 'shop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen pt-16 md:pt-20 pb-24 md:pb-12">
<div class="flex flex-col w-full">
<div class="relative w-full overflow-hidden">
<div class="hidden md:block absolute -top-24 right-1/4 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="hidden md:block absolute top-48 -left-20 w-80 h-80 bg-secondary-container/20 rounded-full blur-3xl pointer-events-none"></div>

<!-- =========================================================
     MOBILE STICKY SEARCH, FILTER & CATEGORY CHIPS (< md)
     ========================================================= -->
<div class="md:hidden sticky top-16 z-30 bg-surface/95 backdrop-blur-md px-4 pt-2.5 pb-2 shadow-[0_4px_16px_rgba(79,97,111,0.04)]">
    <div class="flex items-center gap-2">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-[20px] text-outline">search</span>
            <input id="searchInputMobile" class="w-full h-11 pl-10 pr-4 bg-surface-container-lowest text-on-surface placeholder:text-outline/70 font-body-md text-body-md rounded-full outline-none focus:ring-2 focus:ring-primary-container/40 transition-all shadow-[0_2px_8px_rgba(0,0,0,0.03)]" placeholder="Cari mainan edukatif kayu..." type="text"/>
        </div>
        <button type="button" aria-label="Filter Usia" onclick="toggleMobileAgeDrawer()" class="relative h-11 w-11 shrink-0 rounded-full bg-surface-container-lowest flex items-center justify-center text-secondary shadow-[0_2px_8px_rgba(0,0,0,0.03)] active:scale-95 transition-transform">
            <span class="material-symbols-outlined text-[20px]">tune</span>
            <?php if ($active_filters_count > 0): ?>
            <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-primary text-on-primary font-label-sm text-[10px] flex items-center justify-center font-bold"><?= $active_filters_count ?></span>
            <?php endif; ?>
        </button>
    </div>

    <!-- Collapsible Age Filter Drawer on Mobile -->
    <div id="mobileAgeDrawer" class="<?= $f_usia !== '' ? 'flex' : 'hidden' ?> flex-wrap items-center gap-1.5 pt-2.5">
        <span class="font-label-sm text-[11px] text-outline mr-1">Usia:</span>
        <a href="shop.php<?= $f_kategori !== '' ? '?kategori=' . urlencode($f_kategori) : '' ?>" class="px-3 py-1 rounded-full font-label-sm text-[11px] <?= $f_usia === '' ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-low text-secondary' ?>">Semua Usia</a>
        <?php foreach ($usia_list as $u):
            $qs = [];
            if ($f_kategori !== '') $qs['kategori'] = $f_kategori;
            $qs['usia'] = $u;
        ?>
        <a href="shop.php?<?= http_build_query($qs) ?>" class="px-3 py-1 rounded-full font-label-sm text-[11px] <?= $f_usia === $u ? 'bg-primary text-on-primary font-semibold' : 'bg-surface-container-low text-secondary' ?>"><?= htmlspecialchars($u) ?></a>
        <?php endforeach; ?>
    </div>

    <!-- Category Chips Horizontal Carousel -->
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pt-2.5 pb-1 -mx-4 px-4">
        <a href="shop.php<?= $f_usia !== '' ? '?usia=' . urlencode($f_usia) : '' ?>" class="shrink-0 h-8 px-4 rounded-full <?= $f_kategori === '' ? 'bg-primary text-on-primary shadow-sm' : 'bg-surface-container-lowest text-secondary hover:text-primary' ?> font-label-md text-label-md flex items-center gap-1.5 active:scale-95 transition-all">
            <span class="material-symbols-outlined text-[16px]">widgets</span>
            <span>Semua</span>
        </a>
        <?php foreach ($cat_list as $c):
            $qs = ['kategori' => $c];
            if ($f_usia !== '') $qs['usia'] = $f_usia;
            $is_active_cat = ($f_kategori === $c);
        ?>
        <a href="shop.php?<?= http_build_query($qs) ?>" class="shrink-0 h-8 px-3.5 rounded-full <?= $is_active_cat ? 'bg-primary text-on-primary shadow-sm font-semibold' : 'bg-surface-container-lowest text-secondary hover:text-primary' ?> font-label-md text-label-md flex items-center gap-1 active:scale-95 transition-all">
            <span><?= htmlspecialchars($c) ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Mobile Sub-Header & Layout Switcher (< md) -->
<div class="md:hidden px-4 pt-3 pb-2 flex items-center justify-between">
    <div class="flex items-center gap-1.5">
        <span class="font-headline-sm text-body-lg font-semibold text-on-surface"><span id="mobileCountLabel"><?= $total_produk ?></span> Koleksi</span>
        <span class="font-label-sm text-label-sm text-outline font-medium tracking-normal">• Edukatif Kayu</span>
    </div>
    <div class="flex items-center gap-2">
        <button type="button" id="mobileSortBtn" onclick="cycleMobileSort()" class="h-8 px-2.5 rounded-full bg-surface-container-low text-secondary flex items-center gap-1 font-label-md text-label-md active:bg-surface-container-high transition-colors">
            <span class="material-symbols-outlined text-[16px] text-primary">swap_vert</span>
            <span id="mobileSortLabel">Terbaru</span>
            <span class="material-symbols-outlined text-[14px]">expand_more</span>
        </button>
        <div class="flex items-center bg-surface-container-low rounded-full p-0.5">
            <button type="button" id="btnGrid2" onclick="setMobileGrid(2)" class="w-7 h-7 rounded-full bg-surface-container-lowest text-primary flex items-center justify-center shadow-xs" title="2-Kolom">
                <span class="material-symbols-outlined text-[16px]">grid_view</span>
            </button>
            <button type="button" id="btnGrid1" onclick="setMobileGrid(1)" class="w-7 h-7 rounded-full text-outline flex items-center justify-center opacity-70" title="1-Kolom List">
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
            <p class="font-label-md text-label-md font-semibold text-on-surface leading-tight">Kayu Jati &amp; Mahoni Legal FSC®</p>
            <p class="font-label-sm text-[10px] text-secondary truncate">Water-based paint non-toxic, bebas timbal dan bau.</p>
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
<a class="hover:text-primary transition-colors flex items-center gap-1" href="home.php">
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

<!-- DESKTOP Control Bar: Search + Filters (hidden on mobile) -->
<section class="hidden md:flex bg-surface-container-lowest p-3.5 rounded-2xl shadow-sm flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
<div class="flex items-center gap-2.5 flex-1 max-w-xl">
<div class="relative flex-1">
<span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
<input id="searchInput" class="w-full h-11 pl-11 pr-4 bg-surface-container-low rounded-full font-body-sm text-body-sm text-on-surface placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:shadow-md transition-all" placeholder="Search toy name..." type="text">
</div>
</div>
<form method="GET" action="shop.php" class="flex items-center gap-2.5 flex-wrap">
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
<a href="shop.php" class="h-11 px-4 rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high flex items-center gap-1.5 font-label-md transition-colors"><span class="material-symbols-outlined text-[18px]">close</span>Reset</a>
<?php endif; ?>
</form>
</section>

<div class="hidden md:flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">Showing <strong class="text-on-surface font-semibold"><?= $total_produk ?></strong> products</span>
</div>

<!-- =========================================================
     RESPONSIVE PRODUCT CATALOG GRID
     - Mobile (< md): 2-column compact ergonomic cards (toggleable to 1-col)
     - Desktop (>= md): 2/3/4-column desktop cards
     ========================================================= -->
<section class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3.5 md:gap-space-md w-full" id="productCatalogContainer">
<?php if ($total_produk > 0): ?>
<?php foreach ($products_data as $idx => $row):
    $img = !empty($row['gambar']) ? 'Images/' . $row['gambar'] : 'Images/logo.jpg';
    $stok = (int) $row['stok'];
    $alt_txt = !empty($row['alt_gambar'])
        ? $row['alt_gambar']
        : $row['nama_produk'] . ' - ' . $row['kategori'] . ' wooden educational toy' . (!empty($row['usia']) ? ' for ages ' . $row['usia'] : '');
?>
<article class="product-item group relative flex flex-col justify-between bg-surface-container-lowest rounded-2xl p-2.5 md:p-3 shadow-[0_6px_20px_rgba(79,97,111,0.06)] md:shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.08)] transition-all duration-300"
    data-id="<?= $row['id'] ?>"
    data-order="<?= $idx ?>"
    data-name="<?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?>"
    data-price="<?= (int) $row['harga'] ?>"
    data-img="<?= htmlspecialchars($img, ENT_QUOTES) ?>">
    <div>
        <div class="relative w-full aspect-square rounded-xl bg-surface-container-low overflow-hidden flex items-center justify-center">
            <a href="product/detail.php?id=<?= $row['id'] ?>" class="block w-full h-full" aria-label="View details <?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?>">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($alt_txt) ?>" loading="lazy" onerror="this.src='Images/logo.jpg'">
            </a>
            <div class="absolute top-1.5 left-1.5 md:top-2.5 md:left-2.5 flex flex-col gap-1 items-start">
                <?php if ($stok > 0): ?>
                <span class="bg-[#4E9F3D] text-white px-2 md:px-2.5 py-0.5 rounded-full font-label-sm text-[9px] md:text-[10px] tracking-wide font-bold shadow-xs">In Stock</span>
                <?php else: ?>
                <span class="bg-error-container text-on-error-container px-2 md:px-2.5 py-0.5 rounded-full font-label-sm text-[9px] md:text-[10px] font-bold shadow-xs">Out of Stock</span>
                <?php endif; ?>
            </div>
            <button type="button" aria-label="Save to Favorites" class="fav-btn absolute top-1.5 right-1.5 md:top-2.5 md:right-2.5 w-7 h-7 md:w-8 md:h-8 rounded-full bg-surface-container-lowest/85 backdrop-blur-md text-secondary md:text-on-surface-variant hover:text-error hover:bg-surface-container-lowest transition-all active:scale-75 flex items-center justify-center shadow-xs" onclick="Fav.toggle(this.closest('.product-item').dataset)">
                <span class="material-symbols-outlined text-[16px] md:text-[18px]">favorite</span>
            </button>
        </div>

        <div class="pt-2 md:pt-3 flex flex-col gap-0.5 md:gap-1">
            <!-- Mobile compact category + age -->
            <div class="flex md:hidden items-center gap-1 font-label-sm text-[10px] text-secondary font-medium tracking-wide truncate">
                <span class="truncate"><?= htmlspecialchars($row['kategori']) ?></span>
                <?php if (!empty($row['usia'])): ?>
                <span>•</span>
                <span class="shrink-0"><?= htmlspecialchars($row['usia']) ?></span>
                <?php endif; ?>
            </div>
            <!-- Desktop category + age badge -->
            <div class="hidden md:flex items-center justify-between text-on-surface-variant font-label-sm text-[11px]">
                <span class="uppercase font-medium tracking-wider text-outline"><?= htmlspecialchars($row['kategori']) ?></span>
                <?php if (!empty($row['usia'])): ?><span class="px-2 py-0.5 rounded-full bg-secondary-container/50 text-on-secondary-container font-semibold"><?= htmlspecialchars($row['usia']) ?></span><?php endif; ?>
            </div>

            <a href="product/detail.php?id=<?= $row['id'] ?>" class="block">
                <h2 class="product-name font-headline-sm md:font-body-md text-body-md font-semibold text-on-surface group-hover:text-primary transition-colors line-clamp-2 md:line-clamp-1 leading-snug mt-0.5 md:mt-0">
                    <?= htmlspecialchars($row['nama_produk']) ?>
                </h2>
            </a>

            <!-- Mobile stock status line -->
            <div class="flex md:hidden items-center gap-1 mt-1">
                <span class="material-symbols-outlined text-[13px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
                <span class="font-label-sm text-[10px] text-outline"><?= $stok > 0 ? 'Sisa ' . $stok . ' unit' : 'Habis' ?></span>
            </div>
        </div>
    </div>

    <!-- Card Bottom Action Bar -->
    <div class="pt-2.5 mt-1 flex items-end md:items-center justify-between">
        <div class="flex flex-col min-w-0">
            <span class="font-headline-sm text-body-lg md:text-[17px] font-bold text-primary md:text-on-surface leading-tight">
                Rp <?= number_format($row['harga'], 0, ',', '.') ?>
            </span>
        </div>

        <!-- Mobile round quick-add button -->
        <button type="button" aria-label="Tambah <?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?> ke keranjang"
            class="add-cart-btn-mobile md:hidden w-8 h-8 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center active:scale-90 hover:bg-primary hover:text-on-primary transition-all shadow-xs shrink-0"
            onclick="Cart.add(this.closest('.product-item').dataset)" <?= $stok <= 0 ? 'disabled' : '' ?>>
            <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
        </button>

        <!-- Desktop pill add button -->
        <button class="add-cart-btn hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container hover:bg-primary hover:text-on-primary text-on-surface font-label-sm text-label-sm font-semibold transition-all"
            onclick="Cart.add(this.closest('.product-item').dataset)" type="button" <?= $stok <= 0 ? 'disabled' : '' ?>>
            <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
            <span>Add</span>
        </button>
    </div>
</article>
<?php endforeach; ?>
<?php else: ?>
<div class="col-span-full py-16 flex flex-col items-center justify-center text-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[48px] text-outline">inventory_2</span>
<p class="font-body-md">No products match your filters.</p>
</div>
<?php endif; ?>
</section>

<!-- Mobile Educational Trust & Brand Heritage Card (< md) -->
<section class="md:hidden my-2">
    <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-[0_8px_24px_rgba(79,97,111,0.06)] relative overflow-hidden">
        <div class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-primary-fixed/20 pointer-events-none"></div>
        <div class="flex items-center gap-2 mb-2">
            <div class="w-6 h-6 rounded-full bg-primary-fixed-dim/40 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[15px]">child_care</span>
            </div>
            <span class="font-label-md text-label-md font-semibold uppercase tracking-wider text-primary">Standar Keamanan Anak Garuda</span>
        </div>
        <h3 class="font-headline-sm text-headline-sm font-semibold text-on-surface mb-2">
            Tumbuh Kembang Alami, Aman Tanpa Rasa Khawatir
        </h3>
        <div class="grid grid-cols-3 gap-2 pt-1 text-center">
            <div class="bg-surface-container-low/70 rounded-xl p-2 flex flex-col items-center">
                <span class="material-symbols-outlined text-primary text-[20px] mb-1">forest</span>
                <span class="font-label-sm text-[10px] font-bold text-on-surface">100% Solid Wood</span>
                <span class="font-label-sm text-[9px] text-secondary">Kayu Perhutani</span>
            </div>
            <div class="bg-surface-container-low/70 rounded-xl p-2 flex flex-col items-center">
                <span class="material-symbols-outlined text-primary text-[20px] mb-1">sanitizer</span>
                <span class="font-label-sm text-[10px] font-bold text-on-surface">Non-Toxic</span>
                <span class="font-label-sm text-[9px] text-secondary">Food Grade Water</span>
            </div>
            <div class="bg-surface-container-low/70 rounded-xl p-2 flex flex-col items-center">
                <span class="material-symbols-outlined text-primary text-[20px] mb-1">workspace_premium</span>
                <span class="font-label-sm text-[10px] font-bold text-on-surface">SNI ISO 8124</span>
                <span class="font-label-sm text-[9px] text-secondary">Lolos Uji Edges</span>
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

<!-- =========================================================
     MOBILE BOTTOM NAVIGATION BAR (< md)
     ========================================================= -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-surface/90 backdrop-blur-xl shadow-[0_-2px_12px_rgba(0,0,0,0.04)] border-t border-surface-container">
    <div class="h-16 px-1 flex items-center justify-around">
        <a href="home.php" class="flex flex-col items-center justify-center min-w-[56px] h-12 text-secondary hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[22px]">cottage</span>
            <span class="font-label-sm text-[10px] mt-0.5">Home</span>
        </a>
        <a href="shop.php" aria-current="page" class="flex flex-col items-center justify-center min-w-[56px] h-12 text-primary font-semibold transition-colors">
            <span class="material-symbols-outlined text-[22px]" style="font-variation-settings: 'FILL' 1;">storefront</span>
            <span class="font-label-sm text-[10px] mt-0.5">Katalog</span>
        </a>
        <a href="news.php" class="flex flex-col items-center justify-center min-w-[56px] h-12 text-secondary hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[22px]">menu_book</span>
            <span class="font-label-sm text-[10px] mt-0.5">Edukasi</span>
        </a>
        <a href="favorites.php" class="flex flex-col items-center justify-center min-w-[56px] h-12 text-secondary hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[22px]">favorite</span>
            <span class="font-label-sm text-[10px] mt-0.5">Wishlist</span>
        </a>
        <a href="<?= isset($_SESSION['user_id']) ? 'profile.php' : 'login.php' ?>" class="flex flex-col items-center justify-center min-w-[56px] h-12 text-secondary hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-[22px]">person</span>
            <span class="font-label-sm text-[10px] mt-0.5">Akun</span>
        </a>
    </div>
</nav>

<div class="hidden md:block">
<?php include 'partials/customer_footer.php'; ?>
</div>

<script src="assets/cart.js"></script>
<script src="assets/cart-fly.js"></script>`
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

// Mobile quick sort rotation (Terbaru -> Harga Terendah -> Harga Tertinggi)
const mobileSortStates = [
  { key: 'default', label: 'Terbaru' },
  { key: 'price-asc', label: 'Termurah' },
  { key: 'price-desc', label: 'Termahal' }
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

// Keep product "Add" buttons (desktop & mobile) in sync with the cart
window.syncProductButtons = function () {
  document.querySelectorAll('.product-item').forEach(card => {
    const inCart = Cart.inCart(card.dataset.id);

    const btn = card.querySelector('.add-cart-btn');
    if (btn) {
      if (inCart) {
        btn.classList.add('bg-primary', 'text-on-primary');
        btn.classList.remove('bg-surface-container', 'text-on-surface');
        btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">check</span><span>In Cart</span>';
      } else {
        btn.classList.remove('bg-primary', 'text-on-primary');
        btn.classList.add('bg-surface-container', 'text-on-surface');
        btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span><span>Add</span>';
      }
    }

    const mBtn = card.querySelector('.add-cart-btn-mobile');
    if (mBtn) {
      if (inCart) {
        mBtn.classList.add('bg-primary', 'text-on-primary');
        mBtn.classList.remove('bg-primary-container', 'text-on-primary-container');
        mBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span>';
      } else {
        mBtn.classList.remove('bg-primary', 'text-on-primary');
        mBtn.classList.add('bg-primary-container', 'text-on-primary-container');
        mBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>';
      }
    }
  });
};

// Keep favorite heart buttons in sync
window.syncFavButtons = function () {
  document.querySelectorAll('.product-item').forEach(card => {
    const btn = card.querySelector('.fav-btn');
    if (!btn) return;
    const icon = btn.querySelector('.material-symbols-outlined');
    if (Fav.has(card.dataset.id)) {
      btn.classList.add('text-error'); btn.classList.remove('text-on-surface-variant', 'text-secondary');
      icon.style.fontVariationSettings = "'FILL' 1";
    } else {
      btn.classList.remove('text-error'); btn.classList.add('text-on-surface-variant');
      icon.style.fontVariationSettings = "'FILL' 0";
    }
  });
};
document.addEventListener('DOMContentLoaded', window.syncFavButtons);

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