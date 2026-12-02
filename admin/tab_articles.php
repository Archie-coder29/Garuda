<?php
/**
 * ARTICLES MANAGEMENT TAB (PARTIAL)
 * Included by admin.php inside the `case 'articles':` branch.
 */

// Determine if we are editing an existing article
$edit_mode = false;
$edit_data = [
    'id'           => '',
    'judul'        => '',
    'slug'         => '',
    'kategori'     => '',
    'penulis'      => '',
    'tags'         => '',
    'gambar'       => '',
    'alt_gambar'   => '',
    'konten'       => '',
    'status'       => 'draft',
    'external_url' => '',
];

if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $edit_res = mysqli_query($conn, "SELECT * FROM articles WHERE id = '$edit_id'");
    if ($edit_res && mysqli_num_rows($edit_res) > 0) {
        $edit_mode = true;
        $edit_data = array_merge($edit_data, mysqli_fetch_assoc($edit_res));
    }
}
?>

<!-- Header -->
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg pb-space-xs">
    <div class="flex flex-col gap-space-xs">
        <span class="font-label-sm text-label-sm uppercase tracking-widest text-primary font-semibold">Konten &amp; Publikasi</span>
        <h1 class="font-headline-lg text-headline-lg text-on-surface font-semibold tracking-tight">Kelola Artikel &amp; Berita</h1>
    </div>
</div>

<!-- ADD / EDIT ARTICLE FORM -->
<div class="bg-surface-container-lowest rounded-[20px] p-space-lg shadow-[0_10px_30px_rgba(0,0,0,0.03)] flex flex-col gap-space-lg">
    <div class="flex items-center gap-2 pb-space-xs border-b border-surface-container">
        <span class="material-symbols-outlined text-primary text-[22px]"><?= $edit_mode ? 'edit_note' : 'post_add' ?></span>
        <h2 class="font-headline-sm text-on-surface"><?= $edit_mode ? 'Edit Artikel' : 'Tulis Artikel Baru' ?></h2>
    </div>

    <?php $cover_err = isset($_GET['cover_error']) ? $_GET['cover_error'] : ''; ?>
    <form method="POST" action="admin.php?tab=articles" enctype="multipart/form-data" class="flex flex-col gap-space-md">
        <?php if ($edit_mode): ?>
            <input type="hidden" name="article_id" value="<?= (int) $edit_data['id'] ?>"/>
        <?php endif; ?>

        <!-- Cover / header image + SEO Alt Text -->
        <div class="flex flex-col gap-2">
            <label class="font-label-md font-semibold flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px] text-primary">image</span>
                <span>Gambar Header / Cover Artikel</span>
            </label>
            <?php if ($cover_err): ?>
            <div class="flex items-center gap-2 px-4 py-2.5 rounded-lg bg-error-container text-on-error-container font-label-md text-label-md">
                <span class="material-symbols-outlined text-[18px]">error</span><span><?= htmlspecialchars($cover_err) ?></span>
            </div>
            <?php endif; ?>
            <div class="flex flex-col md:flex-row items-start gap-5">
                <label for="article_cover" class="relative cursor-pointer border-2 border-dashed border-primary-container/40 hover:border-primary transition-all rounded-xl w-full md:w-72 h-44 bg-surface-container-low/50 flex items-center justify-center text-center overflow-hidden shrink-0">
                    <?php
                    $cur_cover = (!empty($edit_data['gambar']) && $edit_data['gambar'] !== 'default_article.jpg') ? '../Images/' . $edit_data['gambar'] : '';
                    $cur_alt   = !empty($edit_data['alt_gambar']) ? $edit_data['alt_gambar'] : $edit_data['judul'];
                    ?>
                    <img id="coverPreview" src="<?= htmlspecialchars($cur_cover) ?>" alt="<?= htmlspecialchars($cur_alt ?: 'Cover preview') ?>" class="<?= $cur_cover ? '' : 'hidden' ?> absolute inset-0 w-full h-full object-cover" onerror="this.classList.add('hidden')"/>
                    <div id="coverPlaceholder" class="<?= $cur_cover ? 'hidden' : '' ?> flex flex-col items-center gap-1.5 text-on-surface-variant p-3">
                        <span class="material-symbols-outlined text-[32px] text-primary">add_photo_alternate</span>
                        <span class="font-label-sm">Klik untuk unggah cover</span>
                        <span class="font-body-sm text-outline text-[11px]">JPG, PNG, WEBP, GIF (maks 5MB)</span>
                    </div>
                </label>
                <input id="article_cover" name="article_cover" type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="hidden" onchange="previewCover(event)"/>

                <div class="flex-1 w-full flex flex-col gap-3">
                    <div class="font-body-sm text-on-surface-variant flex flex-col gap-1">
                        <span>Gambar ini dipakai sebagai <strong>thumbnail di daftar berita</strong> dan <strong>header di halaman artikel</strong>.</span>
                        <?php if ($edit_mode && $cur_cover): ?><span class="text-outline">Kosongkan unggahan jika ingin tetap memakai cover saat ini.</span><?php endif; ?>
                    </div>

                    <!-- SEO Alt Text for Header / Cover Image -->
                    <div class="flex flex-col gap-1.5 pt-2 border-t border-surface-container">
                        <label class="font-label-md font-semibold flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[17px] text-primary">travel_explore</span>
                            <span>Alt Text Gambar Header (SEO)</span>
                        </label>
                        <input name="alt_gambar" type="text" value="<?= htmlspecialchars($edit_data['alt_gambar']) ?>" placeholder="Contoh: Anak bermain balok kayu edukatif bersama orang tua di rumah" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none text-body-sm"/>
                        <span class="font-label-sm text-outline">Deskripsi gambar header untuk Google Image Search &amp; aksesibilitas. Otomatis memakai Judul Artikel jika dikosongkan.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
            <div class="md:col-span-7 flex flex-col gap-1.5">
                <label class="font-label-md font-semibold">Judul Artikel <span class="text-error">*</span></label>
                <input name="judul" value="<?= htmlspecialchars($edit_data['judul']) ?>" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" required type="text" placeholder="Contoh: Tips Memilih Mainan Edukatif"/>
            </div>
            <div class="md:col-span-5 flex flex-col gap-1.5">
                <label class="font-label-md font-semibold">Slug (URL)</label>
                <input name="slug" value="<?= htmlspecialchars($edit_data['slug']) ?>" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none font-mono" type="text" placeholder="tips-memilih-mainan"/>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-space-md">
            <div class="md:col-span-4 flex flex-col gap-1.5">
                <label class="font-label-md font-semibold">Kategori</label>
                <input name="kategori" value="<?= htmlspecialchars($edit_data['kategori']) ?>" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" type="text" placeholder="Edukasi / Berita / Tips"/>
            </div>
            <div class="md:col-span-4 flex flex-col gap-1.5">
                <label class="font-label-md font-semibold">Penulis</label>
                <input name="penulis" value="<?= htmlspecialchars($edit_data['penulis']) ?>" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" type="text" placeholder="Nama penulis"/>
            </div>
            <div class="md:col-span-4 flex flex-col gap-1.5">
                <label class="font-label-md font-semibold">Status</label>
                <select name="status" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none cursor-pointer">
                    <option value="draft" <?= $edit_data['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= $edit_data['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="font-label-md font-semibold">Tags</label>
            <input name="tags" value="<?= htmlspecialchars($edit_data['tags']) ?>" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" type="text" placeholder="mainan, anak, edukasi (pisahkan dengan koma)"/>
        </div>

        <!-- External embed link -->
        <div class="flex flex-col gap-1.5">
            <label class="font-label-md font-semibold flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px] text-primary">link</span>Embed / External Link <span class="font-normal text-outline">(optional)</span></label>
            <input name="external_url" value="<?= htmlspecialchars($edit_data['external_url']) ?>" class="w-full h-11 px-4 rounded-full bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none font-mono" type="url" placeholder="https://www.kompas.com/..."/>
            <span class="font-body-sm text-outline">If filled, clicking this article redirects to the external site (e.g. kompas.com) in a new tab. Leave empty to show the content below as an internal article.</span>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="font-label-md font-semibold">Konten Artikel <span class="text-outline font-normal">(required for internal articles)</span></label>
            <textarea id="articleEditor" name="konten" class="w-full p-4 rounded-lg bg-surface-container-low focus:ring-2 focus:ring-primary-container focus:outline-none" rows="12" placeholder="Tulis isi artikel di sini..."><?= htmlspecialchars($edit_data['konten']) ?></textarea>
            <span class="font-body-sm text-outline">Setiap gambar yang diunggah/disisipkan di dalam konten juga otomatis meminta <strong>Alt Text (SEO)</strong> dan bisa diedit kapan saja lewat ikon <strong>Insert/Edit Image</strong> di toolbar.</span>
        </div>

        <div class="flex justify-end gap-space-sm pt-space-sm">
            <?php if ($edit_mode): ?>
                <a href="?tab=articles" class="px-6 py-2.5 rounded-full bg-surface-container text-secondary font-label-lg hover:bg-surface-container-high transition-all">Batal</a>
            <?php endif; ?>
            <button type="submit" name="save_article" class="px-7 py-2.5 rounded-full bg-primary-container text-on-primary font-label-lg shadow-[0_4px_16px_rgba(196,154,108,0.35)] hover:bg-[#b38859] transition-all font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                <?= $edit_mode ? 'Perbarui Artikel' : 'Terbitkan Artikel' ?>
            </button>
        </div>
    </form>
</div>

<!-- ARTICLES LIST -->
<div class="bg-surface-container-lowest rounded-[20px] shadow-[0_10px_30px_rgba(0,0,0,0.03)] overflow-hidden w-full">
    <div class="overflow-x-auto w-full">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low text-on-surface-variant font-label-sm uppercase tracking-wider">
                    <th class="py-3.5 px-space-md w-20 text-center">ID</th>
                    <th class="py-3.5 px-space-md">Judul &amp; Header Alt</th>
                    <th class="py-3.5 px-space-md">Kategori</th>
                    <th class="py-3.5 px-space-md">Penulis</th>
                    <th class="py-3.5 px-space-md">Status</th>
                    <th class="py-3.5 px-space-md">Tanggal</th>
                    <th class="py-3.5 px-space-md text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y-0 text-on-surface font-body-md">
                <?php
                $artikel = mysqli_query($conn, "SELECT * FROM articles ORDER BY id DESC");
                if ($artikel && mysqli_num_rows($artikel) > 0):
                    while ($row = mysqli_fetch_assoc($artikel)):
                        $row_alt = !empty($row['alt_gambar']) ? $row['alt_gambar'] : $row['judul'];
                        $row_thumb = (!empty($row['gambar']) && $row['gambar'] !== 'default_article.jpg') ? '../Images/' . $row['gambar'] : '../Images/logo.jpg';
                ?>
                <tr class="hover:bg-surface-container-low/70 transition-colors border-b border-surface-container">
                    <td class="py-4 px-space-md text-center font-mono font-semibold text-on-surface-variant">#<?= $row['id'] ?></td>
                    <td class="py-4 px-space-md font-semibold">
                        <div class="flex items-center gap-3">
                            <img src="<?= htmlspecialchars($row_thumb) ?>" alt="<?= htmlspecialchars($row_alt) ?>" class="w-11 h-11 rounded-lg object-cover bg-surface-container-low shrink-0" onerror="this.src='../Images/logo.jpg'"/>
                            <div class="flex flex-col">
                                <div class="flex items-center gap-2">
                                    <span><?= htmlspecialchars($row['judul']) ?></span>
                                    <?php if (!empty($row['external_url'])): ?>
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-[10px] font-bold" title="<?= htmlspecialchars($row['external_url']) ?>"><span class="material-symbols-outlined text-[12px]">open_in_new</span>External</span>
                                    <?php endif; ?>
                                </div>
                                <span class="font-label-sm font-normal text-outline line-clamp-1">Alt: <?= htmlspecialchars($row_alt) ?></span>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-space-md">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm">
                            <?= htmlspecialchars($row['kategori']) ?>
                        </span>
                    </td>
                    <td class="py-4 px-space-md"><?= htmlspecialchars($row['penulis']) ?></td>
                    <td class="py-4 px-space-md">
                        <?php $is_pub = strtolower($row['status']) === 'published'; ?>
                        <span class="px-2.5 py-1 rounded-full <?= $is_pub ? 'bg-[#4E9F3D]/12 text-[#4E9F3D]' : 'bg-[#E0A96D]/20 text-[#C07D30]' ?> font-label-sm font-semibold">
                            <?= $is_pub ? 'Published' : 'Draft' ?>
                        </span>
                    </td>
                    <td class="py-4 px-space-md whitespace-nowrap text-on-surface-variant font-body-sm">
                        <?= !empty($row['tanggal_rilis']) ? date('d M Y', strtotime($row['tanggal_rilis'])) : '-' ?>
                    </td>
                    <td class="py-4 px-space-md text-right">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="?tab=articles&edit=<?= $row['id'] ?>" class="w-9 h-9 inline-flex rounded-full hover:bg-primary-container/30 text-on-surface-variant hover:text-primary items-center justify-center transition-all" title="Edit Artikel">
                                <span class="material-symbols-outlined text-[18px]">edit</span>
                            </a>
                            <a href="admin.php?delete_article=<?= $row['id'] ?>" class="w-9 h-9 inline-flex rounded-full hover:bg-error-container text-on-surface-variant hover:text-error items-center justify-center transition-all" onclick="return confirm('Hapus artikel ini?');" title="Hapus Artikel">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="7" class="py-10 px-space-md text-center text-on-surface-variant">
                        Belum ada artikel. Tulis artikel pertama Anda di atas.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function previewCover(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('coverPreview');
    const placeholder = document.getElementById('coverPlaceholder');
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

<!-- Rich text editor (TinyMCE) for the article content -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
  selector: '#articleEditor',
  license_key: 'gpl',
  height: 480,
  menubar: 'edit insert format table',
  plugins: 'advlist autolink lists link image media table code wordcount paste preview',
  toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright | bullist numlist | link image media table | removeformat | code preview',
  paste_as_text: false,
  paste_data_images: true,
  link_default_target: '_blank',
  link_assume_external_targets: true,
  image_title: true,
  image_caption: true,
  a11y_advanced_options: true,
  extended_valid_elements: 'span[style|class],iframe[src|width|height|frameborder|allowfullscreen],video[*],source[*],figure[*],figcaption[*]',
  images_upload_url: 'upload_media.php',
  automatic_uploads: true,
  file_picker_types: 'image media file',
  file_picker_callback: function (callback, value, meta) {
    var input = document.createElement('input');
    input.setAttribute('type', 'file');
    if (meta.filetype === 'image') input.setAttribute('accept', 'image/*');
    else if (meta.filetype === 'media') input.setAttribute('accept', 'video/*');
    input.onchange = function () {
      var file = this.files[0];
      if (!file) return;
      var defaultAlt = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]+/g, ' ');
      var altText = meta.filetype === 'image'
        ? (prompt('Masukkan Alt Text (SEO) untuk gambar ini:', defaultAlt) || defaultAlt)
        : file.name;
      var fd = new FormData();
      fd.append('file', file);
      fetch('upload_media.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          if (res.location) {
            callback(res.location, { alt: altText, title: altText });
          } else {
            alert(res.error || 'Upload failed.');
          }
        })
        .catch(function () { alert('Upload error.'); });
    };
    input.click();
  },
  setup: function (editor) {
    editor.on('change', function () { editor.save(); });
  }
});

document.querySelector('form[action="admin.php?tab=articles"]').addEventListener('submit', function () {
  if (window.tinymce) tinymce.triggerSave();
});
</script>