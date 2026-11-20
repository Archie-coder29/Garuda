<?php
/**
 * Admin stats JSON endpoint for the real-time overview chart.
 * Returns status counts, today's revenue, and a 7-day sales series.
 * Admin-only.
 */
session_start();
require '../koneksi.php';
require '../order_status.php';
header('Content-Type: application/json');

// Admin guard
if (!isset($_SESSION['user_id'])) { echo json_encode(['error' => 'unauthorized']); exit; }
$uid = (int) $_SESSION['user_id'];
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT role FROM users WHERE id = $uid"));
if (!$u || strtolower($u['role']) !== 'admin') { echo json_encode(['error' => 'forbidden']); exit; }

// Make statuses current
refresh_all_order_statuses($conn);

// Status counts
$counts = ['pending' => 0, 'on_going' => 0, 'completed' => 0, 'retur' => 0];
$cq = mysqli_query($conn, "SELECT status, COUNT(*) c FROM transactions GROUP BY status");
if ($cq) { while ($r = mysqli_fetch_assoc($cq)) { if (isset($counts[$r['status']])) { $counts[$r['status']] = (int) $r['c']; } } }

// Totals
$total_orders = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM transactions"))['c'];
$today_rev = (float) (mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_harga),0) s FROM transactions WHERE DATE(tanggal_transaksi)=CURDATE()"))['s']);
$month_rev = (float) (mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_harga),0) s FROM transactions WHERE MONTH(tanggal_transaksi)=MONTH(CURDATE()) AND YEAR(tanggal_transaksi)=YEAR(CURDATE())"))['s']);

// 7-day sales series (oldest -> newest)
$labels = []; $sales = []; $ordersSeries = [];
for ($i = 6; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-$i day"));
    $labels[] = date('D', strtotime($day));
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total_harga),0) s, COUNT(*) c FROM transactions WHERE DATE(tanggal_transaksi)='$day'"));
    $sales[] = (float) $row['s'];
    $ordersSeries[] = (int) $row['c'];
}

echo json_encode([
    'counts'       => $counts,
    'total_orders' => $total_orders,
    'today_rev'    => $today_rev,
    'month_rev'    => $month_rev,
    'labels'       => $labels,
    'sales'        => $sales,
    'orders'       => $ordersSeries,
    'server_time'  => date('H:i:s'),
]);
