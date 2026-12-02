<?php
session_start();
require_once 'koneksi.php';
require_once 'shipping_options.php';
require_once 'payment_options.php';

// Must be logged in to reach payment
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = (int) $_SESSION['user_id'];
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_lengkap, no_telepon, alamat FROM users WHERE id = $uid"));

$PAGE_TITLE = 'Payment - Toko Mainan Garuda';
$BASE = '';
$ACTIVE = 'shop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased pb-24 lg:pb-0">
<script>window.BASE = ''; window.IS_LOGGED_IN = true;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen pt-20">
<div class="max-w-6xl mx-auto px-gutter py-space-lg flex flex-col gap-space-lg">

  <!-- Header -->
  <section class="flex flex-col gap-space-xs pt-2">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
      <a class="hover:text-primary transition-colors flex items-center gap-1" href="shop.php">
        <span class="material-symbols-outlined text-[16px]">storefront</span><span>Shop</span>
      </a>
      <span class="text-outline/60 text-xs">/</span>
      <span class="text-primary font-semibold">Payment</span>
    </nav>
    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold mt-2">Checkout &amp; Payment</h1>
    <p class="font-body-md text-on-surface-variant">Review your order, choose shipping &amp; payment method, and place your order.</p>
  </section>

  <!-- Empty-cart state -->
  <div id="emptyState" class="hidden py-20 flex-col items-center justify-center text-center gap-3 text-on-surface-variant bg-surface-container-lowest rounded-2xl shadow-sm">
    <span class="material-symbols-outlined text-[56px] text-outline">remove_shopping_cart</span>
    <h2 class="font-headline-md text-on-surface font-semibold">Your cart is empty</h2>
    <p class="font-body-md">Add some products before checking out.</p>
    <a href="shop.php" class="mt-2 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-lg font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors">
      <span class="material-symbols-outlined text-[18px]">storefront</span> Go to Shop
    </a>
  </div>

  <!-- =========================================================
       MAIN GRID: KIRI (2 Kolom di Desktop) | KANAN (1 Kolom Sticky)
       Di Mobile otomatis jadi 1 Kolom (Order Summary di bawah)
       ========================================================= -->
  <div id="checkoutWrap" class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">

    <!-- KOLOM KIRI (7/12 bagian di Desktop): Alamat, Pengiriman, Metode Bayar -->
    <div class="lg:col-span-7 flex flex-col gap-space-lg">

      <!-- 1. Shipping Address -->
      <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.04)] flex flex-col gap-space-sm">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[22px]">location_on</span>
          <h2 class="font-headline-sm text-on-surface font-semibold">Shipping Address</h2>
        </div>
        <div class="flex flex-col gap-0.5 text-on-surface">
          <span class="font-label-lg font-semibold"><?= htmlspecialchars($u['nama_lengkap'] ?? '') ?></span>
          <span class="font-body-sm text-on-surface-variant"><?= htmlspecialchars($u['no_telepon'] ?? '-') ?></span>
          <span class="font-body-sm text-on-surface-variant"><?= htmlspecialchars($u['alamat'] ?? '-') ?></span>
        </div>
      </div>

      <!-- 2. Shipping Method -->
      <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.04)] flex flex-col gap-space-md">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[22px]">local_shipping</span>
          <h2 class="font-headline-sm text-on-surface font-semibold">Shipping Method</h2>
        </div>
        <div class="flex flex-col gap-space-sm">
          <?php $first = true; foreach ($SHIPPING_OPTIONS as $key => $opt): ?>
          <label class="ship-option flex items-center gap-space-md p-space-md rounded-xl border border-outline-variant/60 cursor-pointer hover:border-primary transition-all">
            <input type="radio" name="shipping" value="<?= htmlspecialchars($key) ?>" data-cost="<?= (int) $opt['cost'] ?>" class="accent-primary w-4 h-4 shrink-0" <?= $first ? 'checked' : '' ?> onchange="updateSummary()">
            <div class="flex-1 flex flex-col">
              <span class="font-label-lg font-semibold text-on-surface"><?= htmlspecialchars($opt['label']) ?></span>
              <span class="font-label-sm text-outline flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">schedule</span><?= htmlspecialchars($opt['eta']) ?>
              </span>
            </div>
            <span class="font-label-lg font-bold text-primary shrink-0"><?= $opt['cost'] > 0 ? 'Rp ' . number_format($opt['cost'], 0, ',', '.') : 'FREE' ?></span>
          </label>
          <?php $first = false; endforeach; ?>
        </div>
      </div>

      <!-- 3. Payment Method -->
      <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.04)] flex flex-col gap-space-md">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[22px]">payments</span>
          <h2 class="font-headline-sm text-on-surface font-semibold">Payment Method</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm">
          <?php $pf = true; foreach ($PAYMENT_OPTIONS as $pkey => $popt): ?>
          <label class="pay-option flex flex-col items-center justify-center gap-1.5 p-space-md rounded-xl border border-outline-variant/60 cursor-pointer hover:border-primary transition-all text-center">
            <input type="radio" name="payment" value="<?= htmlspecialchars($pkey) ?>" class="hidden peer" <?= $pf ? 'checked' : '' ?>>
            <span class="material-symbols-outlined text-[24px] text-on-surface-variant peer-checked:text-primary"><?= htmlspecialchars($popt['icon']) ?></span>
            <span class="font-label-sm font-semibold"><?= htmlspecialchars($popt['short']) ?></span>
          </label>
          <?php $pf = false; endforeach; ?>
        </div>
        <p class="font-body-sm text-outline">QRIS &amp; Virtual Account will display a payment code on the next screen.</p>
      </div>

    </div>
    <!-- AKHIR KOLOM KIRI -->

    <!-- KOLOM KANAN (5/12 bagian di Desktop, Sticky di Kanan | Di Mobile otomatis di Bawah) -->
    <div class="lg:col-span-5 bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.06)] flex flex-col gap-space-md lg:sticky lg:top-24">
      <div class="flex items-center justify-between border-b border-surface-container pb-space-sm">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[22px]">receipt_long</span>
          <h2 class="font-headline-sm text-on-surface font-semibold">Order Summary</h2>
        </div>
        <span id="summaryItemCount" class="font-label-sm text-on-surface-variant">0 item(s)</span>
      </div>

      <!-- List Produk di Cart -->
      <div id="summaryItems" class="flex flex-col gap-space-sm max-h-72 overflow-y-auto pr-1"></div>

      <!-- Rincian Harga -->
      <div class="border-t border-surface-container pt-space-md flex flex-col gap-space-xs">
        <div class="flex items-center justify-between font-body-md text-on-surface-variant">
          <span>Subtotal</span>
          <span id="sumSubtotal">Rp 0</span>
        </div>
        <div class="flex items-center justify-between font-body-md text-on-surface-variant">
          <span>Shipping</span>
          <span id="sumShipping">Rp 0</span>
        </div>
        <div class="flex items-center justify-between font-headline-sm text-[18px] font-bold text-on-surface pt-2 mt-1 border-t border-surface-container">
          <span>Total</span>
          <span id="sumTotal" class="text-primary">Rp 0</span>
        </div>
      </div>

      <!-- Tombol Bayar (Tampil di Desktop & di bagian bawah Mobile) -->
      <button type="button" id="placeOrderBtn" onclick="placeOrder()" class="w-full h-12 rounded-full bg-primary text-on-primary font-label-lg font-semibold flex items-center justify-center gap-2 hover:bg-primary-container hover:text-on-primary-container transition-colors shadow-[0_4px_16px_rgba(122,88,47,0.25)]">
        <span class="material-symbols-outlined text-[20px]">lock</span>
        <span>Place Order &amp; Pay</span>
      </button>
      <a href="shop.php" class="text-center font-label-md text-on-surface-variant hover:text-primary">Continue shopping</a>
    </div>
    <!-- AKHIR KOLOM KANAN -->

  </div>
</div>
</main>

<!-- STICKY FLOATING BAR KHUSUS MOBILE (Muncul di bagian bawah layar HP, total kiri & tombol di kanan bawah) -->
<div id="mobilePayBar" class="fixed bottom-0 inset-x-0 z-40 lg:hidden bg-surface-container-lowest/95 backdrop-blur-md border-t border-outline-variant/40 px-4 py-3 shadow-[0_-6px_20px_rgba(0,0,0,0.08)] flex items-center justify-between gap-3">
  <div class="flex flex-col">
    <span class="font-label-sm text-on-surface-variant">Total Payment</span>
    <span id="mobileSumTotal" class="font-headline-sm text-[18px] font-bold text-primary">Rp 0</span>
  </div>
  <button type="button" id="mobilePlaceOrderBtn" onclick="placeOrder()" class="px-6 h-11 rounded-full bg-primary text-on-primary font-label-md font-semibold flex items-center justify-center gap-1.5 shadow-sm active:scale-95 transition-transform">
    <span class="material-symbols-outlined text-[18px]">lock</span>
    <span>Pay Now</span>
  </button>
</div>

<?php include 'partials/customer_footer.php'; ?>

<script src="assets/cart.js"></script>
<script>
function rupiah(n){ return 'Rp ' + Number(n).toLocaleString('id-ID'); }
function getCart(){ try { return JSON.parse(localStorage.getItem('garuda_cart')) || []; } catch(e){ return []; } }

function selectedShippingCost() {
  const r = document.querySelector('input[name="shipping"]:checked');
  return r ? parseInt(r.dataset.cost, 10) || 0 : 0;
}

function renderSummary() {
  const cart = getCart();
  const wrap = document.getElementById('checkoutWrap');
  const empty = document.getElementById('emptyState');
  const mobileBar = document.getElementById('mobilePayBar');

  if (cart.length === 0) {
    wrap.classList.add('hidden');
    if (mobileBar) mobileBar.classList.add('hidden');
    empty.classList.remove('hidden');
    empty.classList.add('flex');
    return;
  }

  const totalQty = cart.reduce((s, it) => s + (it.qty || 1), 0);
  document.getElementById('summaryItemCount').textContent = totalQty + ' item(s)';

  const el = document.getElementById('summaryItems');
  el.innerHTML = cart.map(it => {
    const qty = it.qty || 1;
    return `
      <div class="flex items-center gap-space-sm">
        <img src="${it.img}" class="w-12 h-12 rounded-lg object-cover bg-surface-container-low shrink-0" onerror="this.src='Images/logo.jpg'">
        <div class="flex-1 min-w-0">
          <p class="font-body-md font-semibold text-on-surface line-clamp-1">${it.name}</p>
          <p class="font-label-sm text-on-surface-variant">${qty} x ${rupiah(it.price)}</p>
        </div>
        <span class="font-label-md font-bold text-on-surface shrink-0">${rupiah(it.price * qty)}</span>
      </div>`;
  }).join('');
  updateSummary();
}

function updateSummary() {
  const cart = getCart();
  const subtotal = cart.reduce((s, it) => s + it.price * (it.qty || 1), 0);
  const shipping = selectedShippingCost();
  const grandTotal = subtotal + shipping;

  document.getElementById('sumSubtotal').textContent = rupiah(subtotal);
  document.getElementById('sumShipping').textContent = shipping > 0 ? rupiah(shipping) : 'FREE';
  document.getElementById('sumTotal').textContent = rupiah(grandTotal);

  const mobTotal = document.getElementById('mobileSumTotal');
  if (mobTotal) mobTotal.textContent = rupiah(grandTotal);
}

function placeOrder() {
  const r = document.querySelector('input[name="shipping"]:checked');
  const p = document.querySelector('input[name="payment"]:checked');
  if (!r) { alert('Please choose a shipping method.'); return; }
  if (!p) { alert('Please choose a payment method.'); return; }

  const btn = document.getElementById('placeOrderBtn');
  const mobBtn = document.getElementById('mobilePlaceOrderBtn');
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">progress_activity</span><span>Creating Order...</span>';
  }
  if (mobBtn) {
    mobBtn.disabled = true;
    mobBtn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Wait...</span>';
  }

  Cart.placeOrder(r.value, p.value, function (res) {
    if (res.success) {
      window.location.href = res.redirect_url || ('order.php?id=' + res.transaction_id);
    } else {
      alert(res.message || 'Checkout failed.');
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">lock</span><span>Place Order &amp; Pay</span>';
      }
      if (mobBtn) {
        mobBtn.disabled = false;
        mobBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">lock</span><span>Pay Now</span>';
      }
    }
  });
}

// Highlight radio pilihan
document.querySelectorAll('input[name="payment"]').forEach(r => {
  r.addEventListener('change', () => {
    document.querySelectorAll('.pay-option').forEach(l => l.classList.remove('border-primary','bg-primary-container/10'));
    r.closest('.pay-option').classList.add('border-primary','bg-primary-container/10');
  });
});
document.querySelectorAll('input[name="shipping"]').forEach(r => {
  r.addEventListener('change', () => {
    document.querySelectorAll('.ship-option').forEach(l => l.classList.remove('border-primary','bg-primary-container/10'));
    r.closest('.ship-option').classList.add('border-primary','bg-primary-container/10');
  });
});

document.addEventListener('DOMContentLoaded', () => {
  renderSummary();
  document.querySelector('input[name="shipping"]:checked')?.closest('.ship-option')?.classList.add('border-primary','bg-primary-container/10');
  document.querySelector('input[name="payment"]:checked')?.closest('.pay-option')?.classList.add('border-primary','bg-primary-container/10');
});
</script>
</body>
</html>