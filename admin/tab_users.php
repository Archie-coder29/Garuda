<?php
/**
 * USERS TAB (PARTIAL) — included by admin/admin.php
 * Expected from parent scope: $conn
 */
?>
<!-- Header & Quick Metrics -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg mb-space-sm">
    <div class="flex flex-col gap-space-xs max-w-2xl">
        <div class="flex items-center gap-space-xs">
            <span class="font-label-sm text-label-sm text-primary tracking-widest uppercase">Customers & Access Rights</span>
            <span class="w-1.5 h-1.5 rounded-full bg-primary/40"></span>
            <span class="font-label-sm text-label-sm text-on-surface-variant">Integrated Database</span>
        </div>
        <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight font-semibold">Manage Users</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">List of registered customers, shopping history, and access rights management for Garuda Toys.</p>
    </div>
    <!-- Top Mini Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-sm w-full lg:w-auto">
        <div class="flex items-center gap-space-md bg-surface-container-lowest px-space-md py-space-sm rounded-[20px] shadow-[0_10px_30px_rgba(0,0,0,0.03)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.06)] transition-all">
            <div class="w-10 h-10 rounded-full bg-secondary-container/40 flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined text-[20px]">group</span>
            </div>
            <div class="flex flex-col">
                <?php $usr_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users WHERE role='customer'")); ?>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Total Members</span>
                <span class="font-headline-sm text-headline-sm text-on-surface font-semibold tracking-tight"><?= $usr_count ?> <span class="font-label-md text-label-md font-normal text-on-surface-variant">Accounts</span></span>
            </div>
        </div>
        <div class="flex items-center gap-space-md bg-surface-container-lowest px-space-md py-space-sm rounded-[20px] shadow-[0_10px_30px_rgba(0,0,0,0.03)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.06)] transition-all">
            <div class="w-10 h-10 rounded-full bg-[rgba(78,159,61,0.14)] flex items-center justify-center text-[#4E9F3D]">
                <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
            </div>
            <div class="flex flex-col">
                <span class="font-label-sm text-label-sm text-on-surface-variant">Active Shoppers</span>
                <span class="font-headline-sm text-headline-sm text-on-surface font-semibold tracking-tight">81% <span class="font-label-md text-label-md font-normal text-[#4E9F3D]">Ratio</span></span>
            </div>
        </div>
        <div class="flex items-center gap-space-md bg-surface-container-lowest px-space-md py-space-sm rounded-[20px] shadow-[0_10px_30px_rgba(0,0,0,0.03)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.06)] transition-all">
            <div class="w-10 h-10 rounded-full bg-primary-container/30 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[20px]">person_add</span>
            </div>
            <div class="flex flex-col">
                <span class="font-label-sm text-label-sm text-on-surface-variant">This Month</span>
                <span class="font-headline-sm text-headline-sm text-primary font-semibold tracking-tight">+<?= min(15, $usr_count) ?> <span class="font-label-md text-label-md font-normal text-on-surface-variant">Members</span></span>
            </div>
        </div>
    </div>
</div>

<!-- Filter & Action Controls -->
<div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-space-md bg-surface-container-lowest p-space-md rounded-[20px] shadow-[0_10px_30px_rgba(0,0,0,0.03)] mt-4">
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm flex-1 max-w-3xl">
        <div class="relative flex-1">
            <span class="material-symbols-outlined absolute left-space-md top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
            <input class="w-full h-11 pl-11 pr-space-md rounded-full bg-surface-container-low text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-primary-container/60 transition-all" id="searchInput" placeholder="Search by Name, Email, ID..." type="text"/>
        </div>
    </div>
    <div class="flex items-center gap-space-sm justify-end">
        <button class="flex items-center gap-space-xs px-space-md py-2.5 rounded-full bg-surface-container-low text-secondary font-label-lg text-label-lg hover:bg-surface-container transition-all" type="button">
            <span class="material-symbols-outlined text-[18px]">file_download</span><span>Export CSV</span>
        </button>
    </div>
</div>

<!-- Users Data Table -->
<div class="bg-surface-container-lowest rounded-[20px] shadow-[0_10px_30px_rgba(0,0,0,0.03)] overflow-hidden mt-4">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low/70">
                    <th class="py-3.5 pl-space-lg pr-space-sm font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Customer ID</th>
                    <th class="py-3.5 px-space-md font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Customer Profile</th>
                    <th class="py-3.5 px-space-md font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Contact & Email</th>
                    <th class="py-3.5 px-space-md font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Location</th>
                    <th class="py-3.5 px-space-md font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Total Spent</th>
                    <th class="py-3.5 pr-space-lg pl-space-md text-right font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container-low font-body-md text-body-md text-on-surface">
                <?php 
                $users = mysqli_query($conn, "SELECT * FROM users WHERE role = 'customer' ORDER BY id DESC");
                if($users):
                    while($row = mysqli_fetch_assoc($users)): 
                        $name_parts = explode(' ', $row['nama_lengkap']);
                        $initials = strtoupper(substr($name_parts[0], 0, 1) . (isset($name_parts[1]) ? substr($name_parts[1], 0, 1) : ''));
                        
                        $uid = $row['id'];
                        $trx_query = mysqli_query($conn, "SELECT SUM(total_harga) as spent, COUNT(id) as orders FROM transactions WHERE user_id = '$uid'");
                        if(!$trx_query) { // fallback
                            $trx_query = mysqli_query($conn, "SELECT SUM(total_harga) as spent, COUNT(id) as orders FROM transactions WHERE id_user = '$uid'");
                        }
                        $trx_data = $trx_query ? mysqli_fetch_assoc($trx_query) : ['spent' => 0, 'orders' => 0];
                        $total_spent = $trx_data['spent'] ? $trx_data['spent'] : 0;
                        $order_count = $trx_data['orders'] ? $trx_data['orders'] : 0;
                        
                        $tier = 'Regular'; $tier_color = 'text-outline'; $tier_icon = 'person';
                        if($total_spent > 5000000) { $tier = 'Gold Member'; $tier_color = 'text-[#C07D30]'; $tier_icon = 'stars'; }
                        elseif($total_spent > 1000000) { $tier = 'Silver Member'; $tier_color = 'text-secondary'; $tier_icon = 'shield'; }
                ?>
                <tr class="hover:bg-surface-container-low/40 transition-colors group">
                    <td class="py-space-md pl-space-lg pr-space-sm whitespace-nowrap">
                        <span class="font-label-md text-label-md font-semibold text-primary bg-primary-container/20 px-2.5 py-1 rounded-full">#CUST-<?= sprintf("%04d", $row['id']) ?></span>
                    </td>
                    <td class="py-space-md px-space-md whitespace-nowrap">
                        <div class="flex items-center gap-space-sm">
                            <div class="relative">
                                <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-on-primary-fixed font-bold shadow-sm">
                                    <?= $initials ?>
                                </div>
                                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-[#4E9F3D] ring-2 ring-white"></span>
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-label-lg text-label-lg font-semibold text-on-surface group-hover:text-primary transition-colors"><?= $row['nama_lengkap'] ?></span>
                                <span class="font-label-sm text-label-sm <?= $tier_color ?> font-medium flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]"><?= $tier_icon ?></span> <?= $tier ?>
                                </span>
                            </div>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md whitespace-nowrap">
                        <div class="flex flex-col">
                            <span class="text-on-surface font-medium"><?= $row['email'] ?></span>
                            <span class="font-label-sm text-label-sm text-outline"><?= $row['no_telepon'] ?></span>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md whitespace-nowrap">
                        <div class="flex items-center gap-1 text-on-surface">
                            <span class="material-symbols-outlined text-[16px] text-outline">location_on</span>
                            <span>Indonesia</span>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md whitespace-nowrap">
                        <div class="flex flex-col">
                            <span class="font-semibold text-on-surface">Rp <?= number_format($total_spent, 0, ',', '.') ?></span>
                            <span class="font-label-sm text-label-sm <?= $order_count > 0 ? 'text-[#4E9F3D]' : 'text-on-surface-variant' ?>"><?= $order_count ?> Successful Orders</span>
                        </div>
                    </td>
                    <td class="py-space-md pr-space-lg pl-space-md whitespace-nowrap text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <button class="w-9 h-9 rounded-full bg-surface-container-low hover:bg-error-container text-error hover:text-on-error-container flex items-center justify-center transition-all hover:scale-105" onclick="openCascadeWarning(<?= $row['id'] ?>, '<?= addslashes($row['nama_lengkap']) ?>', <?= $order_count ?>)" title="Delete Account" type="button">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                endif;
                ?>
            </tbody>
        </table>
    </div>
</div>

<div class="fixed inset-0 bg-inverse-surface/40 backdrop-blur-md z-50 flex items-center justify-center p-space-md hidden opacity-0 transition-opacity duration-200" id="deleteModal">
    <div class="bg-surface-container-lowest max-w-lg w-full rounded-[20px] p-space-xl shadow-[0_24px_60px_rgba(0,0,0,0.2)] flex flex-col gap-space-lg transform scale-95 transition-transform duration-200" id="deleteModalBox">
        <div class="flex items-start gap-space-md">
            <div class="w-12 h-12 rounded-full bg-error-container flex items-center justify-center text-error shrink-0">
                <span class="material-symbols-outlined text-[28px]">warning</span>
            </div>
            <div class="flex flex-col gap-1">
                <h3 class="font-headline-md text-headline-md font-semibold text-on-surface">Delete User Account?</h3>
                <span class="font-label-md text-label-md text-error font-semibold uppercase tracking-wider">This action is permanent</span>
            </div>
        </div>
        <div class="p-space-md rounded-[16px] bg-error-container/20 flex flex-col gap-space-xs text-on-surface">
            <p class="font-body-md text-body-md leading-relaxed">
                You are about to delete customer <strong class="text-on-surface font-semibold" id="deleteTargetName">Name</strong> (<span class="font-mono text-primary font-semibold" id="deleteTargetIdView">#CUST-0000</span>).
            </p>
        </div>
        <div class="flex flex-col gap-space-xs">
            <label class="font-label-md text-label-md text-on-surface-variant" for="confirmInput">Type <span class="font-semibold text-error">DELETE</span> to confirm:</label>
            <input class="w-full h-11 px-space-md rounded-full bg-surface-container-low text-on-surface placeholder:text-outline font-body-md text-body-md focus:outline-none focus:ring-2 focus:ring-error transition-all" id="confirmInput" oninput="checkDeleteConfirmation()" placeholder="Type DELETE here..." type="text"/>
            <input type="hidden" id="deleteTargetId" value="">
        </div>
        <div class="flex items-center justify-end gap-space-sm pt-space-xs">
            <button class="px-space-lg py-2.5 rounded-full bg-surface-container text-on-surface font-label-lg text-label-lg hover:bg-surface-container-high transition-colors" onclick="closeCascadeWarning()" type="button">Cancel</button>
            <button class="px-space-lg py-2.5 rounded-full bg-error text-white font-label-lg text-label-lg font-semibold opacity-40 cursor-not-allowed transition-all shadow-md flex items-center gap-1.5" disabled="" id="finalDeleteBtn" onclick="executeDeleteUser()" type="button">
                <span class="material-symbols-outlined text-[18px]">delete</span>
                <span>Confirm Delete</span>
            </button>
        </div>
    </div>
</div>

<script>
    function openCascadeWarning(id, name, orders) {
        document.getElementById('deleteTargetName').textContent = name;
        document.getElementById('deleteTargetIdView').textContent = '#CUST-' + String(id).padStart(4, '0');
        document.getElementById('deleteTargetId').value = id;
        document.getElementById('confirmInput').value = '';
        
        const btn = document.getElementById('finalDeleteBtn');
        btn.disabled = true;
        btn.classList.add('opacity-40', 'cursor-not-allowed');

        const modal = document.getElementById('deleteModal');
        const modalBox = document.getElementById('deleteModalBox');
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
            modalBox.classList.remove('scale-95');
            modalBox.classList.add('scale-100');
        });
    }
    function closeCascadeWarning() {
        const modal = document.getElementById('deleteModal');
        const modalBox = document.getElementById('deleteModalBox');
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');
        modalBox.classList.remove('scale-100');
        modalBox.classList.add('scale-95');
        setTimeout(() => { modal.classList.add('hidden'); }, 200);
    }
    function checkDeleteConfirmation() {
        const input = document.getElementById('confirmInput').value.trim();
        const btn = document.getElementById('finalDeleteBtn');
        if (input.toUpperCase() === 'DELETE') {
            btn.disabled = false;
            btn.classList.remove('opacity-40', 'cursor-not-allowed');
        } else {
            btn.disabled = true;
            btn.classList.add('opacity-40', 'cursor-not-allowed');
        }
    }
    function executeDeleteUser() {
        const targetId = document.getElementById('deleteTargetId').value;
        window.location.href = 'admin.php?delete_user=' + targetId;
    }
    document.getElementById('searchInput')?.addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>
