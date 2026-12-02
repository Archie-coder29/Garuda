<?php
session_start();
require '../koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$res = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
$p = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : null;

$related = [];
if ($p) {
    $kat = mysqli_real_escape_string($conn, $p['kategori']);
    $rel = mysqli_query($conn, "SELECT * FROM products WHERE kategori = '$kat' AND id <> '$id' ORDER BY id DESC LIMIT 4");
    if ($rel) { while ($r = mysqli_fetch_assoc($rel)) { $related[] = $r; } }
}

$img = ($p && !empty($p['gambar'])) ? '../Images/' . $p['gambar'] : '../Images/logo.jpg';
$stok = $p ? (int) $p['stok'] : 0;

$PAGE_TITLE = ($p ? $p['nama_produk'] . ' - Wooden Educational Toy' : 'Product not found') . ' - Toko Mainan Garuda';
if ($p) {
    $desc_src = !empty($p['deskripsi']) ? $p['deskripsi'] : ($p['nama_produk'] . ', a ' . $p['kategori'] . ' wooden educational toy');
    $META_DESC = mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($desc_src))), 0, 155);
    $META_KEYWORDS = strtolower($p['nama_produk']) . ', ' . strtolower($p['kategori']) . ' toys, wooden educational toys, Montessori wooden toys, non-toxic wooden toys for kids, Indonesian handcrafted toys';
}
$BASE = '../';
$ACTIVE = 'shop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include '../partials/head.php'; ?>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = '../'; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include '../partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen pt-20">
<div class="max-w-7xl mx-auto px-gutter py-space-lg flex flex-col gap-space-lg">

<?php if (!$p): ?>
<div class="py-24 flex flex-col items-center justify-center text-center gap-3 text-on-surface-variant">
    <span class="material-symbols-outlined text-[56px] text-outline">search_off</span>
    <h1 class="font-headline-md text-headline-md text-on-surface font-semibold">Product not found</h1>
    <p class="font-body-md">The product you are looking for is unavailable or has been removed.</p>
    <a href="../shop.php" class="mt-2 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-lg font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors">
        <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to Catalog
    </a>
</div>
<?php else: ?>

<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
    <a class="hover:text-primary transition-colors flex items-center gap-1" href="../home.php"><span class="material-symbols-outlined text-[16px]">home</span><span>Home</span></a>
    <span class="text-outline/60 text-xs">/</span>
    <a class="hover:text-primary transition-colors" href="../shop.php">Shop</a>
    <span class="text-outline/60 text-xs">/</span>
    <span class="text-primary font-semibold line-clamp-1"><?= htmlspecialchars($p['nama_produk']) ?></span>
</nav>

<section class="grid grid-cols-1 lg:grid-cols-2 gap-space-xl items-start">
    <div class="relative w-full aspect-square rounded-2xl overflow-hidden bg-surface-container-low shadow-[0_10px_30px_rgba(0,0,0,0.05)]">
        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?> - <?= htmlspecialchars($p['kategori']) ?> non-toxic wooden educational toy<?= !empty($p['usia']) ? ' for ages ' . htmlspecialchars($p['usia']) : '' ?>" class="w-full h-full object-cover" onerror="this.src='../Images/logo.jpg'">
        <div class="absolute top-4 left-4 flex flex-col gap-1.5 items-start">
            <?php if ($stok > 0): ?>
            <span class="bg-[#4E9F3D] text-white px-3 py-1 rounded-full font-label-sm text-[11px] font-bold shadow-sm">In Stock</span>
            <?php else: ?>
            <span class="bg-error-container text-on-error-container px-3 py-1 rounded-full font-label-sm text-[11px] font-bold shadow-sm">Out of Stock</span>
            <?php endif; ?>
            <span class="bg-surface/90 backdrop-blur-sm text-primary px-3 py-1 rounded-full font-label-sm text-[11px] font-semibold shadow-sm">SNI ISO 8124</span>
        </div>
    </div>

    <div class="flex flex-col gap-space-md"
         data-id="<?= $p['id'] ?>"
         data-name="<?= htmlspecialchars($p['nama_produk'], ENT_QUOTES) ?>"
         data-price="<?= (int) $p['harga'] ?>"
         data-img="<?= htmlspecialchars($img, ENT_QUOTES) ?>"
         id="productInfo">
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm uppercase tracking-wider"><?= htmlspecialchars($p['kategori']) ?></span>
            <span class="font-label-sm text-label-sm text-outline">Code: #PRD-<?= sprintf('%04d', $p['id']) ?></span>
        </div>

        <h1 class="font-headline-lg text-headline-lg text-on-surface font-semibold tracking-tight"><?= htmlspecialchars($p['nama_produk']) ?></h1>

        <div class="flex items-center gap-3 flex-wrap">
            <div class="flex items-center gap-1 text-primary-container">
                <?php for ($i = 0; $i < 5; $i++): ?><span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL' 1;">star</span><?php endfor; ?>
            </div>
            <span class="font-label-md text-on-surface font-semibold">4.9</span>
            <span class="font-body-sm text-outline">(Customer reviews)</span>
            <span class="w-1 h-1 rounded-full bg-outline/40"></span>
            <span class="font-label-md <?= $stok > 0 ? 'text-[#4E9F3D]' : 'text-error' ?> font-semibold"><?= $stok > 0 ? $stok . ' units available' : 'Out of stock' ?></span>
        </div>

        <div class="flex items-end gap-2 py-space-xs">
            <span class="font-headline-xl text-[32px] font-bold text-on-surface">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
            <span class="font-body-sm text-outline mb-1.5">/ unit</span>
        </div>

        <div class="flex flex-col gap-1.5">
            <h2 class="font-headline-sm text-on-surface font-semibold">Product Description</h2>
            <p class="font-body-md text-on-surface-variant leading-relaxed whitespace-pre-line"><?= !empty($p['deskripsi']) ? htmlspecialchars($p['deskripsi']) : 'No description available for this product yet.' ?></p>
        </div>

        <div class="grid grid-cols-2 gap-space-sm py-space-xs">
            <div class="flex items-center gap-2 bg-surface-container-low rounded-xl px-3 py-2.5">
                <span class="material-symbols-outlined text-primary text-[20px]">category</span>
                <div class="flex flex-col"><span class="font-label-sm text-outline">Category</span><span class="font-label-md text-on-surface font-semibold line-clamp-1"><?= htmlspecialchars($p['kategori']) ?></span></div>
            </div>
            <div class="flex items-center gap-2 bg-surface-container-low rounded-xl px-3 py-2.5">
                <span class="material-symbols-outlined text-primary text-[20px]">inventory_2</span>
                <div class="flex flex-col"><span class="font-label-sm text-outline">Stock</span><span class="font-label-md text-on-surface font-semibold"><?= $stok ?> units</span></div>
            </div>
            <div class="flex items-center gap-2 bg-surface-container-low rounded-xl px-3 py-2.5">
                <span class="material-symbols-outlined text-primary text-[20px]">child_care</span>
                <div class="flex flex-col"><span class="font-label-sm text-outline">Age Range</span><span class="font-label-md text-on-surface font-semibold"><?= !empty($p['usia']) ? htmlspecialchars($p['usia']) : 'All ages' ?></span></div>
            </div>
            <div class="flex items-center gap-2 bg-surface-container-low rounded-xl px-3 py-2.5">
                <span class="material-symbols-outlined text-primary text-[20px]">verified_user</span>
                <div class="flex flex-col"><span class="font-label-sm text-outline">Certification</span><span class="font-label-md text-on-surface font-semibold">Official SNI</span></div>
            </div>
        </div>

        <!-- Quantity selector -->
        <?php if ($stok > 0): ?>
        <div class="flex items-center gap-3">
            <span class="font-label-md text-on-surface-variant">Quantity</span>
            <div class="flex items-center gap-2 bg-surface-container-low rounded-full p-1">
                <button type="button" onclick="changeQty(-1)" class="w-9 h-9 rounded-full bg-surface-container-lowest hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-[18px]">remove</span></button>
                <input id="qtyInput" type="text" inputmode="numeric" value="1" class="w-10 text-center bg-transparent font-label-lg font-bold text-on-surface focus:outline-none" readonly>
                <button type="button" onclick="changeQty(1)" class="w-9 h-9 rounded-full bg-surface-container-lowest hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-[18px]">add</span></button>
            </div>
            <span class="font-label-sm text-outline">Max <?= $stok ?></span>
        </div>
        <?php endif; ?>

        <div class="flex items-center gap-space-sm pt-space-xs">
            <button type="button" id="detailAddBtn" onclick="addWithQty()" class="flex-1 h-12 rounded-full bg-surface-container text-on-surface font-label-lg font-semibold flex items-center justify-center gap-2 hover:bg-primary hover:text-on-primary transition-all" <?= $stok <= 0 ? 'disabled' : '' ?>>
                <span class="material-symbols-outlined text-[20px]">add_shopping_cart</span>
                <span>Add to Cart</span>
            </button>
            <button type="button" onclick="buyNow()" class="flex-1 h-12 rounded-full bg-primary text-on-primary font-label-lg font-semibold flex items-center justify-center gap-2 hover:bg-primary-container hover:text-on-primary-container transition-all shadow-[0_4px_16px_rgba(122,88,47,0.25)]" <?= $stok <= 0 ? 'disabled' : '' ?>>
                <span class="material-symbols-outlined text-[20px]">bolt</span>
                <span>Buy Now</span>
            </button>
        </div>

        <div class="flex items-center gap-4 flex-wrap pt-space-xs text-on-surface-variant">
            <span class="flex items-center gap-1.5 font-body-sm"><span class="material-symbols-outlined text-primary text-[18px]">local_shipping</span> Shipping across Indonesia</span>
            <span class="flex items-center gap-1.5 font-body-sm"><span class="material-symbols-outlined text-primary text-[18px]">published_with_changes</span> 14-day warranty</span>
        </div>
    </div>
</section>

<?php if (count($related) > 0): ?>
<section class="flex flex-col gap-space-md pt-space-md">
    <h2 class="font-headline-md text-headline-md text-on-surface font-semibold">Related Products</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
        <?php foreach ($related as $r):
            $rimg = !empty($r['gambar']) ? '../Images/' . $r['gambar'] : '../Images/logo.jpg';
        ?>
        <a href="detail.php?id=<?= $r['id'] ?>" class="group flex flex-col bg-surface-container-lowest rounded-2xl p-3 shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.08)] transition-all">
            <div class="w-full aspect-square rounded-xl overflow-hidden bg-surface-container-low mb-2">
                <img src="<?= htmlspecialchars($rimg) ?>" alt="<?= htmlspecialchars($r['nama_produk']) ?> - <?= htmlspecialchars($r['kategori']) ?> wooden toy" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='../Images/logo.jpg'">
            </div>
            <span class="font-body-md font-semibold text-on-surface group-hover:text-primary transition-colors line-clamp-1"><?= htmlspecialchars($r['nama_produk']) ?></span>
            <span class="font-headline-sm text-[15px] font-bold text-on-surface">Rp <?= number_format($r['harga'], 0, ',', '.') ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php endif; ?>
</div>
</main>

<?php include '../partials/customer_footer.php'; ?>

<script src="../assets/cart.js?v=<?= filemtime('../assets/cart.js') ?>"></script>
<script>
const MAX_STOCK = <?= $stok ?>;
function changeQty(delta) {
  const input = document.getElementById('qtyInput');
  if (!input) return;
  let v = parseInt(input.value, 10) || 1;
  v += delta;
  if (v < 1) v = 1;
  if (v > MAX_STOCK) v = MAX_STOCK;
  input.value = v;
}
function addWithQty() {
  const info = document.getElementById('productInfo');
  const btn = document.getElementById('detailAddBtn');
  if (!info || btn.disabled) return;
  const qty = parseInt(document.getElementById('qtyInput')?.value, 10) || 1;
  Cart.add(info.dataset, qty);
}
function buyNow() {
  const info = document.getElementById('productInfo');
  if (!info) return;
  addWithQty();
  if (Cart.inCart(info.dataset.id)) Cart.open();
}

// Sync the detail Add button label with cart state
window.syncProductButtons = function () {
  const info = document.getElementById('productInfo');
  const btn = document.getElementById('detailAddBtn');
  if (!info || !btn) return;
  if (Cart.inCart(info.dataset.id)) {
    btn.classList.add('bg-primary', 'text-on-primary');
    btn.classList.remove('bg-surface-container', 'text-on-surface');
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">check</span><span>In Cart</span>';
  } else {
    btn.classList.remove('bg-primary', 'text-on-primary');
    btn.classList.add('bg-surface-container', 'text-on-surface');
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">add_shopping_cart</span><span>Add to Cart</span>';
  }
};
</script>
</body>
</html>