<?php
session_start();
require 'koneksi.php';
require 'payment_options.php';
require 'order_status.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login");
    exit;
}
ensure_payment_schema($conn);

$user_id = (int) $_SESSION['user_id'];
$trx_id  = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$q = mysqli_query($conn, "SELECT * FROM transactions WHERE id = $trx_id AND user_id = $user_id");
$order = $q ? mysqli_fetch_assoc($q) : null;

if (!$order) {
    header("Location: history");
    exit;
}

// Auto-expire if unpaid past bayar_batas
if ($order['status_bayar'] === 'unpaid' && !empty($order['bayar_batas'])) {
    if (strtotime($order['bayar_batas']) <= time()) {
        mysqli_query($conn, "UPDATE transactions SET status_bayar = 'expired', status = 'retur' WHERE id = $trx_id");
        $order['status_bayar'] = 'expired';
    }
}

$metode_key = $order['metode_bayar'] ?: 'qris';
$pay_opt    = $PAYMENT_OPTIONS[$metode_key] ?? $PAYMENT_OPTIONS['qris'];
$pay_meta   = payment_status_meta($order['status_bayar']);

// Fetch items
$items = [];
$iq = mysqli_query($conn, "SELECT * FROM transaction_items WHERE transaction_id = $trx_id");
if ($iq) {
    while ($it = mysqli_fetch_assoc($iq)) {
        $items[] = $it;
    }
}

// Customer shipping info
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT nama_lengkap, no_telepon, alamat FROM users WHERE id = $user_id"));

// QRIS dynamic payload URL (generates real scannable QR image)
$qris_payload = "00020101021226580013ID.CO.GARUDA.WWW0118936009140000123456520459455303360540" . (int)$order['total_harga'] . "5802ID5918TOKO MAINAN GARUDA6008SEMARANG62120508TRX" . sprintf('%04d', $trx_id) . "6304";
$qr_img_url   = "https://api.qrserver.com/v1/create-qr-code/?size=240x240&margin=10&data=" . urlencode($qris_payload);

$deadline_ms = !empty($order['bayar_batas']) ? strtotime($order['bayar_batas']) * 1000 : 0;

$PAGE_TITLE = 'Payment Details #TRX-' . sprintf('%04d', $trx_id) . ' - Toko Mainan Garuda';
$BASE = '';
$ACTIVE = 'shop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = true;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen pt-20 pb-16">
<div class="max-w-3xl mx-auto px-gutter py-space-lg flex flex-col gap-space-lg">

  <!-- Breadcrumb & Header -->
  <section class="flex flex-col gap-space-xs pt-2">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
      <a class="hover:text-primary transition-colors flex items-center gap-1" href="history">
        <span class="material-symbols-outlined text-[16px]">receipt_long</span><span>Order History</span>
      </a>
      <span class="text-outline/60 text-xs">/</span>
      <span class="text-primary font-semibold">#TRX-<?= sprintf('%04d', $trx_id) ?></span>
    </nav>
    <div class="flex flex-wrap items-center justify-between gap-3 mt-2">
      <div>
        <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold">Payment Details</h1>
        <p class="font-body-sm text-on-surface-variant">Order ID: <strong class="text-on-surface">#TRX-<?= sprintf('%04d', $trx_id) ?></strong> • <?= date('d M Y, H:i', strtotime($order['tanggal_transaksi'])) ?> WIB</p>
      </div>
      <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full <?= $pay_meta['color'] ?> font-label-md font-semibold">
        <span class="material-symbols-outlined text-[16px]"><?= $pay_meta['icon'] ?></span>
        <?= htmlspecialchars($pay_meta['label']) ?>
      </span>
    </div>
  </section>

  <!-- Countdown Banner (Only for unpaid QRIS / VA) -->
  <?php if ($order['status_bayar'] === 'unpaid' && $deadline_ms > 0): ?>
  <div class="bg-[#E0A96D]/15 border border-[#E0A96D]/40 rounded-2xl p-space-md flex items-center justify-between gap-4">
    <div class="flex items-center gap-3">
      <span class="w-10 h-10 rounded-full bg-[#E0A96D]/25 text-[#C07D30] flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[22px]">timer</span>
      </span>
      <div>
        <p class="font-label-lg font-semibold text-on-surface">Complete payment before</p>
        <p class="font-body-sm text-on-surface-variant"><?= date('d M Y, H:i', strtotime($order['bayar_batas'])) ?> WIB</p>
      </div>
    </div>
    <div id="countdownBox" class="px-3.5 py-1.5 rounded-xl bg-surface-container-lowest font-headline-sm font-bold text-[#C07D30] tracking-wider shadow-xs">
      --:--
    </div>
  </div>
  <?php endif; ?>

  <!-- Main Payment Card -->
  <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.05)] flex flex-col gap-space-lg">

    <!-- Total Amount Box -->
    <div class="flex items-center justify-between p-space-md rounded-xl bg-surface-container-low/70 border border-surface-container">
      <div>
        <span class="font-label-sm text-on-surface-variant block">Total Amount to Pay</span>
        <span id="totalAmountText" class="font-headline-md text-[22px] font-bold text-primary">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
      </div>
      <button type="button" onclick="copyText('<?= (int)$order['total_harga'] ?>', this)" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-surface-container hover:bg-primary hover:text-on-primary font-label-sm font-semibold transition-colors">
        <span class="material-symbols-outlined text-[16px]">content_copy</span><span>Copy Amount</span>
      </button>
    </div>

    <!-- ==========================================
         TYPE 1: QRIS PAYMENT UI
         ========================================== -->
    <?php if ($pay_opt['type'] === 'qr'): ?>
    <div class="flex flex-col items-center text-center gap-space-md py-2">
      <div class="flex items-center gap-2">
        <span class="px-2.5 py-0.5 rounded bg-red-600 text-white font-bold text-xs tracking-wider">QRIS</span>
        <span class="font-label-lg font-semibold text-on-surface">QR Code Standar Pembayaran Nasional</span>
      </div>

      <div class="p-4 bg-white rounded-2xl border-2 border-outline-variant/60 shadow-sm flex flex-col items-center gap-2">
        <span class="font-label-md font-bold text-neutral-800 tracking-wide">TOKO MAINAN GARUDA</span>
        <span class="font-label-sm text-neutral-500">NMID: ID1026394810293</span>
        <img src="<?= htmlspecialchars($qr_img_url) ?>" alt="QRIS Payment Code" class="w-56 h-56 object-contain rounded-lg">
        <span class="font-label-sm text-neutral-500">Supported by GoPay, OVO, DANA, ShopeePay, BCA, Mandiri &amp; all QRIS apps</span>
      </div>

      <div class="w-full text-left bg-surface-container-low rounded-xl p-space-md flex flex-col gap-1.5">
        <p class="font-label-md font-semibold text-on-surface">How to pay with QRIS:</p>
        <ol class="list-decimal list-inside font-body-sm text-on-surface-variant space-y-1">
          <li>Open your mobile banking or e-wallet app (BCA Mobile, Livin', GoPay, OVO, DANA, etc.).</li>
          <li>Select <strong>Scan QR / QRIS</strong> and point your camera at the QR code above.</li>
          <li>Verify the merchant name <strong>TOKO MAINAN GARUDA</strong> and total <strong>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></strong>.</li>
          <li>Enter your PIN to finish, then click <strong>"I Have Paid"</strong> below.</li>
        </ol>
      </div>
    </div>

    <!-- ==========================================
         TYPE 2: BCA / MANDIRI VIRTUAL ACCOUNT UI
         ========================================== -->
    <?php elseif ($pay_opt['type'] === 'va'):
      $is_bca = ($metode_key === 'bca');
      $bank_badge_color = $is_bca ? 'bg-[#0060AF] text-white' : 'bg-[#003D79] text-[#FFB81C]';
      $formatted_va = trim(chunk_split($order['va_number'], 4, ' '));
    ?>
    <div class="flex flex-col gap-space-md">
      <div class="flex items-center justify-between border-b border-surface-container pb-space-md">
        <div class="flex items-center gap-3">
          <span class="px-3 py-1.5 rounded-lg font-bold text-sm tracking-wide <?= $bank_badge_color ?>">
            <?= strtoupper($pay_opt['short']) ?>
          </span>
          <div>
            <h2 class="font-headline-sm font-semibold text-on-surface"><?= htmlspecialchars($pay_opt['label']) ?></h2>
            <p class="font-label-sm text-on-surface-variant">Automatic verification • Account Name: <strong>Toko Mainan Garuda</strong></p>
          </div>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-space-md rounded-xl bg-surface-container-low border border-outline-variant/50">
        <div>
          <span class="font-label-sm text-on-surface-variant block">Virtual Account Number</span>
          <span class="font-headline-md text-[22px] font-bold tracking-wider text-on-surface select-all"><?= htmlspecialchars($formatted_va) ?></span>
        </div>
        <button type="button" onclick="copyText('<?= htmlspecialchars($order['va_number']) ?>', this)" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-primary text-on-primary font-label-md font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors">
          <span class="material-symbols-outlined text-[18px]">content_copy</span><span>Copy VA Number</span>
        </button>
      </div>

      <div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-2">
        <p class="font-label-md font-semibold text-on-surface">Payment Instructions (<?= htmlspecialchars($pay_opt['short']) ?> Mobile / ATM):</p>
        <?php if ($is_bca): ?>
        <ol class="list-decimal list-inside font-body-sm text-on-surface-variant space-y-1">
          <li>Open <strong>BCA mobile (m-BCA)</strong> or <strong>myBCA</strong> and log in.</li>
          <li>Select <strong>m-Transfer</strong> &gt; <strong>BCA Virtual Account</strong>.</li>
          <li>Enter Virtual Account number <strong><?= htmlspecialchars($order['va_number']) ?></strong> and tap <strong>Send</strong>.</li>
          <li>Confirm the bill details (<strong>TOKO MAINAN GARUDA</strong>) and enter your m-BCA PIN.</li>
        </ol>
        <?php else: ?>
        <ol class="list-decimal list-inside font-body-sm text-on-surface-variant space-y-1">
          <li>Open <strong>Livin' by Mandiri</strong> app and log in.</li>
          <li>Tap <strong>Bayar (Pay)</strong> &gt; search for <strong>Toko Mainan Garuda / 88908</strong>.</li>
          <li>Enter Virtual Account number <strong><?= htmlspecialchars($order['va_number']) ?></strong> and tap <strong>Continue</strong>.</li>
          <li>Verify total amount <strong>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></strong> and enter your Livin' PIN.</li>
        </ol>
        <?php endif; ?>
      </div>
    </div>

    <!-- ==========================================
         TYPE 3: CASH ON DELIVERY (COD) UI
         ========================================== -->
    <?php else: ?>
    <div class="flex flex-col gap-space-md">
      <div class="flex items-start gap-3 p-space-md rounded-xl bg-secondary-container/40 text-on-secondary-container">
        <span class="material-symbols-outlined text-[28px] text-primary shrink-0 mt-0.5">local_shipping</span>
        <div class="flex flex-col gap-1">
          <h2 class="font-headline-sm font-semibold text-on-surface">Cash on Delivery (COD) Confirmed</h2>
          <p class="font-body-sm text-on-surface-variant">Your order is being prepared! Please prepare exact cash of <strong>Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></strong> to pay the courier upon delivery.</p>
        </div>
      </div>

      <div class="bg-surface-container-low rounded-xl p-space-md flex flex-col gap-1">
        <span class="font-label-sm text-outline">Delivery Recipient</span>
        <span class="font-label-lg font-semibold text-on-surface"><?= htmlspecialchars($u['nama_lengkap'] ?? '') ?> (<?= htmlspecialchars($u['no_telepon'] ?? '-') ?>)</span>
        <span class="font-body-sm text-on-surface-variant"><?= htmlspecialchars($u['alamat'] ?? '-') ?></span>
      </div>
    </div>
    <?php endif; ?>

    <!-- Action Buttons -->
    <div class="border-t border-surface-container pt-space-md flex flex-col sm:flex-row items-center gap-3">
      <?php if ($order['status_bayar'] === 'unpaid'): ?>
      <button type="button" id="confirmPayBtn" onclick="confirmPayment()" class="w-full sm:flex-1 h-12 rounded-full bg-primary text-on-primary font-label-lg font-semibold flex items-center justify-center gap-2 hover:bg-primary-container hover:text-on-primary-container transition-colors shadow-[0_4px_16px_rgba(122,88,47,0.25)]">
        <span class="material-symbols-outlined text-[20px]">check_circle</span>
        <span>I Have Paid (Simulate Payment)</span>
      </button>
      <?php endif; ?>
      <a href="history" class="w-full sm:w-auto px-6 h-12 rounded-full border border-outline-variant hover:border-primary text-on-surface font-label-lg font-semibold flex items-center justify-center gap-2 transition-colors">
        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
        <span>View Order History</span>
      </a>
    </div>

    <p class="text-center font-label-sm text-outline">Demo Store Mode — Clicking "I Have Paid" simulates instant payment verification.</p>
  </div>

  <!-- Order Items Summary -->
  <div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-[0_6px_20px_rgba(0,0,0,0.04)] flex flex-col gap-space-sm">
    <h3 class="font-headline-sm font-semibold text-on-surface mb-1">Items Ordered (<?= (int)$order['total_item'] ?>)</h3>
    <?php foreach ($items as $it):
      $iimg = !empty($it['gambar']) ? 'Images/' . $it['gambar'] : 'Images/logo.jpg';
    ?>
    <div class="flex items-center gap-space-sm py-1.5">
      <img src="<?= htmlspecialchars($iimg) ?>" class="w-12 h-12 rounded-lg object-cover bg-surface-container-low shrink-0" onerror="this.src='Images/logo.jpg'">
      <div class="flex-1 min-w-0">
        <p class="font-body-md font-semibold text-on-surface line-clamp-1"><?= htmlspecialchars($it['nama_produk']) ?></p>
        <p class="font-label-sm text-on-surface-variant"><?= (int)$it['qty'] ?> x Rp <?= number_format($it['harga'], 0, ',', '.') ?></p>
      </div>
      <span class="font-label-md font-bold text-on-surface">Rp <?= number_format($it['harga'] * $it['qty'], 0, ',', '.') ?></span>
    </div>
    <?php endforeach; ?>
    <div class="border-t border-surface-container pt-2 mt-1 flex justify-between font-body-sm text-on-surface-variant">
      <span>Shipping (<?= htmlspecialchars($order['ongkir_tipe']) ?>)</span>
      <span><?= $order['ongkir_biaya'] > 0 ? 'Rp ' . number_format($order['ongkir_biaya'], 0, ',', '.') : 'FREE' ?></span>
    </div>
  </div>

</div>
</main>

<?php include 'partials/customer_footer.php'; ?>

<dialog id="paymentSuccess" aria-labelledby="paymentSuccessTitle" class="w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-surface-container-lowest p-6 text-center text-on-surface shadow-xl backdrop:bg-black/40">
  <span class="material-symbols-outlined text-4xl text-green-700" aria-hidden="true">check_circle</span>
  <h2 id="paymentSuccessTitle" class="mt-2 font-headline-md font-semibold">Payment Successful</h2>
  <p class="mt-2 text-on-surface-variant">Your order is now marked as paid.</p>
  <form method="dialog" class="mt-5">
    <button type="submit" autofocus class="rounded-full bg-primary px-6 py-2 font-semibold text-on-primary">Done</button>
  </form>
</dialog>

<script>
const paymentSuccess = document.getElementById('paymentSuccess');
paymentSuccess.addEventListener('close', () => window.location.reload());

function copyText(text, btn) {
  navigator.clipboard.writeText(text).then(() => {
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="material-symbols-outlined text-[16px]">check</span><span>Copied!</span>';
    setTimeout(() => { btn.innerHTML = orig; }, 1800);
  });
}

function confirmPayment() {
  const btn = document.getElementById('confirmPayBtn');
  btn.disabled = true;
  btn.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">progress_activity</span><span>Verifying Payment...</span>';

  fetch('confirm-payment', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ transaction_id: <?= $trx_id ?>, token: '<?= htmlspecialchars($order['pay_token'] ?? '') ?>' })
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      paymentSuccess.showModal();
    } else {
      alert(res.message || 'Verification failed.');
      btn.disabled = false;
      btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">check_circle</span><span>I Have Paid (Simulate Payment)</span>';
    }
  })
  .catch(() => {
    alert('Network error.');
    btn.disabled = false;
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">check_circle</span><span>I Have Paid (Simulate Payment)</span>';
  });
}

// Live countdown timer
(function() {
  const deadline = <?= $deadline_ms ?>;
  const box = document.getElementById('countdownBox');
  if (!deadline || !box) return;

  function tick() {
    const diff = deadline - Date.now();
    if (diff <= 0) {
      if (paymentSuccess.open) return;
      box.textContent = '00:00';
      window.location.reload();
      return;
    }
    const mins = Math.floor(diff / 60000);
    const secs = Math.floor((diff % 60000) / 1000);
    box.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
  }
  tick();
  setInterval(tick, 1000);
})();
</script>
</body>
</html>