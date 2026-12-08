<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $requested = json_decode(file_get_contents('php://input'), true);
    $ids = is_array($requested) ? array_unique(array_filter(array_map('intval', $requested), static function ($id) { return $id > 0; })) : [];
    if ($ids) {
        $products = mysqli_query($conn, 'SELECT * FROM products WHERE id IN (' . implode(',', $ids) . ')');
        $rows = [];
        while ($row = mysqli_fetch_assoc($products)) {
            $rows[$row['id']] = $row;
        }
        foreach ($ids as $idx => $id) {
            if (isset($rows[$id])) {
                $row = $rows[$id];
                include 'partials/product_card.php';
            }
        }
    }
    exit;
}

$ROBOTS = 'noindex, follow';
$PAGE_TITLE = 'Wishlist - Toko Mainan Garuda';
$BASE = '';
$ACTIVE = '';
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
<div class="max-w-7xl mx-auto px-gutter py-space-lg flex flex-col gap-space-lg">

<section class="flex flex-col gap-space-xs pt-2">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="home"><span class="material-symbols-outlined text-[16px]">home</span><span>Home</span></a>
<span class="text-outline/60 text-xs">/</span>
<span class="text-primary font-semibold">Wishlist</span>
</nav>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold mt-2">Your Wishlist</h1>
<p class="font-body-md text-on-surface-variant">Products you saved for later.</p>
</section>

<section id="favGrid" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-space-md w-full"></section>

<p id="favStatus" role="status"></p>
<div id="favEmpty" class="hidden py-20 flex-col items-center justify-center text-center gap-3 text-on-surface-variant bg-surface-container-lowest rounded-2xl shadow-sm">
    <span class="material-symbols-outlined text-[56px] text-outline">favorite</span>
    <h2 class="font-headline-md text-on-surface font-semibold">No favorites yet</h2>
    <p class="font-body-md">Tap the heart on a product to save it here.</p>
    <a href="shop" class="mt-2 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-lg font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors">
        <span class="material-symbols-outlined text-[18px]">storefront</span> Browse Products
    </a>
</div>

</div>
</main>

<?php include 'partials/customer_footer.php'; ?>

<script src="assets/cart.js?v=3"></script>
<script>
const grid = document.getElementById('favGrid');
const empty = document.getElementById('favEmpty');
const wishlistStatus = document.getElementById('favStatus');
let requestNumber = 0;

async function renderFav() {
  const request = ++requestNumber;
  const ids = Fav.getAll().map(item => item.id);
  try {
    wishlistStatus.textContent = ids.length ? 'Loading wishlist…' : '';
    let html = '';
    if (ids.length) {
      const response = await fetch('wishlist', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(ids)
      });
      if (!response.ok) throw new Error('Wishlist request failed');
      html = await response.text();
    }
    if (request !== requestNumber) return;
    grid.innerHTML = html;
    empty.classList.toggle('hidden', !!html);
    empty.classList.toggle('flex', !html);
    wishlistStatus.textContent = '';
    Cart.refresh();
  } catch {
    if (request === requestNumber) wishlistStatus.textContent = 'Could not load your wishlist. Please refresh to try again.';
  }
}

window.addEventListener('pageshow', renderFav);
window.addEventListener('favoriteschange', renderFav);
window.addEventListener('storage', e => { if (e.key === 'garuda_favorites') renderFav(); });
</script>
</body>
</html>
