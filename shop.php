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

// Distinct categories for filter dropdown
$cat_list = [];
$cq = mysqli_query($conn, "SELECT DISTINCT kategori FROM products WHERE kategori <> '' ORDER BY kategori ASC");
if ($cq) { while ($c = mysqli_fetch_assoc($cq)) { $cat_list[] = $c['kategori']; } }

// Fixed age ranges for the age filter
$usia_list = ['0-12 Months', '1-3 Years', '3-5 Years', '5+ Years'];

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
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen pt-20">
<div class="flex flex-col w-full">
<div class="relative w-full overflow-hidden">
<div class="absolute -top-24 right-1/4 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute top-48 -left-20 w-80 h-80 bg-secondary-container/20 rounded-full blur-3xl pointer-events-none"></div>

<div class="max-w-7xl mx-auto px-gutter py-space-md w-full relative z-10 flex flex-col gap-space-lg">

<!-- Breadcrumbs & Headline -->
<section class="flex flex-col gap-space-xs pt-2">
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

<!-- Control Bar: Search + Filters -->
<section class="bg-surface-container-lowest p-3.5 rounded-2xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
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

<div class="flex items-center justify-between">
<span class="font-label-sm text-label-sm text-on-surface-variant">Showing <strong class="text-on-surface font-semibold"><?= $total_produk ?></strong> products</span>
</div>

<!-- Product Catalog Grid -->
<section class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-space-md w-full" id="productCatalogContainer">
<?php if ($total_produk > 0): ?>
<?php while ($row = mysqli_fetch_assoc($produk)):
    $img = !empty($row['gambar']) ? 'Images/' . $row['gambar'] : 'Images/logo.jpg';
    $stok = (int) $row['stok'];
?>
<article class="product-item group relative flex flex-col bg-surface-container-lowest rounded-2xl p-3 shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.08)] transition-all duration-300"
    data-id="<?= $row['id'] ?>"
    data-name="<?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?>"
    data-price="<?= (int) $row['harga'] ?>"
    data-img="<?= htmlspecialchars($img, ENT_QUOTES) ?>">
<div class="relative w-full aspect-square rounded-xl bg-surface-container-low overflow-hidden flex items-center justify-center">
<a href="product/detail.php?id=<?= $row['id'] ?>" class="block w-full h-full" aria-label="View details <?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?>">
<img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?> - <?= htmlspecialchars($row['kategori']) ?> wooden educational toy<?= !empty($row['usia']) ? ' for ages ' . htmlspecialchars($row['usia']) : '' ?>" loading="lazy" onerror="this.src='Images/logo.jpg'">
</a>
<div class="absolute top-2.5 left-2.5 flex flex-col gap-1 items-start">
<?php if ($stok > 0): ?>
<span class="bg-[#4E9F3D] text-white px-2.5 py-0.5 rounded-full font-label-sm text-[10px] tracking-wide font-bold shadow-sm">In Stock</span>
<?php else: ?>
<span class="bg-error-container text-on-error-container px-2.5 py-0.5 rounded-full font-label-sm text-[10px] font-bold shadow-sm">Out of Stock</span>
<?php endif; ?>
</div>
<button type="button" aria-label="Save to Favorites" class="fav-btn absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-surface-container-lowest/80 backdrop-blur-md text-on-surface-variant hover:text-error hover:bg-surface-container-lowest transition-all flex items-center justify-center shadow-sm" onclick="Fav.toggle(this.closest('.product-item').dataset)">
<span class="material-symbols-outlined text-[18px]">favorite</span>
</button>
</div>
<div class="flex flex-col flex-1 pt-3 pb-1 justify-between gap-2.5">
<div class="flex flex-col gap-1">
<div class="flex items-center justify-between text-on-surface-variant font-label-sm text-[11px]">
<span class="uppercase font-medium tracking-wider text-outline"><?= htmlspecialchars($row['kategori']) ?></span>
<?php if (!empty($row['usia'])): ?><span class="px-2 py-0.5 rounded-full bg-secondary-container/50 text-on-secondary-container font-semibold"><?= htmlspecialchars($row['usia']) ?></span><?php endif; ?>
</div>
<a href="product/detail.php?id=<?= $row['id'] ?>" class="block"><h2 class="product-name font-body-md text-body-md font-semibold text-on-surface group-hover:text-primary transition-colors line-clamp-1"><?= htmlspecialchars($row['nama_produk']) ?></h2></a>
</div>
<div class="flex items-center justify-between pt-1">
<div class="flex flex-col">
<span class="font-headline-sm text-[17px] font-bold text-on-surface">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
</div>
<button class="add-cart-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container hover:bg-primary hover:text-on-primary text-on-surface font-label-sm text-label-sm font-semibold transition-all" onclick="Cart.add(this.closest('.product-item').dataset)" type="button" <?= $stok <= 0 ? 'disabled' : '' ?>>
<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span>
<span>Add</span>
</button>
</div>
</div>
</article>
<?php endwhile; ?>
<?php else: ?>
<div class="col-span-full py-16 flex flex-col items-center justify-center text-center gap-2 text-on-surface-variant">
<span class="material-symbols-outlined text-[48px] text-outline">inventory_2</span>
<p class="font-body-md">No products match your filters.</p>
</div>
<?php endif; ?>
</section>

<!-- Trust Badges -->
<section class="bg-surface-container-lowest rounded-2xl p-space-md lg:p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.04)] mb-space-md mt-space-md">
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

<script src="assets/cart.js"></script>
<script>
// Keep product "Add" buttons in sync with the cart
window.syncProductButtons = function () {
  document.querySelectorAll('.product-item').forEach(card => {
    const btn = card.querySelector('.add-cart-btn');
    if (!btn) return;
    if (Cart.inCart(card.dataset.id)) {
      btn.classList.add('bg-primary', 'text-on-primary');
      btn.classList.remove('bg-surface-container', 'text-on-surface');
      btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">check</span><span>In Cart</span>';
    } else {
      btn.classList.remove('bg-primary', 'text-on-primary');
      btn.classList.add('bg-surface-container', 'text-on-surface');
      btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">add_shopping_cart</span><span>Add</span>';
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
      btn.classList.add('text-error'); btn.classList.remove('text-on-surface-variant');
      icon.style.fontVariationSettings = "'FILL' 1";
    } else {
      btn.classList.remove('text-error'); btn.classList.add('text-on-surface-variant');
      icon.style.fontVariationSettings = "'FILL' 0";
    }
  });
};
document.addEventListener('DOMContentLoaded', window.syncFavButtons);

// Live search by product name
document.getElementById('searchInput')?.addEventListener('input', function (e) {
  const q = e.target.value.toLowerCase();
  document.querySelectorAll('.product-item').forEach(card => {
    const name = card.querySelector('.product-name')?.textContent.toLowerCase() || '';
    card.style.display = name.includes(q) ? 'flex' : 'none';
  });
});
</script>
</body>
</html>
