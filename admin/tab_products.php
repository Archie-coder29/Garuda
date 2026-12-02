<?php
/**
 * PRODUCTS LIST TAB (PARTIAL) — included by admin/admin.php
 * Expected from parent scope: $conn
 */
?>
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg pb-space-xs">
    <div class="flex flex-col gap-space-xs">
        <span class="font-label-sm text-label-sm uppercase tracking-widest text-primary font-semibold">Inventory Management</span>
        <h1 class="font-headline-lg text-headline-lg text-on-surface font-semibold tracking-tight">Manage Product Catalog</h1>
    </div>
    <a href="?tab=add_product" class="h-11 px-space-lg rounded-full bg-primary-container text-on-primary-container hover:bg-[#b38859] hover:text-white font-label-lg text-label-lg font-semibold flex items-center gap-space-sm shadow-[0_8px_20px_rgba(196,154,108,0.28)] transition-all">
        <span class="material-symbols-outlined text-[20px] font-bold">add</span>
        <span>+ Add New Product</span>
    </a>
</div>

<div class="bg-surface-container-lowest rounded-[20px] shadow-[0_10px_30px_rgba(0,0,0,0.03)] overflow-hidden w-full">
    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-on-surface-variant font-label-sm uppercase tracking-wider">
                    <th class="py-3.5 px-space-md w-20 text-center">ID</th>
                    <th class="py-3.5 px-space-md">Product Name</th>
                    <th class="py-3.5 px-space-md">Category</th>
                    <th class="py-3.5 px-space-md">Unit Price</th>
                    <th class="py-3.5 px-space-md">Stock</th>
                    <th class="py-3.5 px-space-md text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y-0 text-on-surface font-body-md">
                <?php 
                $produk = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                if($produk):
                    while($row = mysqli_fetch_assoc($produk)): 
                        $thumb = !empty($row['gambar']) ? '../Images/' . $row['gambar'] : '../Images/logo.jpg';
                        $alt_txt = !empty($row['alt_gambar']) ? $row['alt_gambar'] : $row['nama_produk'];
                ?>
                <tr class="hover:bg-surface-container-low/70 transition-colors border-b border-surface-container">
                    <td class="py-4 px-space-md text-center font-mono font-semibold text-on-surface-variant">#<?= $row['id'] ?></td>
                    <td class="py-4 px-space-md font-semibold">
                        <div class="flex items-center gap-space-sm">
                            <img src="<?= htmlspecialchars($thumb) ?>" alt="<?= htmlspecialchars($alt_txt) ?>" class="w-10 h-10 rounded-lg object-cover bg-surface-container-low shrink-0" onerror="this.src='../Images/logo.jpg'"/>
                            <div class="flex flex-col">
                                <span><?= htmlspecialchars($row['nama_produk']) ?></span>
                                <span class="font-label-sm font-normal text-outline line-clamp-1">Alt: <?= htmlspecialchars($alt_txt) ?></span>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-space-md">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm">
                            <?= htmlspecialchars($row['kategori']) ?>
                        </span>
                    </td>
                    <td class="py-4 px-space-md font-semibold">Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td class="py-4 px-space-md">
                        <span class="px-2.5 py-1 rounded-full <?= $row['stok'] > 5 ? 'bg-[#4E9F3D]/12 text-[#4E9F3D]' : 'bg-[#E0A96D]/20 text-[#C07D30]' ?> font-label-sm font-semibold">
                            <?= $row['stok'] ?> Units
                        </span>
                    </td>
                    <td class="py-4 px-space-md text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="?tab=edit_product&id=<?= $row['id'] ?>" class="w-9 h-9 inline-flex rounded-full hover:bg-primary-container/30 text-on-surface-variant hover:text-primary items-center justify-center transition-all" title="Edit Product">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <a href="admin.php?delete_product=<?= $row['id'] ?>" class="w-9 h-9 inline-flex rounded-full hover:bg-error-container text-on-surface-variant hover:text-error items-center justify-center transition-all" onclick="return confirm('Delete this product?');" title="Delete Product">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </a>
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