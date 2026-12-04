<?php
/** Shared customer-facing footer. Define $BASE before including. */
$BASE = isset($BASE) ? $BASE : '';
?>
<footer class="w-full bg-surface-container-low text-on-surface pt-space-xl pb-space-lg shadow-[0_-1px_12px_rgba(0,0,0,0.02)] mt-space-xl">
<div class="w-full max-w-7xl mx-auto px-gutter">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-space-lg mb-space-xl">
<div class="lg:col-span-2 flex flex-col gap-space-md">
<div class="flex items-center gap-3">
<div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center"><span class="material-symbols-outlined text-[20px]">toys</span></div>
<span class="font-headline-sm text-headline-sm text-primary font-bold">Toko Mainan Garuda</span>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md">Offering a range of child-friendly wooden educational toys, officially SNI-certified. Nurturing imagination, fine motor skills, and the warmth of family play in Indonesia since 2018.</p>
</div>
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-primary font-bold uppercase tracking-wider">Menu</span>
<a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" href="<?= $BASE ?>home">Home</a>
<a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" href="<?= $BASE ?>news">News</a>
<a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" href="<?= $BASE ?>shop">Shop</a>
<a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" href="<?= $BASE ?>history">Order History</a>
<a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-colors" href="<?= $BASE ?>about">About Company</a>
</div>
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-primary font-bold uppercase tracking-wider">Store Galleries</span>
<div class="flex flex-col gap-1 font-body-sm text-body-sm text-on-surface-variant"><strong class="text-on-surface">Jakarta Gallery:</strong><span>Jl. Senopati No. 42, Kebayoran Baru, South Jakarta</span></div>
<div class="flex flex-col gap-1 font-body-sm text-body-sm text-on-surface-variant pt-2"><strong class="text-on-surface">Yogyakarta Atelier:</strong><span>Jl. Tirtodipuran No. 18, Mantrijeron, Yogyakarta</span></div>
</div>
<div class="flex flex-col gap-3">
<span class="font-label-lg text-label-lg text-primary font-bold uppercase tracking-wider">Certification</span>
<div class="p-4 rounded-xl bg-surface-container flex flex-col gap-2">
<div class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[24px]">verified</span><span class="font-label-lg text-label-lg font-semibold text-on-surface">100% SNI Standard</span></div>
<p class="font-body-sm text-body-sm text-on-surface-variant">Non-toxic water-based coloring, safe for toddlers.</p>
</div>
</div>
</div>
<div class="py-6 font-body-sm text-body-sm text-on-surface-variant text-center border-t border-surface-container">© 2025 Toko Mainan Garuda. All rights reserved.</div>
</div>
</footer>
