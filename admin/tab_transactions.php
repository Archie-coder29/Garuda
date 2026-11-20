<?php
/**
 * TRANSACTIONS TAB (PARTIAL) — included by admin/admin.php
 * Expected from parent scope: $conn, $total_sales, $total_items
 * order_status.php is already required by admin.php (statuses refreshed before render).
 */
$pending_count = (int) mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM transactions WHERE status='pending'"))['c'];
?>
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-xl">
    <div class="flex flex-col max-w-2xl">
        <div class="flex items-center gap-space-xs text-primary font-label-md text-label-md uppercase tracking-wider mb-space-xs">
            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
            <span>Cashbook & Logistics</span>
        </div>
        <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold">
            Transactions & Sales List
        </h1>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1">
            Complete history of customer orders, payment gateway statuses, and courier tracking.
        </p>
    </div>
</div>

<!-- Quick Financial KPI Strip -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg mb-space-xl">
    <div class="bg-surface-container-lowest rounded-DEFAULT p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.03)] flex items-center justify-between relative overflow-hidden group hover:translate-y-[-2px] transition-all duration-300">
        <div class="flex flex-col">
            <div class="flex items-center gap-space-xs mb-space-xs">
                <span class="w-2 h-2 rounded-full bg-primary"></span>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Revenue This Month</span>
            </div>
            <span class="font-headline-lg text-headline-lg text-on-surface font-semibold tracking-tight">Rp <?= number_format($total_sales, 0, ',', '.') ?></span>
        </div>
        <div class="w-14 h-14 rounded-full bg-surface-container-low flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
            <span class="material-symbols-outlined text-[28px]">account_balance_wallet</span>
        </div>
    </div>
    <div class="bg-surface-container-lowest rounded-DEFAULT p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.03)] flex items-center justify-between relative overflow-hidden group hover:translate-y-[-2px] transition-all duration-300">
        <div class="flex flex-col">
            <div class="flex items-center gap-space-xs mb-space-xs">
                <span class="w-2 h-2 rounded-full bg-[#4E9F3D]"></span>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Successful Items Sold</span>
            </div>
            <div class="flex items-baseline gap-space-xs">
                <span class="font-headline-lg text-headline-lg text-on-surface font-semibold tracking-tight"><?= $total_items ?></span>
            </div>
        </div>
        <div class="w-14 h-14 rounded-full bg-[#4E9F3D]/10 flex items-center justify-center text-[#4E9F3D] group-hover:scale-110 transition-transform">
            <span class="material-symbols-outlined text-[28px]">check_circle</span>
        </div>
    </div>
    <div class="bg-surface-container-lowest rounded-DEFAULT p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.03)] flex items-center justify-between relative overflow-hidden group hover:translate-y-[-2px] transition-all duration-300">
        <div class="flex flex-col">
            <div class="flex items-center gap-space-xs mb-space-xs">
                <span class="w-2 h-2 rounded-full bg-secondary"></span>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pending Orders</span>
            </div>
            <span class="font-headline-lg text-headline-lg text-on-surface font-semibold tracking-tight"><?= $pending_count ?> Orders</span>
        </div>
        <div class="w-14 h-14 rounded-full bg-secondary-container/40 flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
            <span class="material-symbols-outlined text-[28px]">pending_actions</span>
        </div>
    </div>
</div>

<!-- Transactions Data Table -->
<div class="w-full bg-surface-container-lowest rounded-[20px] shadow-[0_10px_30px_rgba(0,0,0,0.04)] overflow-hidden">
    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low/70 text-on-surface-variant font-label-sm text-label-sm uppercase tracking-wider">
                    <th class="py-3.5 px-space-lg font-semibold">Invoice / Ref</th>
                    <th class="py-3.5 px-space-md font-semibold">Order Time</th>
                    <th class="py-3.5 px-space-md font-semibold">Customer</th>
                    <th class="py-3.5 px-space-md font-semibold">Items</th>
                    <th class="py-3.5 px-space-md font-semibold">Total Paid</th>
                    <th class="py-3.5 px-space-md font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container/60 font-body-md text-body-md text-on-surface">
                <?php 
                // Penambahan Fallback Query untuk mencegah Crash (Buffering Putih)
                $transaksi = mysqli_query($conn, "SELECT t.*, u.nama_lengkap FROM transactions t LEFT JOIN users u ON t.user_id = u.id ORDER BY t.tanggal_transaksi DESC");
                
                if (!$transaksi) {
                    $transaksi = mysqli_query($conn, "SELECT t.*, u.nama_lengkap FROM transactions t LEFT JOIN users u ON t.id_user = u.id ORDER BY t.tanggal_transaksi DESC");
                }

                if (!$transaksi) {
                    echo "<tr><td colspan='6' class='py-4 text-center text-error'>Failed to load the transactions query. Make sure the 'transactions' table has the correct user id column. Error details: " . mysqli_error($conn) . "</td></tr>";
                } else {
                    while($row = mysqli_fetch_assoc($transaksi)): 
                        $nama = isset($row['nama_lengkap']) && $row['nama_lengkap'] ? $row['nama_lengkap'] : 'Guest';
                        $name_parts = explode(' ', $nama);
                        $initials = strtoupper(substr($name_parts[0], 0, 1) . (isset($name_parts[1]) ? substr($name_parts[1], 0, 1) : ''));
                ?>
                <tr class="hover:bg-surface-container-low/40 transition-colors group">
                    <td class="py-4 px-space-lg font-label-md text-label-md">
                        <div class="flex items-center gap-space-xs">
                            <span class="font-bold text-primary">#TRX-<?= sprintf("%04d", $row['id']) ?></span>
                        </div>
                    </td>
                    <td class="py-4 px-space-md whitespace-nowrap">
                        <span class="font-body-sm text-body-sm text-on-surface font-medium block"><?= date('d M Y', strtotime($row['tanggal_transaksi'])) ?></span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant"><?= date('H:i', strtotime($row['tanggal_transaksi'])) ?> WIB</span>
                    </td>
                    <td class="py-4 px-space-md">
                        <div class="flex items-center gap-space-xs">
                            <div class="w-7 h-7 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed font-bold text-[11px]"><?= $initials ?></div>
                            <div class="min-w-0">
                                <span class="font-label-lg text-label-lg text-on-surface font-semibold block truncate"><?= $nama ?></span>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-space-md">
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                            <span class="font-semibold text-primary"><?= isset($row['total_item']) ? $row['total_item'] : 0 ?>x</span>
                            <span>Items</span>
                        </div>
                    </td>
                    <td class="py-4 px-space-md whitespace-nowrap font-label-lg text-label-lg font-bold text-on-surface">
                        Rp <?= number_format(isset($row['total_harga']) ? $row['total_harga'] : 0, 0, ',', '.') ?>
                    </td>
                    <td class="py-4 px-space-md whitespace-nowrap">
                        <?php $smeta = order_status_meta(isset($row['status']) ? $row['status'] : 'pending'); ?>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full <?= $smeta['color'] ?> font-label-sm text-label-sm font-semibold">
                            <span class="material-symbols-outlined text-[14px]"><?= $smeta['icon'] ?></span> <?= $smeta['label'] ?>
                        </span>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
