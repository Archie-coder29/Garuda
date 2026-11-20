<?php
/**
 * Shared shipping (ongkir) options.
 * Single source of truth used by payment.php (display) and checkout.php (validation).
 * key => [label, cost, eta (human), menit (minutes until "completed" for the real-time demo)]
 *
 * NOTE: 'menit' drives the automatic status progression. To make the status changes
 * observable in real time during a demo, these are small (minutes), not real days.
 */
$SHIPPING_OPTIONS = [
    'regular' => ['label' => 'Regular (JNE / SiCepat)', 'cost' => 20000, 'eta' => '3-5 days',       'menit' => 10],
    'cargo'   => ['label' => 'Cargo (bulk)',            'cost' => 15000, 'eta' => '5-7 days',       'menit' => 15],
    'express' => ['label' => 'Express (next day)',      'cost' => 40000, 'eta' => '1-2 days',       'menit' => 5],
    'instant' => ['label' => 'Instant (same day)',      'cost' => 60000, 'eta' => 'Few hours',      'menit' => 2],
    'pickup'  => ['label' => 'Store Pickup',            'cost' => 0,     'eta' => 'Pick up yourself','menit' => 1],
];
