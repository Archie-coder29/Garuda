<?php
session_start();
require 'koneksi.php';
require 'payment_options.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}
ensure_payment_schema($conn);

$user_id = (int) $_SESSION['user_id'];
$data    = json_decode(file_get_contents('php://input'), true);
$trx_id  = (int) ($data['transaction_id'] ?? 0);
$token   = mysqli_real_escape_string($conn, (string) ($data['token'] ?? ''));

$q = mysqli_query($conn, "SELECT id, status_bayar, pay_token FROM transactions WHERE id = $trx_id AND user_id = $user_id");
$row = $q ? mysqli_fetch_assoc($q) : null;

if (!$row) {
    echo json_encode(['success' => false, 'message' => 'Order not found.']);
    exit;
}

if ($row['status_bayar'] === 'paid') {
    echo json_encode(['success' => true, 'message' => 'Already paid.']);
    exit;
}

if ($row['status_bayar'] !== 'unpaid') {
    echo json_encode(['success' => false, 'message' => 'This order cannot be paid anymore.']);
    exit;
}

mysqli_query($conn, "UPDATE transactions SET status_bayar = 'paid', paid_at = NOW() WHERE id = $trx_id AND user_id = $user_id");

echo json_encode(['success' => true, 'message' => 'Payment verified!']);