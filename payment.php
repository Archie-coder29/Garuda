<?php
session_start();
require_once 'koneksi.php';
require_once 'shipping_options.php';
require_once 'payment_options.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . (($_GET['buy'] ?? '') === '1' ? 'login?next=buy' : 'login'));
    exit;
}

$uid = (int) $_SESSION['user_id'];

// Ensure latitude/longitude columns exist before querying
foreach (['latitude' => 'DECIMAL(10,7) DEFAULT NULL', 'longitude' => 'DECIMAL(10,7) DEFAULT NULL'] as $col => $def) {
    $chk = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE '$col'");
    if ($chk && mysqli_num_rows($chk) === 0) {
        mysqli_query($conn, "ALTER TABLE users ADD COLUMN $col $def");
    }
}

$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_lengkap, no_telepon, alamat, latitude, longitude FROM users WHERE id = $uid"));

// Default koordinat (Semarang) jika user belum pernah set pin map
$saved_lat = !empty($u['latitude']) ? (float) $u['latitude'] : -6.9932;
$saved_lng = !empty($u['longitude']) ? (float) $u['longitude'] : 110.4203;
$has_pin   = !empty($u['latitude']) && !empty($u['longitude']);

$ROBOTS = 'noindex, follow';
$PAGE_TITLE = 'Payment - Toko Mainan Garuda';
$BASE = '';
$ACTIVE = 'shop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
<!-- Leaflet.js CSS & JS (Free Interactive OpenStreetMap) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<style>
  /* Pastikan peta tetap di bawah header sticky (z-index header biasanya 40-50) */
  #shippingMap { z-index: 10; }
</style>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased pb-24 lg:pb-0">
<script>window.BASE = ''; window.IS_LOGGED_IN = true;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen store-header-offset">
<div class="max-w-6xl mx-auto px-gutter py-space-lg flex flex-col gap-space-lg">

  <!-- Header -->
  <section class="flex flex-col gap-space-xs pt-2">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
      <a class="hover:text-primary transition-colors flex items-center gap-1" href="shop">
        <span class="material-symbols-outlined text-[16px]">storefront</span><span>Shop</span>
      </a>
      <span class="text-outline/60 text-xs">/</span>
      <span class="text-primary font-semibold">Payment</span>
    </nav>
    <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold mt-2">Checkout &amp; Payment</h1>
    <p class="font-body-md text-on-surface-variant">Review your order, pin your delivery location, and choose a payment method.</p>
  </section>

  <!-- Empty-cart state -->
  <div id="emptyState" class="hidden py-20 flex-col items-center justify-center text-center gap-3 text-on-surface-variant bg-surface-container-lowest rounded-2xl shadow-sm">
    <span class="material-symbols-outlined text-[56px] text-outline">remove_shopping_cart</span>
    <h2 class="font-headline-md text-on-surface font-semibold">Your cart is empty</h2>
    <p class="font-body-md">Add some products before checking out.</p>
    <a href="shop" class="mt-2 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-lg font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors">
      <span class="material-symbols-outlined text-[18px]">storefront</span> Go to Shop
    </a>
  </div>

  <!-- MAIN GRID: KIRI (7 Kolom) | KANAN (5 Kolom Sticky) -->
  <div id="checkoutWrap" class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">

    <!-- KOLOM KIRI -->
    <div class="lg:col-span-7 flex flex-col gap-space-lg">

      <!-- 1. Shipping Address + Interactive Map Pin -->
      <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.04)] flex flex-col gap-space-md">
        <div class="flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[22px]">location_on</span>
            <h2 class="font-headline-sm text-on-surface font-semibold">Shipping Address</h2>
          </div>
          <button type="button" id="toggleEditAddrBtn" onclick="toggleEditAddress()" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-surface-container hover:bg-primary hover:text-on-primary text-on-surface font-label-sm font-semibold transition-colors">
            <span class="material-symbols-outlined text-[16px]">edit_location_alt</span>
            <span id="toggleEditAddrText">Edit Location</span>
          </button>
        </div>

        <!-- Tampilan Alamat Tersimpan (Read-Only View) -->
        <div id="addressDisplayView" class="flex flex-col gap-1 text-on-surface">
          <span id="dispNama" class="font-label-lg font-semibold"><?= htmlspecialchars($u['nama_lengkap'] ?? '') ?></span>
          <span id="dispTelepon" class="font-body-sm text-on-surface-variant"><?= htmlspecialchars($u['no_telepon'] ?? '-') ?></span>
          <span id="dispAlamat" class="font-body-sm text-on-surface-variant"><?= htmlspecialchars($u['alamat'] ?? '-') ?></span>
          <span id="dispCoords" class="font-label-sm text-primary flex items-center gap-1 mt-1">
            <span class="material-symbols-outlined text-[15px]">pin_drop</span>
            <span><?= $has_pin ? "Pinned: " . number_format($saved_lat, 5) . ", " . number_format($saved_lng, 5) : "Default map area (click Edit Location to set exact pin)" ?></span>
          </span>
        </div>

        <!-- Form Edit Alamat (Muncul saat tombol Edit Location diklik) -->
        <div id="addressEditForm" class="hidden flex-col gap-space-sm pt-2 border-t border-surface-container">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
            <div class="flex flex-col gap-1">
              <label class="font-label-sm font-semibold text-on-surface-variant">Recipient Name</label>
              <input type="text" id="editNama" value="<?= htmlspecialchars($u['nama_lengkap'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-outline-variant bg-background text-on-surface font-body-sm focus:outline-none focus:border-primary">
            </div>
            <div class="flex flex-col gap-1">
              <label class="font-label-sm font-semibold text-on-surface-variant">Phone Number</label>
              <input type="text" id="editTelepon" value="<?= htmlspecialchars($u['no_telepon'] ?? '') ?>" class="w-full px-3.5 py-2 rounded-xl border border-outline-variant bg-background text-on-surface font-body-sm focus:outline-none focus:border-primary">
            </div>
          </div>

          <div class="flex flex-col gap-1">
            <div class="flex items-center justify-between">
              <label class="font-label-sm font-semibold text-on-surface-variant">Full Address &amp; Landmark</label>
              <button type="button" onclick="useMyCurrentLocation()" class="inline-flex items-center gap-1 text-primary hover:underline font-label-sm font-semibold">
                <span class="material-symbols-outlined text-[15px]">my_location</span>Use Current GPS
              </button>
            </div>
            <textarea id="editAlamat" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-outline-variant bg-background text-on-surface font-body-sm focus:outline-none focus:border-primary"><?= htmlspecialchars($u['alamat'] ?? '') ?></textarea>
          </div>

          <p class="font-label-sm text-outline flex items-center gap-1">
            <span class="material-symbols-outlined text-[15px] text-primary">touch_app</span>
            Click anywhere on the map or drag the red pin to set your exact delivery point.
          </p>
        </div>

        <!-- Peta Interaktif Leaflet -->
        <div class="relative rounded-xl overflow-hidden border border-outline-variant/60">
          <div id="shippingMap" class="w-full h-52 sm:h-60"></div>
        </div>

        <!-- Tombol Save Location (Muncul saat mode Edit aktif) -->
        <div id="addressSaveActions" class="hidden items-center justify-end gap-2">
          <button type="button" onclick="toggleEditAddress(false)" class="px-4 py-2 rounded-full border border-outline-variant text-on-surface font-label-md font-semibold hover:bg-surface-container transition-colors">
            Cancel
          </button>
          <button type="button" id="saveAddrBtn" onclick="saveAddress()" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary text-on-primary font-label-md font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors">
            <span class="material-symbols-outlined text-[18px]">check</span>
            <span>Save Location</span>
          </button>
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

    <!-- KOLOM KANAN: Order Summary & Payment -->
    <div class="lg:col-span-5 bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.06)] flex flex-col gap-space-md lg:sticky lg:top-24">
      <div class="flex items-center justify-between border-b border-surface-container pb-space-sm">
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-[22px]">receipt_long</span>
          <h2 class="font-headline-sm text-on-surface font-semibold">Order Summary</h2>
        </div>
        <span id="summaryItemCount" class="font-label-sm text-on-surface-variant">0 item(s)</span>
      </div>

      <div id="summaryItems" class="flex flex-col gap-space-sm max-h-72 overflow-y-auto pr-1"></div>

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

      <button type="button" id="placeOrderBtn" onclick="placeOrder()" class="w-full h-12 rounded-full bg-primary text-on-primary font-label-lg font-semibold flex items-center justify-center gap-2 hover:bg-primary-container hover:text-on-primary-container transition-colors shadow-[0_4px_16px_rgba(122,88,47,0.25)]">
        <span class="material-symbols-outlined text-[20px]">lock</span>
        <span>Place Order &amp; Pay</span>
      </button>
      <a href="shop" class="text-center font-label-md text-on-surface-variant hover:text-primary">Continue shopping</a>
    </div>

  </div>
</div>
</main>

<!-- STICKY FLOATING BAR KHUSUS MOBILE -->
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

<script src="assets/cart.js?v=3"></script>
<script>
// =========================================================
// INTERACTIVE MAP & EDIT LOCATION LOGIC (Leaflet + OSM)
// =========================================================
let currentLat = <?= json_encode($saved_lat) ?>;
let currentLng = <?= json_encode($saved_lng) ?>;
let isEditingAddr = false;
let map, marker;

function initMap() {
  map = L.map('shippingMap', { scrollWheelZoom: false }).setView([currentLat, currentLng], 15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap'
  }).addTo(map);

  marker = L.marker([currentLat, currentLng], { draggable: false }).addTo(map);

  // Klik di peta untuk memindahkan pin (otomatis buka mode edit jika belum aktif)
  map.on('click', function(e) {
    if (!isEditingAddr) {
      toggleEditAddress(true);
    }
    setPinPosition(e.latlng.lat, e.latlng.lng, true);
  });

  // Geser pin langsung
  marker.on('dragend', function(e) {
    const pos = e.target.getLatLng();
    setPinPosition(pos.lat, pos.lng, true);
  });
}

function setPinPosition(lat, lng, fetchAddressText) {
  currentLat = Number(lat.toFixed(6));
  currentLng = Number(lng.toFixed(6));
  marker.setLatLng([currentLat, currentLng]);
  map.panTo([currentLat, currentLng]);

  if (fetchAddressText) {
    // Reverse geocode ringan via Nominatim OpenStreetMap agar alamat otomatis terisi
    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${currentLat}&lon=${currentLng}`)
      .then(r => r.json())
      .then(data => {
        if (data && data.display_name) {
          document.getElementById('editAlamat').value = data.display_name;
        }
      })
      .catch(() => {});
  }
}

function toggleEditAddress(forceState) {
  isEditingAddr = (typeof forceState === 'boolean') ? forceState : !isEditingAddr;

  const dispView  = document.getElementById('addressDisplayView');
  const editForm  = document.getElementById('addressEditForm');
  const saveAct   = document.getElementById('addressSaveActions');
  const toggleTxt = document.getElementById('toggleEditAddrText');

  if (isEditingAddr) {
    dispView.classList.add('hidden');
    editForm.classList.remove('hidden');
    editForm.classList.add('flex');
    saveAct.classList.remove('hidden');
    saveAct.classList.add('flex');
    toggleTxt.textContent = 'Editing...';
    if (marker && marker.dragging) marker.dragging.enable();
  } else {
    dispView.classList.remove('hidden');
    editForm.classList.add('hidden');
    editForm.classList.remove('flex');
    saveAct.classList.add('hidden');
    saveAct.classList.remove('flex');
    toggleTxt.textContent = 'Edit Location';
    if (marker && marker.dragging) marker.dragging.disable();
  }
  setTimeout(() => { if (map) map.invalidateSize(); }, 150);
}

function useMyCurrentLocation() {
  if (!navigator.geolocation) {
    alert('Browser tidak mendukung GPS.');
    return;
  }
  navigator.geolocation.getCurrentPosition(
    pos => {
      setPinPosition(pos.coords.latitude, pos.coords.longitude, true);
      map.setZoom(17);
    },
    () => alert('Izin lokasi ditolak atau GPS tidak aktif. Silakan geser pin langsung di peta.')
  );
}

function saveAddress() {
  const nama    = document.getElementById('editNama').value.trim();
  const telepon = document.getElementById('editTelepon').value.trim();
  const alamat  = document.getElementById('editAlamat').value.trim();

  if (!nama || !telepon || !alamat) {
    alert('Please fill in recipient name, phone number, and address.');
    return;
  }

  const btn = document.getElementById('saveAddrBtn');
  btn.disabled = true;
  btn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Saving...</span>';

  fetch('update-location', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      nama_lengkap: nama,
      no_telepon: telepon,
      alamat: alamat,
      lat: currentLat,
      lng: currentLng
    })
  })
  .then(r => r.json())
  .then(res => {
    btn.disabled = false;
    btn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span><span>Save Location</span>';

    if (res.success) {
      document.getElementById('dispNama').textContent    = res.nama_lengkap;
      document.getElementById('dispTelepon').textContent = res.no_telepon;
      document.getElementById('dispAlamat').textContent  = res.alamat;
      document.getElementById('dispCoords').innerHTML    = `<span class="material-symbols-outlined text-[15px]">pin_drop</span><span>Pinned: ${Number(res.lat).toFixed(5)}, ${Number(res.lng).toFixed(5)}</span>`;
      toggleEditAddress(false);
    } else {
      alert(res.message || 'Failed to save location.');
    }
  })
  .catch(() => {
    btn.disabled = false;
    btn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span><span>Save Location</span>';
    alert('Network error while saving location.');
  });
}

// =========================================================
// CART SUMMARY & ORDER LOGIC
// =========================================================
function rupiah(n){ return 'Rp ' + Number(n).toLocaleString('id-ID'); }
function getCart() { return Cart.purchaseItems(); }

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
  if (isEditingAddr) {
    alert('Please save or cancel your address edits before placing the order.');
    return;
  }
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
      window.location.href = res.redirect_url || ('order?id=' + res.transaction_id);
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
  initMap();
  renderSummary();
  document.querySelector('input[name="shipping"]:checked')?.closest('.ship-option')?.classList.add('border-primary','bg-primary-container/10');
  document.querySelector('input[name="payment"]:checked')?.closest('.pay-option')?.classList.add('border-primary','bg-primary-container/10');
});
</script>
</body>
</html>