<?php
/**
 * ADD PRODUCT FORM TAB (PARTIAL) — included by admin/admin.php
 * Submits to admin.php via the add_product POST handler.
 */
$upload_error = isset($_GET['upload_error']) ? $_GET['upload_error'] : '';
$kategori_list = ['Sensory Skills', 'Fine Motor Skills', 'Gross Motor Skills', 'Cognitive'];
$usia_list = ['0-6 Months', '6-12 Months', '1-2 Years', '3-4 Years', '5+ Years'];
?>
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
    <div class="flex flex-col gap-space-xs">
        <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="?tab=products"><span class="material-symbols-outlined text-[16px]">store</span><span>Catalog</span></a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
            <span class="text-primary font-semibold">Add Product</span>
        </nav>
        <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">Add New Product</h1>
    </div>
</div>

<form method="POST" action="" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start mt-4">
    <div class="lg:col-span-5 flex flex-col gap-space-md">
        <div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.03)] flex flex-col gap-space-md">
            <div class="flex items-center gap-2"><span class="material-symbols-outlined text-primary text-[22px]">photo_camera</span><h2 class="font-headline-sm text-on-surface">Product Photo</h2></div>

            <?php if ($upload_error): ?>
            <div class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-error-container text-on-error-container font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">error</span>
                <span><?= htmlspecialchars($upload_error) ?></span>
            </div>
            <?php endif; ?>

            <label for="product_image" class="relative cursor-pointer border-2 border-dashed border-primary-container/40 hover:border-primary transition-all rounded-lg bg-surface-container-low/50 flex flex-col items-center justify-center text-center h-64 overflow-hidden">
                <img id="imagePreview" src="" alt="" class="hidden absolute inset-0 w-full h-full object-cover rounded-lg"/>
                <div id="uploadPlaceholder" class="flex flex-col items-center gap-2 p-4">
                    <span class="material-symbols-outlined text-[40px] text-primary">cloud_upload</span>
                    <span class="font-label-lg font-semibold text-on-surface">Click to upload photo</span>
                    <span class="font-body-sm text-on-surface-variant">JPG, PNG, WEBP, GIF (Max 2 MB)</span>
                </div>
            </label>
            <input id="product_image" name="product_image" type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" onchange="previewProductImage(event)"/>
            <p class="font-body-sm text-on-surface-variant text-center">Leave empty to use the default image.</p>

            <!-- SEO Image Alt Text -->
            <div class="flex flex-col gap-1.5 pt-2 border-t border-surface-container">
                <label class="font-label-md font-semibold flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[17px] text-primary">travel_explore</span>
                    <span>Image Alt Text (SEO)</span>
                </label>
                <input name="alt_gambar" type="text" placeholder="e.g. Mainan edukasi kayu anak lengkap dengan balok warna" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none text-body-sm"/>
                <span class="font-label-sm text-outline">Describes the photo for Google Search &amp; accessibility. Defaults to Product Name if left empty.</span>
            </div>
        </div>
    </div>

    <div class="lg:col-span-7 flex flex-col gap-space-md">
        <div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.03)] flex flex-col gap-space-lg">
            <div class="flex items-center gap-2 pb-space-xs"><span class="material-symbols-outlined text-primary text-[22px]">edit_note</span><h2 class="font-headline-sm text-on-surface">Detail Specifications</h2></div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
                <div class="md:col-span-7 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Product Name <span class="text-error">*</span></label>
                    <input name="product_name" placeholder="Example: Garuda Wooden Ark" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" required type="text"/>
                </div>
                <div class="md:col-span-5 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Category <span class="text-error">*</span></label>
                    <select name="category" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none cursor-pointer">
                        <?php foreach ($kategori_list as $kat): ?>
                            <option value="<?= htmlspecialchars($kat) ?>"><?= htmlspecialchars($kat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
                <div class="md:col-span-12 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Age Range <span class="text-error">*</span></label>
                    <select name="usia" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none cursor-pointer">
                        <?php foreach ($usia_list as $u): ?>
                            <option value="<?= htmlspecialchars($u) ?>"><?= htmlspecialchars($u) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
                <div class="md:col-span-7 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Unit Price (IDR) <span class="text-error">*</span></label>
                    <input name="price" placeholder="Example: 150000" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none font-mono" required type="text"/>
                </div>
                <div class="md:col-span-5 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Initial Stock <span class="text-error">*</span></label>
                    <input name="stock" placeholder="25" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" required type="number" value="25"/>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-md font-semibold">Short Description</label>
                <textarea name="description" class="w-full p-4 rounded-lg bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" rows="4" placeholder="Material description, etc..."></textarea>
            </div>

            <div class="flex justify-end gap-space-sm pt-space-sm">
                <a href="?tab=products" class="px-6 py-2.5 rounded-full bg-surface-container text-secondary font-label-lg hover:bg-surface-container-high transition-all">Cancel</a>
                <button type="submit" name="add_product" class="px-7 py-2.5 rounded-full bg-primary-container text-on-primary font-label-lg shadow-[0_4px_16px_rgba(196,154,108,0.35)] hover:bg-[#b38859] transition-all font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">add_circle</span> Save Product
                </button>
            </div>
        </div>
    </div>
</form>

<script>
function previewProductImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
}
</script>