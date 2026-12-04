<?php
    require_once __DIR__ . '/routes.php';
    $img = !empty($row['gambar']) ? 'Images/' . $row['gambar'] : 'Images/logo.jpg';
    $stok = (int) $row['stok'];
    $alt_txt = !empty($row['alt_gambar'])
        ? $row['alt_gambar']
        : $row['nama_produk'] . ' - ' . $row['kategori'] . ' wooden educational toy' . (!empty($row['usia']) ? ' for ages ' . $row['usia'] : '');
?>
<article class="product-item group relative flex flex-col justify-between bg-surface-container-lowest rounded-2xl p-2.5 md:p-3 shadow-[0_6px_20px_rgba(79,97,111,0.06)] md:shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.08)] transition-all duration-300"
    data-id="<?= $row['id'] ?>"
    data-order="<?= $idx ?>"
    data-name="<?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?>"
    data-price="<?= (int) $row['harga'] ?>"
    data-img="<?= htmlspecialchars($img, ENT_QUOTES) ?>">
    <div>
        <div class="relative w-full aspect-square rounded-xl bg-surface-container-low overflow-hidden flex items-center justify-center">
            <a href="<?= htmlspecialchars(product_path($row)) ?>" class="block w-full h-full" aria-label="View details <?= htmlspecialchars($row['nama_produk'], ENT_QUOTES) ?>">
                <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($alt_txt) ?>" loading="lazy" onerror="this.src='Images/logo.jpg'">
            </a>
            <div class="absolute top-1.5 left-1.5 md:top-2.5 md:left-2.5 flex flex-col gap-1 items-start">
                <?php if ($stok > 0): ?>
                <span class="bg-[#4E9F3D] text-white px-2 md:px-2.5 py-0.5 rounded-full font-label-sm text-[9px] md:text-[10px] tracking-wide font-bold shadow-xs">In Stock</span>
                <?php else: ?>
                <span class="bg-error-container text-on-error-container px-2 md:px-2.5 py-0.5 rounded-full font-label-sm text-[9px] md:text-[10px] font-bold shadow-xs">Out of Stock</span>
                <?php endif; ?>
            </div>
            <button type="button" aria-label="Save to Wishlist" aria-pressed="false" class="fav-btn absolute top-1.5 right-1.5 md:top-2.5 md:right-2.5 w-7 h-7 md:w-8 md:h-8 rounded-full bg-surface-container-lowest/85 backdrop-blur-md text-on-surface-variant hover:text-rose-600 aria-pressed:text-rose-600 aria-pressed:bg-rose-100 hover:bg-surface-container-lowest aria-pressed:hover:bg-rose-100 transition-all active:scale-75 flex items-center justify-center shadow-xs" onclick="Fav.toggle(this.closest('.product-item').dataset)">
                <span class="material-symbols-outlined text-[16px] md:text-[18px]">favorite</span>
            </button>
        </div>

        <div class="pt-2 md:pt-3 flex flex-col gap-0.5 md:gap-1">
            <!-- Mobile compact category + age -->
            <div class="flex md:hidden items-center gap-1 font-label-sm text-[10px] text-secondary font-medium tracking-wide truncate">
                <span class="truncate"><?= htmlspecialchars($row['kategori']) ?></span>
                <?php if (!empty($row['usia'])): ?>
                <span>•</span>
                <span class="shrink-0"><?= htmlspecialchars($row['usia']) ?></span>
                <?php endif; ?>
            </div>
            <!-- Desktop category + age badge -->
            <div class="hidden md:flex items-center justify-between text-on-surface-variant font-label-sm text-[11px]">
                <span class="uppercase font-medium tracking-wider text-outline"><?= htmlspecialchars($row['kategori']) ?></span>
                <?php if (!empty($row['usia'])): ?><span class="px-2 py-0.5 rounded-full bg-secondary-container/50 text-on-secondary-container font-semibold"><?= htmlspecialchars($row['usia']) ?></span><?php endif; ?>
            </div>

            <a href="<?= htmlspecialchars(product_path($row)) ?>" class="block">
                <h2 class="product-name font-headline-sm md:font-body-md text-body-md font-semibold text-on-surface group-hover:text-primary transition-colors line-clamp-2 md:line-clamp-1 leading-snug mt-0.5 md:mt-0">
                    <?= htmlspecialchars($row['nama_produk']) ?>
                </h2>
            </a>

            <!-- Mobile stock status line -->
            <div class="flex md:hidden items-center gap-1 mt-1">
                <span class="material-symbols-outlined text-[13px] text-primary" style="font-variation-settings: 'FILL' 1;">verified</span>
                <span class="font-label-sm text-[10px] text-outline"><?= $stok > 0 ? $stok . ' left' : 'Out of stock' ?></span>
            </div>
        </div>
    </div>

    <!-- Card Bottom Action Bar -->
    <div class="pt-2.5 mt-1 flex items-end md:items-center justify-between">
        <div class="flex flex-col min-w-0">
            <span class="font-headline-sm text-body-lg md:text-[17px] font-bold text-primary md:text-on-surface leading-tight">
                Rp <?= number_format($row['harga'], 0, ',', '.') ?>
            </span>
        </div>

    </div>
    <div class="mt-2 grid grid-cols-[minmax(0,3fr)_minmax(0,7fr)] gap-1.5">
        <button type="button" class="add-cart-btn flex min-h-9 items-center justify-center gap-0.5 rounded-full bg-surface-container px-0.5 text-[10px] sm:text-xs font-semibold hover:bg-primary hover:text-on-primary disabled:opacity-50"
            aria-label="Add to Cart" onclick="Cart.add(this.closest('.product-item').dataset, 1, this.closest('.product-item'))" <?= $stok <= 0 ? 'disabled' : '' ?>>
            <span class="material-symbols-outlined text-[13px] sm:text-[16px]" aria-hidden="true">shopping_cart</span><span>Add</span>
        </button>
        <button type="button" class="rounded-full bg-[#7a582f] px-1 py-2 text-xs font-semibold text-white hover:bg-[#604321] disabled:opacity-50"
            onclick="Cart.buyNow(this.closest('.product-item').dataset, 1, this.closest('.product-item'))" <?= $stok <= 0 ? 'disabled' : '' ?>>Buy Now</button>
    </div>
</article>
