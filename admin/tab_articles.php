<?php
session_start();
require '../koneksi.php';

// 1. AUTHORIZATION CHECK
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$cek_admin = mysqli_query($conn, "SELECT role FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($cek_admin);

if (strtolower($user_data['role']) !== 'admin') {
    die("<h2 style='text-align:center; margin-top:50px;'>Access Denied. You are not an Admin!</h2>");
}

// Auto-ensure alt_gambar column exists on products & articles for SEO
$chk_alt_prod = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'alt_gambar'");
if ($chk_alt_prod && mysqli_num_rows($chk_alt_prod) === 0) {
    mysqli_query($conn, "ALTER TABLE products ADD COLUMN alt_gambar VARCHAR(255) DEFAULT NULL AFTER gambar");
}
$chk_alt_art = mysqli_query($conn, "SHOW COLUMNS FROM articles LIKE 'alt_gambar'");
if ($chk_alt_art && mysqli_num_rows($chk_alt_art) === 0) {
    mysqli_query($conn, "ALTER TABLE articles ADD COLUMN alt_gambar VARCHAR(255) DEFAULT NULL AFTER gambar");
}

// 2. PROCESS DELETE USER
if (isset($_GET['delete_user'])) {
    $id_hapus = (int)$_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM users WHERE id = '$id_hapus'");
    header("Location: admin.php?tab=users");
    exit;
}

// 3. PROCESS DELETE PRODUCT
if (isset($_GET['delete_product'])) {
    $id_produk = (int)$_GET['delete_product'];
    mysqli_query($conn, "DELETE FROM products WHERE id = '$id_produk'");
    header("Location: admin.php?tab=products");
    exit;
}

// 4. PROCESS ADD PRODUCT
if (isset($_POST['add_product'])) {
    $nama      = mysqli_real_escape_string($conn, $_POST['product_name']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['category']);
    $usia      = mysqli_real_escape_string($conn, isset($_POST['usia']) ? $_POST['usia'] : '');
    $harga     = str_replace('.', '', $_POST['price']);
    $stok      = (int)$_POST['stock'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['description']);
    $alt_raw   = isset($_POST['alt_gambar']) ? trim($_POST['alt_gambar']) : '';
    $alt_sql   = mysqli_real_escape_string($conn, $alt_raw !== '' ? $alt_raw : $_POST['product_name']);

    $gambar = 'default.jpg';

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['product_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            header("Location: admin.php?tab=add_product&upload_error=" . urlencode("Failed to upload file. Please try again."));
            exit;
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            header("Location: admin.php?tab=add_product&upload_error=" . urlencode("Image size exceeds 2 MB."));
            exit;
        }
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!isset($allowed[$mime])) {
            header("Location: admin.php?tab=add_product&upload_error=" . urlencode("Unsupported format. Use JPG, PNG, WEBP, or GIF."));
            exit;
        }
        $upload_dir = __DIR__ . '/../Images/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $ext = $allowed[$mime];
        $new_name = 'product_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

        if (!move_uploaded_file($file['tmp_name'], $upload_dir . $new_name)) {
            header("Location: admin.php?tab=add_product&upload_error=" . urlencode("Failed to save file to the server."));
            exit;
        }
        $gambar = $new_name;
    }

    $gambar_sql = mysqli_real_escape_string($conn, $gambar);
    mysqli_query($conn, "INSERT INTO products (nama_produk, kategori, usia, harga, deskripsi, stok, gambar, alt_gambar) VALUES ('$nama', '$kategori', '$usia', '$harga', '$deskripsi', '$stok', '$gambar_sql', '$alt_sql')");
    header("Location: admin.php?tab=products");
    exit;
}

// 4b. PROCESS UPDATE PRODUCT (EDIT)
if (isset($_POST['update_product'])) {
    $id_edit   = (int)$_POST['product_id'];
    $nama      = mysqli_real_escape_string($conn, $_POST['product_name']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['category']);
    $usia      = mysqli_real_escape_string($conn, isset($_POST['usia']) ? $_POST['usia'] : '');
    $harga     = str_replace('.', '', $_POST['price']);
    $stok      = (int)$_POST['stock'];
    $deskripsi = mysqli_real_escape_string($conn, $_POST['description']);
    $alt_raw   = isset($_POST['alt_gambar']) ? trim($_POST['alt_gambar']) : '';
    $alt_sql   = mysqli_real_escape_string($conn, $alt_raw !== '' ? $alt_raw : $_POST['product_name']);

    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM products WHERE id = '$id_edit'"));
    $gambar = ($old && !empty($old['gambar'])) ? $old['gambar'] : 'default.jpg';

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['product_image'];
        $redirect_err = "admin.php?tab=edit_product&id=$id_edit&upload_error=";

        if ($file['error'] !== UPLOAD_ERR_OK) {
            header("Location: " . $redirect_err . urlencode("Failed to upload file. Please try again."));
            exit;
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            header("Location: " . $redirect_err . urlencode("Image size exceeds 2 MB."));
            exit;
        }
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!isset($allowed[$mime])) {
            header("Location: " . $redirect_err . urlencode("Unsupported format. Use JPG, PNG, WEBP, or GIF."));
            exit;
        }
        $upload_dir = __DIR__ . '/../Images/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $ext = $allowed[$mime];
        $new_name = 'product_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $upload_dir . $new_name)) {
            header("Location: " . $redirect_err . urlencode("Failed to save file to the server."));
            exit;
        }
        $gambar = $new_name;
    }

    $gambar_sql = mysqli_real_escape_string($conn, $gambar);
    mysqli_query($conn, "UPDATE products SET nama_produk='$nama', kategori='$kategori', usia='$usia', harga='$harga', deskripsi='$deskripsi', stok='$stok', gambar='$gambar_sql', alt_gambar='$alt_sql' WHERE id='$id_edit'");
    header("Location: admin.php?tab=products");
    exit;
}

// 5. PROCESS DELETE ARTICLE
if (isset($_GET['delete_article'])) {
    $id_artikel = (int)$_GET['delete_article'];
    mysqli_query($conn, "DELETE FROM articles WHERE id = '$id_artikel'");
    header("Location: admin.php?tab=articles");
    exit;
}

// 6. PROCESS SAVE ARTICLE (ADD / EDIT) + COVER UPLOAD & SEO ALT TEXT
if (isset($_POST['save_article'])) {
    $article_id   = isset($_POST['article_id']) ? (int)$_POST['article_id'] : 0;
    $judul        = mysqli_real_escape_string($conn, $_POST['judul']);
    $slug         = mysqli_real_escape_string($conn, $_POST['slug']);
    $kategori     = mysqli_real_escape_string($conn, $_POST['kategori']);
    $penulis      = mysqli_real_escape_string($conn, $_POST['penulis']);
    $tags         = mysqli_real_escape_string($conn, $_POST['tags']);
    $konten       = mysqli_real_escape_string($conn, $_POST['konten']);
    $status       = mysqli_real_escape_string($conn, $_POST['status']);
    $external_raw = isset($_POST['external_url']) ? trim($_POST['external_url']) : '';
    $external_url = mysqli_real_escape_string($conn, $external_raw);
    $alt_raw      = isset($_POST['alt_gambar']) ? trim($_POST['alt_gambar']) : '';
    $alt_sql      = mysqli_real_escape_string($conn, $alt_raw !== '' ? $alt_raw : $_POST['judul']);

    $gambar = 'default_article.jpg';
    if ($article_id > 0) {
        $old_art = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM articles WHERE id = '$article_id'"));
        if ($old_art && !empty($old_art['gambar'])) {
            $gambar = $old_art['gambar'];
        }
    }

    if (isset($_FILES['article_cover']) && $_FILES['article_cover']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['article_cover'];
        $redirect_err = $article_id > 0
            ? "admin.php?tab=articles&edit=$article_id&cover_error="
            : "admin.php?tab=articles&cover_error=";

        if ($file['error'] !== UPLOAD_ERR_OK) {
            header("Location: " . $redirect_err . urlencode("Gagal mengunggah cover artikel."));
            exit;
        }
        if ($file['size'] > 5 * 1024 * 1024) {
            header("Location: " . $redirect_err . urlencode("Ukuran cover maksimal 5 MB."));
            exit;
        }
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!isset($allowed[$mime])) {
            header("Location: " . $redirect_err . urlencode("Format harus JPG, PNG, WEBP, atau GIF."));
            exit;
        }
        $upload_dir = __DIR__ . '/../Images/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $ext = $allowed[$mime];
        $new_name = 'article_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $upload_dir . $new_name)) {
            header("Location: " . $redirect_err . urlencode("Gagal menyimpan file cover ke server."));
            exit;
        }
        $gambar = $new_name;
    }

    $gambar_sql = mysqli_real_escape_string($conn, $gambar);

    if ($article_id > 0) {
        mysqli_query($conn, "UPDATE articles SET judul='$judul', slug='$slug', kategori='$kategori', penulis='$penulis', tags='$tags', gambar='$gambar_sql', alt_gambar='$alt_sql', konten='$konten', status='$status', external_url='$external_url' WHERE id='$article_id'");
    } else {
        mysqli_query($conn, "INSERT INTO articles (judul, slug, kategori, penulis, tags, gambar, alt_gambar, konten, status, external_url, tanggal_rilis) VALUES ('$judul', '$slug', '$kategori', '$penulis', '$tags', '$gambar_sql', '$alt_sql', '$konten', '$status', '$external_url', NOW())");
    }
    header("Location: admin.php?tab=articles");
    exit;
}

// Refresh all order statuses based on real elapsed time before computing stats
require __DIR__ . '/../order_status.php';
refresh_all_order_statuses($conn);

// 7. DASHBOARD STATS
$query_sales = mysqli_query($conn, "SELECT SUM(total_harga) as pendapatan FROM transactions WHERE MONTH(tanggal_transaksi) = MONTH(CURRENT_DATE()) AND YEAR(tanggal_transaksi) = YEAR(CURRENT_DATE())");
if($query_sales) {
    $sales_data = mysqli_fetch_assoc($query_sales);
    $total_sales = $sales_data['pendapatan'] ? $sales_data['pendapatan'] : 0;
} else { $total_sales = 0; }

$query_items = mysqli_query($conn, "SELECT SUM(total_item) as barang_laku FROM transactions");
if($query_items) {
    $items_data = mysqli_fetch_assoc($query_items);
    $total_items = $items_data['barang_laku'] ? $items_data['barang_laku'] : 0;
} else { $total_items = 0; }

// TAB ROUTING
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Garuda Merchant Console</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com"></script>
    <script id="tailwind-config">
    tailwind.config = { darkMode: "class", theme: { extend: { "colors": { "on-tertiary-fixed": "#1a1c1a", "inverse-surface": "#303030", "secondary-fixed": "#d2e5f6", "on-surface-variant": "#4f453b", "surface-container-lowest": "#ffffff", "surface-container": "#f0eded", "on-primary-fixed": "#2b1700", "on-primary-container": "#4f320d", "primary-container": "#c49a6c", "primary": "#7a582f", "surface-tint": "#7a582f", "outline-variant": "#d3c4b7", "on-secondary-fixed-variant": "#374956", "on-surface": "#1b1c1c", "error-container": "#ffdad6", "on-primary": "#ffffff", "surface-dim": "#dcd9d9", "tertiary": "#5e5f5d", "surface-container-high": "#eae8e7", "background": "#fbf9f8", "on-background": "#1b1c1c", "surface-variant": "#e4e2e1", "primary-fixed-dim": "#ecbe8e", "surface-bright": "#fbf9f8", "on-primary-fixed-variant": "#5f401a", "on-error": "#ffffff", "surface-container-low": "#f6f3f2", "on-secondary-container": "#536573", "secondary": "#4f616f", "surface": "#fbf9f8", "on-tertiary-container": "#373937", "on-secondary": "#ffffff", "tertiary-fixed": "#e3e2e0", "on-tertiary-fixed-variant": "#464745", "error": "#ba1a1a", "surface-container-highest": "#e4e2e1", "inverse-primary": "#ecbe8e", "primary-fixed": "#ffddba", "inverse-on-surface": "#f3f0f0", "on-tertiary": "#ffffff", "secondary-container": "#cfe2f3", "tertiary-container": "#a2a29f", "on-error-container": "#93000a", "outline": "#81756a", "on-secondary-fixed": "#0a1d29", "secondary-fixed-dim": "#b6c9d9", "tertiary-fixed-dim": "#c7c6c4" }, "borderRadius": { "DEFAULT": "1rem", "lg": "2rem", "xl": "3rem", "full": "9999px" }, "spacing": { "space-xs": "0.25rem", "space-md": "1rem", "margin": "2rem", "gutter-mobile": "1rem", "space-sm": "0.5rem", "space-xl": "2.5rem", "space-lg": "1.5rem", "margin-mobile": "1rem", "gutter": "1.5rem" }, "fontFamily": { "label-sm": ["Outfit"], "headline-xl-mobile": ["Outfit"], "body-sm": ["Outfit"], "headline-lg-mobile": ["Outfit"], "label-md": ["Outfit"], "body-md": ["Outfit"], "label-lg": ["Outfit"], "headline-md": ["Outfit"], "body-lg": ["Outfit"], "headline-sm": ["Outfit"], "headline-lg": ["Outfit"], "headline-xl": ["Outfit"] }, "fontSize": { "label-sm": ["11px", { "lineHeight": "14px", "letterSpacing": "0.04em", "fontWeight": "600" }], "headline-xl-mobile": ["30px", { "lineHeight": "38px", "letterSpacing": "-0.01em", "fontWeight": "600" }], "body-sm": ["13px", { "lineHeight": "18px", "letterSpacing": "0.01em", "fontWeight": "400" }], "headline-lg-mobile": ["24px", { "lineHeight": "32px", "letterSpacing": "-0.01em", "fontWeight": "600" }], "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.02em", "fontWeight": "500" }], "body-md": ["14px", { "lineHeight": "20px", "letterSpacing": "0.005em", "fontWeight": "400" }], "label-lg": ["14px", { "lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "600" }], "headline-md": ["22px", { "lineHeight": "30px", "letterSpacing": "-0.01em", "fontWeight": "500" }], "body-lg": ["16px", { "lineHeight": "24px", "letterSpacing": "0em", "fontWeight": "400" }], "headline-sm": ["18px", { "lineHeight": "26px", "letterSpacing": "0em", "fontWeight": "500" }], "headline-lg": ["30px", { "lineHeight": "38px", "letterSpacing": "-0.015em", "fontWeight": "600" }], "headline-xl": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "600" }] } } } }
    </script>
    <style>
        html, body { margin: 0; padding: 0; }
        body { overscroll-behavior: none; }
        main > :first-child { margin-top: 0 !important; }
        main > :last-child { margin-bottom: 0 !important; }
        ::-webkit-scrollbar { display: none; }
        aside { box-shadow: 2px 0 14px rgba(0,0,0,.04); }
        header { box-shadow: 0 2px 10px rgba(0,0,0,.04); }
        table { box-shadow: 0 2px 10px rgba(27,28,28,.04); border-radius: 12px; overflow: hidden; }
        button:not(:disabled) { box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        select, input[type="text"], input[type="number"], input[type="url"] { box-shadow: 0 1px 2px rgba(0,0,0,.04) inset; }
    </style>
</head>
<body class="bg-surface font-body-md text-on-surface antialiased">

<!-- SIDEBAR -->
<aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-low shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between">
    <div style="display:flex; flex-direction:column; gap:12px;">
        <div class="px-space-lg pt-5 pb-2 flex items-center gap-3">
            <img src="../Images/logo.png"
                 onerror="if(!this.dataset.t){this.dataset.t=1;this.src='../Images/logo.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='../Images/logo.jpeg';}"
                 alt="Toko Mainan Garuda"
                 class="w-10 h-10 rounded-xl object-cover shrink-0">
            <div class="flex flex-col min-w-0">
                <span class="font-headline-sm text-headline-sm text-on-surface font-semibold tracking-tight leading-tight truncate">Garuda Toys</span>
                <span class="font-label-sm text-label-sm text-primary uppercase tracking-wider leading-tight">Merchant Console</span>
            </div>
        </div>
        <div class="px-space-md" style="margin-top:0 !important;">
            <nav class="flex flex-col gap-1" style="margin-top:0 !important; padding-top:0 !important;">
                <a href="?tab=dashboard" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-full font-label-lg text-label-lg transition-all duration-200 <?= $active_tab == 'dashboard' ? 'bg-primary-container text-on-primary-container font-semibold shadow-[0_4px_14px_rgba(196,154,108,0.24)]' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' ?>">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span><span>Overview</span>
                </a>
                <a href="?tab=products" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-full font-label-lg text-label-lg transition-all duration-200 <?= ($active_tab == 'products' || $active_tab == 'add_product' || $active_tab == 'edit_product') ? 'bg-primary-container text-on-primary-container font-semibold shadow-[0_4px_14px_rgba(196,154,108,0.24)]' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' ?>">
                    <span class="material-symbols-outlined text-[20px]">inventory_2</span><span>Manage Products</span>
                </a>
                <a href="?tab=users" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-full font-label-lg text-label-lg transition-all duration-200 <?= $active_tab == 'users' ? 'bg-primary-container text-on-primary-container font-semibold shadow-[0_4px_14px_rgba(196,154,108,0.24)]' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' ?>">
                    <span class="material-symbols-outlined text-[20px]">group</span><span>Manage Users</span>
                </a>
                <a href="?tab=articles" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-full font-label-lg text-label-lg transition-all duration-200 <?= $active_tab == 'articles' ? 'bg-primary-container text-on-primary-container font-semibold shadow-[0_4px_14px_rgba(196,154,108,0.24)]' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' ?>">
                    <span class="material-symbols-outlined text-[20px]">article</span><span>Manage Articles</span>
                </a>
                <a href="?tab=transactions" class="flex items-center gap-space-sm px-space-md py-space-sm rounded-full font-label-lg text-label-lg transition-all duration-200 <?= $active_tab == 'transactions' ? 'bg-primary-container text-on-primary-container font-semibold shadow-[0_4px_14px_rgba(196,154,108,0.24)]' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' ?>">
                    <span class="material-symbols-outlined text-[20px]">receipt_long</span><span>Transactions</span>
                </a>
            </nav>
        </div>
    </div>
    <div class="p-space-lg flex flex-col gap-space-sm">
        <a class="flex items-center justify-between px-space-md py-space-sm rounded-full bg-surface-container text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface transition-all duration-200 font-label-md text-label-md" href="../home.php">
            <span class="flex items-center gap-space-xs"><span class="material-symbols-outlined text-[18px]">storefront</span><span>Visit Store</span></span>
            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
        </a>
        <div class="flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-highest text-on-surface-variant font-label-sm text-label-sm">
            <span class="w-2 h-2 rounded-full bg-[#4E9F3D]"></span><span>System Online • v2.4</span>
        </div>
    </div>
</aside>

<div class="pl-72">
    <!-- TOP NAVBAR -->
    <header class="fixed top-0 left-72 right-0 h-16 bg-surface/80 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40">
        <div class="h-16 w-full px-space-xl flex items-center justify-between gap-space-md">
            <div class="flex items-center flex-1 max-w-md">
                <div class="relative w-full flex items-center">
                    <span class="material-symbols-outlined absolute left-space-md text-on-surface-variant text-[20px]">search</span>
                    <input class="w-full h-11 pl-11 pr-space-md rounded-full bg-surface-container-lowest text-on-surface placeholder:text-on-surface-variant font-body-md text-body-md shadow-[0_2px_8px_rgba(0,0,0,0.02)] focus:outline-none focus:ring-2 focus:ring-primary-container transition-all" placeholder="Search transactions, products, articles..." type="text"/>
                </div>
            </div>
            <div class="flex items-center gap-space-md">
                <button class="relative p-space-xs text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low rounded-full transition-colors" type="button">
                    <span class="material-symbols-outlined text-[22px]">notifications</span>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-error rounded-full"></span>
                </button>
                <div class="flex items-center gap-space-sm px-space-md py-1.5 rounded-full bg-surface-container-low">
                    <div class="flex flex-col text-left">
                        <span class="font-label-md text-label-md text-on-surface font-semibold leading-tight">Hello, <?= explode(' ', $_SESSION['nama'])[0]; ?>!</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant leading-tight">System Admin</span>
                    </div>
                </div>
                <a class="flex items-center gap-space-xs px-space-md py-2 rounded-full bg-surface-container-low text-on-surface-variant hover:bg-error-container hover:text-on-error-container font-label-md text-label-md transition-colors" href="../logout.php">
                    <span class="material-symbols-outlined text-[18px]">logout</span><span>Logout</span>
                </a>
            </div>
        </div>
    </header>

    <main class="relative pt-16 w-full min-h-screen bg-surface">
        <div class="flex flex-col w-full">
            <!-- Ambient Glow -->
            <div class="absolute top-0 right-1/4 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
            <div class="absolute top-32 left-10 w-80 h-80 bg-secondary-container/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
            
            <div class="px-space-xl py-space-lg flex flex-col gap-space-lg max-w-[1600px] mx-auto w-full relative z-10">

                <?php
                switch ($active_tab) {
                    case 'products':
                        include 'tab_products.php';
                        break;
                    case 'add_product':
                        include 'tab_add_product.php';
                        break;
                    case 'edit_product':
                        include 'tab_edit_product.php';
                        break;
                    case 'users':
                        include 'tab_users.php';
                        break;
                    case 'articles':
                        include 'tab_articles.php';
                        break;
                    case 'transactions':
                        include 'tab_transactions.php';
                        break;
                    case 'dashboard':
                    default:
                        include 'tab_dashboard.php';
                        break;
                }
                ?>

            </div>
        </div>
    </main>
</div>

</body>
</html>