<?php
session_start();
require 'koneksi.php';
require 'order_status.php';
require 'koneksi.php';
require 'order_status.php';
require 'payment_options.php';
ensure_payment_schema($conn);

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = (int) $_SESSION['user_id'];

// Handle a return request (only for the user's own completed orders)
if (isset($_POST['retur_id'])) {
    $rid = (int) $_POST['retur_id'];
    // Only completed orders belonging to this user can be returned
    $chk = mysqli_query($conn, "SELECT status FROM transactions WHERE id = $rid AND user_id = $user_id");
    $crow = $chk ? mysqli_fetch_assoc($chk) : null;
    // make sure its live status is up to date first
    if ($crow) {
        $live = compute_order_status($conn, mysqli_fetch_assoc(mysqli_query($conn, "SELECT id,status,tanggal_transaksi,ongkir_menit FROM transactions WHERE id=$rid")));
        if ($live === 'completed') {
            mysqli_query($conn, "UPDATE transactions SET status='retur', retur_at=NOW() WHERE id=$rid AND user_id=$user_id");
        }
    }
    header("Location: history.php");
    exit;
}

// Fetch this user's transactions (newest first) with their items
$transaksi = mysqli_query($conn, "SELECT * FROM transactions WHERE user_id = $user_id ORDER BY tanggal_transaksi DESC");
$orders = [];
if ($transaksi) {
    while ($t = mysqli_fetch_assoc($transaksi)) {
        $tid = (int) $t['id'];
        $t['status'] = compute_order_status($conn, $t); // live, auto-updated by elapsed time
        $t['items'] = [];
        $iq = mysqli_query($conn, "SELECT * FROM transaction_items WHERE transaction_id = $tid");
        if ($iq) { while ($it = mysqli_fetch_assoc($iq)) { $t['items'][] = $it; } }
        $orders[] = $t;
    }
}

$PAGE_TITLE = 'Order History - Toko Mainan Garuda';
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
<div class="max-w-5xl mx-auto px-gutter py-space-lg flex flex-col gap-space-lg">

<section class="flex flex-col gap-space-xs pt-2">
<nav aria-label="Breadcrumb" class="flex items-center gap-2 font-label-md text-label-md text-on-surface-variant">
<a class="hover:text-primary transition-colors flex items-center gap-1" href="home.php"><span class="material-symbols-outlined text-[16px]">home</span><span>Home</span></a>
<span class="text-outline/60 text-xs">/</span>
<span class="text-primary font-semibold">Order History</span>
</nav>
<h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold mt-2">Your Order History</h1>
<p class="font-body-md text-on-surface-variant">A record of items you have checked out.</p>
</section>

<?php if (count($orders) === 0): ?>
<div class="py-20 flex flex-col items-center justify-center text-center gap-3 text-on-surface-variant bg-surface-container-lowest rounded-2xl shadow-sm">
    <span class="material-symbols-outlined text-[56px] text-outline">receipt_long</span>
    <h2 class="font-headline-md text-on-surface font-semibold">No orders yet</h2>
    <p class="font-body-md">Once you check out, your orders will appear here.</p>
    <a href="shop.php" class="mt-2 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary font-label-lg font-semibold hover:bg-primary-container hover:text-on-primary-container transition-colors">
        <span class="material-symbols-outlined text-[18px]">storefront</span> Start Shopping
    </a>
</div>
<?php else: ?>

<div class="flex flex-col gap-space-md">
<?php foreach ($orders as $o):
    $meta = order_status_meta($o['status']);
    $placed_ms = strtotime($o['tanggal_transaksi']) * 1000;
?>
<div class="order-card bg-surface-container-lowest rounded-2xl shadow-[0_6px_20px_rgba(0,0,0,0.06)] overflow-hidden"
     data-id="<?= $o['id'] ?>" data-placed="<?= $placed_ms ?>" data-menit="<?= (int) $o['ongkir_menit'] ?>" data-status="<?= htmlspecialchars($o['status']) ?>">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-space-lg py-space-md border-b border-surface-container bg-surface-container-low/50">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-full bg-primary-container/30 text-primary flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">receipt</span></span>
            <div class="flex flex-col">
                <span class="font-label-lg font-bold text-primary">Order #TRX-<?= sprintf('%04d', $o['id']) ?></span>
                <span class="font-label-sm text-outline"><?= date('d M Y, H:i', strtotime($o['tanggal_transaksi'])) ?> WIB</span>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <span class="status-badge inline-flex items-center gap-1 px-3 py-1 rounded-full <?= $meta['color'] ?> font-label-sm font-semibold"><span class="material-symbols-outlined text-[14px]"><?= $meta['icon'] ?></span> <?= $meta['label'] ?></span>
            <div class="flex flex-col text-right">
                <span class="font-label-sm text-outline"><?= (int) $o['total_item'] ?> item(s)<?= !empty($o['ongkir_tipe']) ? ' • ' . htmlspecialchars($o['ongkir_tipe']) : '' ?></span>
                <span class="font-headline-sm text-[17px] font-bold text-on-surface">Rp <?= number_format($o['total_harga'], 0, ',', '.') ?></span>
            </div>
        </div>
    </div>
    <div class="px-space-lg py-space-md flex flex-col gap-space-sm">
        <?php if (count($o['items']) === 0): ?>
            <p class="font-body-sm text-outline">Item details are not available for this order.</p>
        <?php else: foreach ($o['items'] as $it):
            $iimg = !empty($it['gambar']) ? 'Images/' . $it['gambar'] : 'Images/logo.jpg';
        ?>
        <div class="flex items-center gap-space-sm">
            <img src="<?= htmlspecialchars($iimg) ?>" alt="<?= htmlspecialchars($it['nama_produk']) ?> - wooden educational toy" class="w-12 h-12 rounded-lg object-cover bg-surface-container-low shrink-0" onerror="this.src='Images/logo.jpg'">
            <div class="flex-1 min-w-0">
                <p class="font-body-md font-semibold text-on-surface line-clamp-1"><?= htmlspecialchars($it['nama_produk']) ?></p>
                <p class="font-label-sm text-on-surface-variant"><?= (int) $it['qty'] ?> x Rp <?= number_format($it['harga'], 0, ',', '.') ?></p>
            </div>
            <span class="font-label-md font-bold text-on-surface">Rp <?= number_format($it['harga'] * $it['qty'], 0, ',', '.') ?></span>
        </div>
        <?php endforeach; endif; ?>
        <?php if (!empty($o['ongkir_tipe'])): ?>
        <div class="flex items-center justify-between pt-space-sm mt-space-xs border-t border-surface-container text-on-surface-variant">
            <span class="font-body-sm flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]">local_shipping</span><?= htmlspecialchars($o['ongkir_tipe']) ?></span>
            <span class="font-label-md"><?= $o['ongkir_biaya'] > 0 ? 'Rp ' . number_format($o['ongkir_biaya'], 0, ',', '.') : 'FREE' ?></span>
        </div>
        <?php endif; ?>

        <!-- Status timeline + actions -->
        <div class="flex items-center justify-between pt-space-sm mt-space-xs border-t border-surface-container">
            <div class="status-timeline flex items-center gap-2 text-outline">
                <?php
                $steps = ['pending' => 'Pending', 'on_going' => 'On Going', 'completed' => 'Completed'];
                if ($o['status'] === 'retur') {
                    echo '<span class="font-label-sm text-error flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">undo</span>This order was returned</span>';
                } else {
                    $order_steps = array_keys($steps);
                    $cur_idx = array_search($o['status'], $order_steps, true);
                    foreach ($order_steps as $i => $sk):
                        $done = $i <= $cur_idx;
                ?>
                <?php if ($i > 0): ?><span class="w-5 border-t <?= $i <= $cur_idx ? 'border-primary' : 'border-outline-variant' ?>"></span><?php endif; ?>
                <span class="flex items-center gap-1 font-label-sm <?= $done ? 'text-primary font-semibold' : 'text-outline' ?>">
                    <span class="material-symbols-outlined text-[14px]"><?= $done ? 'check_circle' : 'radio_button_unchecked' ?></span><?= $steps[$sk] ?>
                </span>
                <?php endforeach; } ?>
            </div>
            <div class="order-actions flex items-center gap-2">
    <?php
    $sb = $o['status_bayar'] ?? 'paid';
    $pmeta = payment_status_meta($sb);
    ?>
    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full <?= $pmeta['color'] ?> font-label-sm font-semibold">
        <span class="material-symbols-outlined text-[14px]"><?= $pmeta['icon'] ?></span><?= $pmeta['label'] ?>
    </span>

    <a href="order.php?id=<?= $o['id'] ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full <?= $sb === 'unpaid' ? 'bg-primary text-on-primary hover:bg-primary-container hover:text-on-primary-container' : 'bg-surface-container hover:bg-primary/10 text-on-surface' ?> font-label-md font-semibold transition-colors">
        <span class="material-symbols-outlined text-[16px]"><?= $sb === 'unpaid' ? 'payments' : 'receipt_long' ?></span>
        <span><?= $sb === 'unpaid' ? 'Pay Now' : 'Payment Info' ?></span>
    </a>

    <?php if ($o['status'] === 'completed'): ?>
    <form method="POST" onsubmit="return confirm('Request a return for this order?');">
        <input type="hidden" name="retur_id" value="<?= $o['id'] ?>">
        <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-surface-container hover:bg-error-container text-on-surface hover:text-on-error-container font-label-md font-semibold transition-colors">
            <span class="material-symbols-outlined text-[16px]">undo</span> Return
        </button>
    </form>
    <?php endif; ?>
</div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>

<?php endif; ?>
</div>
</main>

<?php include 'partials/customer_footer.php'; ?>

<script src="assets/cart.js"></script>
<script>
// The server recomputes each order's status (based on real elapsed time) on every load.
// If there are any orders still in progress, refresh periodically so the user sees
// pending -> on going -> completed update live.
(function () {
  const active = Array.from(document.querySelectorAll('.order-card'))
    .some(c => c.dataset.status === 'pending' || c.dataset.status === 'on_going');
  if (active) {
    setInterval(() => location.reload(), 20000); // refresh every 20s while orders are active
  }
})();
</script>
</body>
</html>
