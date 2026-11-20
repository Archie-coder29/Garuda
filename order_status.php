<?php
/**
 * Order status helper.
 * Statuses: pending -> on_going -> completed, plus retur (user-initiated, terminal).
 *
 * Status is derived from REAL elapsed time since the order was placed, using the
 * shipping duration (ongkir_menit) chosen at checkout:
 *   - first 20% of the duration  => pending   (order confirmation window)
 *   - up to 100% of the duration => on_going  (in delivery)
 *   - after the duration elapses => completed
 * 'retur' is never auto-changed.
 *
 * compute_order_status() returns the up-to-date status and (if it changed and is not
 * retur) persists it back to the DB so admin counts reflect reality.
 */

function order_status_meta($status) {
    switch ($status) {
        case 'pending':   return ['label' => 'Pending',   'color' => 'bg-[#E0A96D]/20 text-[#C07D30]', 'icon' => 'schedule'];
        case 'on_going':  return ['label' => 'On Going',  'color' => 'bg-secondary-container/60 text-on-secondary-container', 'icon' => 'local_shipping'];
        case 'completed': return ['label' => 'Completed', 'color' => 'bg-[#4E9F3D]/12 text-[#4E9F3D]', 'icon' => 'check_circle'];
        case 'retur':     return ['label' => 'Returned',  'color' => 'bg-error-container text-on-error-container', 'icon' => 'undo'];
        default:          return ['label' => ucfirst($status), 'color' => 'bg-surface-container text-on-surface-variant', 'icon' => 'help'];
    }
}

/**
 * Given a transaction row (array), return its current status, updating the DB if needed.
 * $row must include: id, status, tanggal_transaksi, ongkir_menit.
 */
function compute_order_status($conn, $row) {
    $current = $row['status'];
    if ($current === 'retur') {
        return 'retur'; // terminal
    }

    // Compute elapsed seconds in the DB to avoid PHP/MySQL timezone mismatches.
    $id = (int) $row['id'];
    $er = mysqli_fetch_assoc(mysqli_query($conn, "SELECT TIMESTAMPDIFF(SECOND, tanggal_transaksi, NOW()) AS e FROM transactions WHERE id = $id"));
    $elapsed = $er ? max(0, (int) $er['e']) : 0; // seconds
    $menit   = max(1, (int) $row['ongkir_menit']);
    $durationSec = $menit * 60;
    $pendingSec  = (int) ceil($durationSec * 0.2); // 20% window for "pending"

    if ($elapsed >= $durationSec) {
        $new = 'completed';
    } elseif ($elapsed >= $pendingSec) {
        $new = 'on_going';
    } else {
        $new = 'pending';
    }

    if ($new !== $current) {
        $id = (int) $row['id'];
        $ns = mysqli_real_escape_string($conn, $new);
        mysqli_query($conn, "UPDATE transactions SET status = '$ns' WHERE id = $id AND status <> 'retur'");
    }
    return $new;
}

/**
 * Recompute+persist statuses for all non-retur, non-completed orders.
 * Call before reading dashboard counts so "pending" reflects real time.
 */
function refresh_all_order_statuses($conn) {
    $q = mysqli_query($conn, "SELECT id, status, tanggal_transaksi, ongkir_menit FROM transactions WHERE status NOT IN ('completed','retur')");
    if ($q) {
        while ($r = mysqli_fetch_assoc($q)) {
            compute_order_status($conn, $r);
        }
    }
}
