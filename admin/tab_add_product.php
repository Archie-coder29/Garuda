<?php
/**
 * ADD PRODUCT FORM TAB (PARTIAL) — included by admin/admin.php
 * Submits to admin.php via the add_product POST handler.
 */
?>
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
    <div class="flex flex-col gap-space-xs">
        <nav aria-label="Breadcrumb" class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md">
            <a class="hover:text-primary transition-colors flex items-center gap-1" href="?tab=products"><span class="material-symbols-outlined text-[16px]">store</span><span>Catalog</span></a>
            <span class="material-symbols-outlined text-[14px] text-outline-variant">chevron_right</span>
            <span class="text-primary font-semibold">Add New Product</span>
        </nav>
        <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight mt-1">Add New Product</h1>
    </div>
</div>

<?php
// Tampilkan pesan error upload jika ada (dikirim balik lewat query string oleh handler)
$upload_error = isset($_GET['upload_error']) ? $_GET['upload_error'] : '';
?>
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

            <!-- Dropzone: klik untuk memilih gambar -->
            <label for="product_image" class="relative cursor-pointer border-2 border-dashed border-primary-container/40 hover:border-primary transition-all rounded-lg p-space-lg bg-surface-container-low/50 flex flex-col items-center justify-center text-center gap-space-sm h-64 overflow-hidden">
                <!-- Preview gambar (disembunyikan sampai ada file dipilih) -->
                <img id="imagePreview" src="" alt="Preview" class="hidden absolute inset-0 w-full h-full object-cover rounded-lg"/>
                <div id="uploadPlaceholder" class="flex flex-col items-center justify-center gap-space-sm">
                    <div class="w-16 h-16 rounded-full bg-primary-fixed/60 flex items-center justify-center text-primary"><span class="material-symbols-outlined text-[32px]">cloud_upload</span></div>
                    <p class="font-headline-sm text-[16px] font-semibold mt-2">Click to Upload Photo</p>
                    <p class="font-body-sm text-on-surface-variant">JPG, PNG, WEBP, or GIF (max. 2 MB).</p>
                </div>
            </label>
            <input id="product_image" name="product_image" type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" onchange="previewProductImage(event)"/>
            <p class="font-body-sm text-on-surface-variant text-center">Leave empty to use the default image.</p>
        </div>
    </div>
    
    <div class="lg:col-span-7 flex flex-col gap-space-md">
        <div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.03)] flex flex-col gap-space-lg">
            <div class="flex items-center gap-2 pb-space-xs"><span class="material-symbols-outlined text-primary text-[22px]">edit_note</span><h2 class="font-headline-sm text-on-surface">Detail Specifications</h2></div>
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
                <div class="md:col-span-7 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Product Name <span class="text-error">*</span></label>
                    <input name="product_name" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" required type="text" placeholder="Example: Garuda Wooden Ark"/>
                </div>
                <div class="md:col-span-5 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Category <span class="text-error">*</span></label>
                    <select name="category" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none cursor-pointer">
                        <option value="Action Figures">Action Figures</option>
                        <option value="Educational Toys">Educational Toys</option>
                        <option value="Board Games">Board Games</option>
                        <option value="Dolls & Plush">Dolls & Plush</option>
                        <option value="Vehicles & RC">Vehicles & RC</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
                <div class="md:col-span-12 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Age Range <span class="text-error">*</span></label>
                    <select name="usia" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none cursor-pointer">
                        <option value="0-12 Months">0-12 Months</option>
                        <option value="1-3 Years">1-3 Years</option>
                        <option value="3-5 Years">3-5 Years</option>
                        <option value="5+ Years">5+ Years</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
                <div class="md:col-span-7 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Unit Price (IDR) <span class="text-error">*</span></label>
                    <input name="price" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none font-mono" required type="text" placeholder="Example: 150000"/>
                </div>
                <div class="md:col-span-5 flex flex-col gap-1.5">
                    <label class="font-label-md font-semibold">Initial Stock <span class="text-error">*</span></label>
                    <input name="stock" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" required type="number" placeholder="25"/>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-label-md font-semibold">Short Description</label>
                <textarea name="description" class="w-full p-4 rounded-lg bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" rows="4" placeholder="Material description, etc..."></textarea>
            </div>

            <div class="flex justify-end gap-space-sm pt-space-sm">
                <a href="?tab=products" class="px-6 py-2.5 rounded-full bg-surface-container text-secondary font-label-lg hover:bg-surface-container-high transition-all">Cancel</a>
                <button type="submit" name="add_product" class="px-7 py-2.5 rounded-full bg-primary-container text-on-primary font-label-lg shadow-[0_4px_16px_rgba(196,154,108,0.35)] hover:bg-[#b38859] transition-all font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span> Save Product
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
        placeholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
}
</script>
