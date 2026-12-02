<?php
session_start();
require 'koneksi.php';
require 'shipping_options.php';
require 'payment_options.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be signed in to check out.']);
    exit;
}
ensure_payment_schema($conn);
$user_id = (int) $_SESSION['user_id'];

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);
$items        = (is_array($data) && isset($data['items']) && is_array($data['items'])) ? $data['items'] : [];
$shipping_key = (is_array($data) && isset($data['shipping'])) ? (string) $data['shipping'] : '';
$payment_key  = (is_array($data) && isset($data['payment'])) ? strtolower((string) $data['payment']) : 'qris';

if (count($items) === 0) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty.']);
    exit;
}

if (!isset($SHIPPING_OPTIONS[$shipping_key])) {
    echo json_encode(['success' => false, 'message' => 'Please choose a valid shipping method.']);
    exit;
}
if (!isset($PAYMENT_OPTIONS[$payment_key])) {
    echo json_encode(['success' => false, 'message' => 'Please choose a valid payment method.']);
    exit;
}

$ongkir_tipe  = $SHIPPING_OPTIONS[$shipping_key]['label'];
$ongkir_biaya = (float) $SHIPPING_OPTIONS[$shipping_key]['cost'];
$ongkir_menit = (int) $SHIPPING_OPTIONS[$shipping_key]['menit'];
$pay_opt      = $PAYMENT_OPTIONS[$payment_key];

mysqli_begin_transaction($conn);

try {
    $total_harga = 0;
    $total_item  = 0;
    $resolved    = [];

    foreach ($items as $it) {
        $pid = (int) ($it['id'] ?? 0);
        $qty = max(1, (int) ($it['qty'] ?? 1));
        if ($pid <= 0) { continue; }

        $q = mysqli_query($conn, "SELECT id, nama_produk, harga, stok, gambar FROM products WHERE id = $pid FOR UPDATE");
        $prod = $q ? mysqli_fetch_assoc($q) : null;
        if (!$prod) {
            throw new Exception('A product in your cart no longer exists.');
        }
        if ((int) $prod['stok'] < $qty) {
            throw new Exception('Insufficient stock for "' . $prod['nama_produk'] . '". Only ' . (int) $prod['stok'] . ' left.');
        }

        $total_harga += $prod['harga'] * $qty;
        $total_item  += $qty;
        $resolved[] = [
            'id'     => (int) $prod['id'],
            'nama'   => $prod['nama_produk'],
            'harga'  => $prod['harga'],
            'gambar' => $prod['gambar'],
            'qty'    => $qty,
        ];
    }

    if (count($resolved) === 0) {
        throw new Exception('No valid items to check out.');
    }

    $grand_total = $total_harga + $ongkir_biaya;

    // Determine payment status & deadline
    $status_bayar = ($pay_opt['type'] === 'cod') ? 'cod' : 'unpaid';
    $bayar_batas  = ($pay_opt['window'] > 0)
        ? "'" . date('Y-m-d H:i:s', time() + ($pay_opt['window'] * 60)) . "'"
        : "NULL";
    $pay_token    = bin2hex(random_bytes(12));

    $th = mysqli_real_escape_string($conn, (string) $grand_total);
    $ti = (int) $total_item;
    $ot = mysqli_real_escape_string($conn, $ongkir_tipe);
    $ob = mysqli_real_escape_string($conn, (string) $ongkir_biaya);
    $om = (int) $ongkir_menit;
    $mb = mysqli_real_escape_string($conn, $payment_key);

    mysqli_query($conn, "INSERT INTO transactions (user_id, total_harga, total_item, ongkir_tipe, ongkir_biaya, ongkir_menit, status, metode_bayar, status_bayar, bayar_batas, pay_token)
                         VALUES ($user_id, '$th', $ti, '$ot', '$ob', $om, 'pending', '$mb', '$status_bayar', $bayar_batas, '$pay_token')");
    $trx_id = mysqli_insert_id($conn);

    // Generate deterministic VA number if BCA / Mandiri
    if ($pay_opt['type'] === 'va') {
        $va_num = mysqli_real_escape_string($conn, build_va_number($pay_opt['prefix'], $trx_id));
        mysqli_query($conn, "UPDATE transactions SET va_number = '$va_num' WHERE id = $trx_id");
    }

    foreach ($resolved as $r) {
        $pid    = (int) $r['id'];
        $nama   = mysqli_real_escape_string($conn, $r['nama']);
        $harga  = mysqli_real_escape_string($conn, (string) $r['harga']);
        $gambar = mysqli_real_escape_string($conn, (string) $r['gambar']);
        $qty    = (int) $r['qty'];

        mysqli_query($conn, "INSERT INTO transaction_items (transaction_id, product_id, nama_produk, harga, qty, gambar) VALUES ($trx_id, $pid, '$nama', '$harga', $qty, '$gambar')");
        mysqli_query($conn, "UPDATE products SET stok = stok - $qty WHERE id = $pid");
    }

    mysqli_commit($conn);

    echo json_encode([
        'success'        => true,
        'message'        => 'Order placed successfully.',
        'transaction_id' => $trx_id,
        'total'          => (float) $grand_total,
        'redirect_url'   => 'order.php?id=' . $trx_id,
    ]);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}