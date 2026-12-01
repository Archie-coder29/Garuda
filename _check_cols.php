<?php
require 'koneksi.php';
$out = [];
$r = mysqli_query($conn, "SHOW COLUMNS FROM transactions");
while ($c = mysqli_fetch_assoc($r)) { $out[] = $c['Field'] . ' ' . $c['Type'] . ' default=' . var_export($c['Default'], true); }
file_put_contents(__DIR__ . '/_cols.txt', implode("\n", $out));
