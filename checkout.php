<?php
/**
 * CHECKOUT ENDPOINT (JSON)
 * - Requires a logged-in user.
 * - Receives { items: [{id, qty}, ...] }.
 * - Validates stock, reduces product stock, records a transaction + its items.
 * Returns JSON: { success, message, transaction_id, total }.
 */
session_start();
require 'koneksi.php';
require 'shipping_options.php';
header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be signed in to check out.']);
    exit;
}
$user_id = (int) $_SESSION['user_id'];

// Read JSON body
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$items = (is_array($data) && isset($data['items']) && is_array($data['items'])) ? $data['items'] : [];
$shipping_key = (is_array($data) && isset($data['shipping'])) ? (string) $data['shipping'] : '';

if (count($items) === 0) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty.']);
    exit;
}

// Validate shipping option against the server-side list (never trust client cost)
if (!isset($SHIPPING_OPTIONS[$shipping_key])) {
    echo json_encode(['success' => false, 'message' => 'Please choose a valid shipping method.']);
    exit;
}
$ongkir_tipe  = $SHIPPING_OPTIONS[$shipping_key]['label'];
$ongkir_biaya = (float) $SHIPPING_OPTIONS[$shipping_key]['cost'];
$ongkir_menit = (int) $SHIPPING_OPTIONS[$shipping_key]['menit'];

mysqli_begin_transaction($conn);

try {
    $total_harga = 0;
    $total_item  = 0;
    $resolved = []; // [{id, nama, harga, gambar, qty}]

    foreach ($items as $it) {
        $pid = (int) ($it['id'] ?? 0);
        $qty = max(1, (int) ($it['qty'] ?? 1));
        if ($pid <= 0) { continue; }

        // Lock the row to prevent overselling under concurrency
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

    // Grand total = items subtotal + shipping
    $grand_total = $total_harga + $ongkir_biaya;

    // Create transaction header (total_harga stores grand total incl. shipping)
    $th = mysqli_real_escape_string($conn, (string) $grand_total);
    $ti = (int) $total_item;
    $ot = mysqli_real_escape_string($conn, $ongkir_tipe);
    $ob = mysqli_real_escape_string($conn, (string) $ongkir_biaya);
    $om = (int) $ongkir_menit;
    mysqli_query($conn, "INSERT INTO transactions (user_id, total_harga, total_item, ongkir_tipe, ongkir_biaya, ongkir_menit, status) VALUES ($user_id, '$th', $ti, '$ot', '$ob', $om, 'pending')");
    $trx_id = mysqli_insert_id($conn);

    // Insert items and decrement stock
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
    ]);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
