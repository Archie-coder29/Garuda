<?php
/**
 * Payment methods (single source of truth for payment.php, checkout.php, order.php).
 * This is a DEMO store: no real money moves. "Paying" is simulated, but the flow
 * (QR code, virtual account number, payment deadline, COD) mirrors a real checkout.
 *
 * type: 'qr' (QRIS) | 'va' (bank virtual account) | 'cod' (cash on delivery)
 * window: minutes the customer has to pay before the order is cancelled (0 = none)
 */
$PAYMENT_OPTIONS = [
    'qris'    => ['label' => 'QRIS',                    'short' => 'QRIS',    'type' => 'qr',  'icon' => 'qr_code_2',     'window' => 15, 'prefix' => ''],
    'bca'     => ['label' => 'BCA Virtual Account',     'short' => 'BCA',     'type' => 'va',  'icon' => 'account_balance', 'window' => 60, 'prefix' => '39358'],
    'mandiri' => ['label' => 'Mandiri Virtual Account', 'short' => 'Mandiri', 'type' => 'va',  'icon' => 'account_balance', 'window' => 60, 'prefix' => '88908'],
    'cod'     => ['label' => 'Cash on Delivery (COD)',  'short' => 'COD',     'type' => 'cod', 'icon' => 'local_atm',     'window' => 0,  'prefix' => ''],
];

/**
 * Add the payment columns to `transactions` if they are missing.
 * Safe to call on every request (runs once per request, checks before altering),
 * so a fresh database import (e.g. on InfinityFree) upgrades itself automatically.
 */
function ensure_payment_schema($conn) {
    static $done = false;
    if ($done) { return; }
    $done = true;

    $cols = [
        'metode_bayar' => "VARCHAR(20) DEFAULT NULL",
        'status_bayar' => "VARCHAR(20) NOT NULL DEFAULT 'paid'", // existing orders count as paid
        'va_number'    => "VARCHAR(30) DEFAULT NULL",
        'bayar_batas'  => "DATETIME DEFAULT NULL",
        'paid_at'      => "TIMESTAMP NULL DEFAULT NULL",
        'pay_token'    => "VARCHAR(40) DEFAULT NULL",
    ];
    foreach ($cols as $name => $definition) {
        $r = mysqli_query($conn, "SHOW COLUMNS FROM transactions LIKE '$name'");
        if ($r && mysqli_num_rows($r) === 0) {
            mysqli_query($conn, "ALTER TABLE transactions ADD COLUMN $name $definition");
        }
    }
}

/** Metadata for the payment-status badge (paid / unpaid / cod / expired). */
function payment_status_meta($status_bayar) {
    switch ($status_bayar) {
        case 'paid':    return ['label' => 'Paid',             'color' => 'bg-[#4E9F3D]/12 text-[#4E9F3D]',                  'icon' => 'verified'];
        case 'unpaid':  return ['label' => 'Awaiting Payment', 'color' => 'bg-[#E0A96D]/20 text-[#C07D30]',                  'icon' => 'hourglass_top'];
        case 'cod':     return ['label' => 'Pay on Delivery',  'color' => 'bg-secondary-container/60 text-on-secondary-container', 'icon' => 'local_atm'];
        case 'expired': return ['label' => 'Payment Expired',  'color' => 'bg-error-container text-on-error-container',      'icon' => 'timer_off'];
        default:        return ['label' => ucfirst($status_bayar), 'color' => 'bg-surface-container text-on-surface-variant', 'icon' => 'help'];
    }
}

/**
 * Deterministic virtual-account number for a transaction: bank prefix + zero-padded invoice id.
 * Same invoice always yields the same VA number, so it can be regenerated without storage if needed.
 */
function build_va_number($prefix, $trx_id) {
    return $prefix . str_pad((string) $trx_id, 10, '0', STR_PAD_LEFT);
}
