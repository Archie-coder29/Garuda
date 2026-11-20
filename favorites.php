<?php
session_start();
require 'koneksi.php';

$PAGE_TITLE = 'Favorites - Toko Mainan Garuda';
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

<main class="w-full bg-background min-h-screen pt-20">
<div class="max-w-7xl mx-auto px-gutter py-space-lg flex flex-col gap-space-lg">

<section class="flex flex-col gap-space-xs pt-2">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="home.php"><span class="material-symbols-outlined text-[16px]">home</span><span>Home</span></a>
<span class="text-outline/60 text-xs">/</span>
<span class="text-primary font-semibold">Favorites</span>
</nav>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold mt-2">Your Favorites</h1>
<p class="font-body-md text-on-surface-variant">Products you saved for later.</p>
</section>

<section id="favGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-space-md w-full"></section>

<div id="favEmpty" class="hidden py-20 flex-col items-center justify-center text-center gap-3 text-on-surface-variant bg-surface-container-lowest rounded-2xl shadow-sm">
    <span class="material-symbols-outlined text-[56px] text-outline">favorite</span>
    <h2 class="font-headline-md text-on-surface font-semibold">No favorites yet</h2>
    <p class="font-body-md">Tap the heart on a product to save it here.</p>
    <a href="shop.php" class="mt-2 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-lg font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors">
        <span class="material-symbols-outlined text-[18px]">storefront</span> Browse Products
    </a>
</div>

</div>
</main>

<?php include 'partials/customer_footer.php'; ?>

<script src="assets/cart.js"></script>
<script>
const FAV_KEY = 'garuda_favorites';
function getFav() { try { return JSON.parse(localStorage.getItem(FAV_KEY)) || []; } catch(e){ return []; } }
function saveFav(f) { localStorage.setItem(FAV_KEY, JSON.stringify(f)); }
function rupiah(n){ return 'Rp ' + Number(n).toLocaleString('id-ID'); }

function removeFav(id) {
  saveFav(getFav().filter(it => String(it.id) !== String(id)));
  renderFav();
}

function renderFav() {
  const fav = getFav();
  const grid = document.getElementById('favGrid');
  const empty = document.getElementById('favEmpty');
  if (fav.length === 0) {
    grid.innerHTML = '';
    grid.classList.add('hidden');
    empty.classList.remove('hidden');
    empty.classList.add('flex');
    return;
  }
  grid.classList.remove('hidden');
  empty.classList.add('hidden');
  empty.classList.remove('flex');
  grid.innerHTML = fav.map(it => `
    <article class="group relative flex flex-col bg-surface-container-lowest rounded-2xl p-3 shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.08)] transition-all">
      <a href="product/detail.php?id=${it.id}" class="block w-full aspect-square rounded-xl overflow-hidden bg-surface-container-low mb-2">
        <img src="${it.img}" alt="${it.name}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='Images/logo.jpg'">
      </a>
      <div class="flex items-start justify-between gap-2">
        <div class="flex flex-col min-w-0">
          <a href="product/detail.php?id=${it.id}" class="font-body-md font-semibold text-on-surface hover:text-primary line-clamp-1">${it.name}</a>
          <span class="font-headline-sm text-[15px] font-bold text-on-surface">${rupiah(it.price)}</span>
        </div>
        <button type="button" onclick="removeFav('${it.id}')" class="w-9 h-9 rounded-full hover:bg-error-container text-error flex items-center justify-center transition-colors shrink-0" title="Remove">
          <span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1;">favorite</span>
        </button>
      </div>
      <button type="button" onclick="Cart.add({id:'${it.id}',name:'${it.name.replace(/'/g, "\\'")}',price:${it.price},img:'${it.img}'})" class="mt-2 h-10 rounded-full bg-surface-container hover:bg-primary hover:text-on-primary font-label-sm font-semibold flex items-center justify-center gap-1.5 transition-colors">
        <span class="material-symbols-outlined text-[16px]">add_shopping_cart</span> Add to Cart
      </button>
    </article>`).join('');
}
document.addEventListener('DOMContentLoaded', renderFav);
window.addEventListener('storage', function(e){ if (e.key === FAV_KEY) renderFav(); });
</script>
</body>
</html>
