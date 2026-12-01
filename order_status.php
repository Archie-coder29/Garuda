<?php
/**
 * Order status helper.
 * Order statuses: pending -> on_going -> completed, plus retur (user-initiated, terminal)
 * and cancelled (payment deadline passed, terminal).
 *
 * Delivery progress is derived from REAL elapsed time using the shipping duration
 * (ongkir_menit) chosen at checkout:
 *   - first 20% of the duration  => pending   (order confirmation window)
 *   - up to 100% of the duration => on_going  (in delivery)
 *   - after the duration elapses => completed
 *
 * Payment affects this:
 *   - An UNPAID order (QRIS / bank VA) stays 'pending' and the delivery clock does not start.
 *   - The clock starts at paid_at (or at order time for COD / legacy orders).
 *   - If the payment deadline passes while unpaid, the order is cancelled and stock restored.
 */
require_once __DIR__ . '/payment_options.php';

function order_status_meta($status) {
    switch ($status) {
        case 'pending':   return ['label' => 'Pending',   'color' => 'bg-[#E0A96D]/20 text-[#C07D30]', 'icon' => 'schedule'];
        case 'on_going':  return ['label' => 'On Going',  'color' => 'bg-secondary-container/60 text-on-secondary-container', 'icon' => 'local_shipping'];
        case 'completed': return ['label' => 'Completed', 'color' => 'bg-[#4E9F3D]/12 text-[#4E9F3D]', 'icon' => 'check_circle'];
        case 'retur':     return ['label' => 'Returned',  'color' => 'bg-error-container text-on-error-container', 'icon' => 'undo'];
        case 'cancelled': return ['label' => 'Cancelled', 'color' => 'bg-error-container text-on-error-container', 'icon' => 'cancel'];
        default:          return ['label' => ucfirst($status), 'color' => 'bg-surface-container text-on-surface-variant', 'icon' => 'help'];
    }
}

/**
 * Cancel an unpaid order whose payment deadline has passed and put its stock back.
 * Idempotent: the UPDATE only matches while the order is still 'unpaid', so stock is
 * restored exactly once even if several requests notice the expiry at the same time.
 */
function expire_unpaid_order($conn, $id) {
    $id = (int) $id;
    mysqli_query($conn, "UPDATE transactions SET status = 'cancelled', status_bayar = 'expired'
                         WHERE id = $id AND status_bayar = 'unpaid' AND bayar_batas IS NOT NULL AND bayar_batas < NOW()");
    if (mysqli_affected_rows($conn) > 0) {
        $items = mysqli_query($conn, "SELECT product_id, qty FROM transaction_items WHERE transaction_id = $id");
        if ($items) {
            while ($it = mysqli_fetch_assoc($items)) {
                $pid = (int) $it['product_id'];
                $qty = (int) $it['qty'];
                mysqli_query($conn, "UPDATE products SET stok = stok + $qty WHERE id = $pid");
            }
        }
        return true;
    }
    return false;
}

/** Mark an unpaid, not-yet-expired order as paid and start its delivery clock. */
function mark_order_paid($conn, $id) {
    $id = (int) $id;
    mysqli_query($conn, "UPDATE transactions SET status_bayar = 'paid', paid_at = NOW()
                         WHERE id = $id AND status_bayar = 'unpaid' AND (bayar_batas IS NULL OR bayar_batas >= NOW())");
    return mysqli_affected_rows($conn) > 0;
}

/**
 * Given a transaction row (array), return its current status, updating the DB if needed.
 * $row must include: id, status, ongkir_menit.
 */
function compute_order_status($conn, $row) {
    ensure_payment_schema($conn);

    $current = $row['status'];
    if ($current === 'retur' || $current === 'cancelled') {
        return $current; // terminal
    }

    $id = (int) $row['id'];

    // Expire first, so an unpaid order past its deadline is cancelled before anything else.
    if (expire_unpaid_order($conn, $id)) {
        return 'cancelled';
    }

    // All time math happens inside MySQL to avoid PHP/MySQL timezone mismatches.
    $er = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT status_bayar, TIMESTAMPDIFF(SECOND, COALESCE(paid_at, tanggal_transaksi), NOW()) AS e
         FROM transactions WHERE id = $id"));
    if (!$er) { return $current; }

    if ($er['status_bayar'] === 'unpaid') {
        $new = 'pending'; // waiting for payment: delivery has not started
    } else {
        $elapsed     = max(0, (int) $er['e']);
        $durationSec = max(1, (int) $row['ongkir_menit']) * 60;
        $pendingSec  = (int) ceil($durationSec * 0.2); // 20% window for "pending"

        if ($elapsed >= $durationSec)      { $new = 'completed'; }
        elseif ($elapsed >= $pendingSec)   { $new = 'on_going'; }
        else                               { $new = 'pending'; }
    }

    if ($new !== $current) {
        $ns = mysqli_real_escape_string($conn, $new);
        mysqli_query($conn, "UPDATE transactions SET status = '$ns' WHERE id = $id AND status NOT IN ('retur','cancelled')");
    }
    return $new;
}

/**
 * Recompute+persist statuses for all orders that can still change.
 * Call before reading dashboard counts so they reflect real time.
 */
function refresh_all_order_statuses($conn) {
    ensure_payment_schema($conn);
    $q = mysqli_query($conn, "SELECT id, status, tanggal_transaksi, ongkir_menit FROM transactions WHERE status NOT IN ('completed','retur','cancelled')");
    if ($q) {
        while ($r = mysqli_fetch_assoc($q)) {
            compute_order_status($conn, $r);
        }
    }
}
