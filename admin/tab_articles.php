<?php
session_start();
require '../koneksi.php';

// 1. AUTHORIZATION CHECK
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}
$user_id =$_SESSION['user_id'];
$cek_admin = mysqli_query($conn, "SELECT role FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($cek_admin);

if (strtolower($user_data['role']) !== 'admin') {
    die("<h2 style='text-align:center; margin-top:50px;'>Access Denied. You are not an Admin!</h2>");
}

// Auto-ensure tables & alt_gambar columns exist safely (PHP 8+ exception-safe)
try {
    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS articles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        judul VARCHAR(255) NOT NULL,
        slug VARCHAR(255) DEFAULT NULL,
        kategori VARCHAR(100) DEFAULT NULL,
        penulis VARCHAR(100) DEFAULT NULL,
        tags VARCHAR(255) DEFAULT NULL,
        gambar VARCHAR(255) DEFAULT 'default_article.jpg',
        alt_gambar VARCHAR(255) DEFAULT NULL,
        konten LONGTEXT,
        status VARCHAR(50) DEFAULT 'draft',
        external_url VARCHAR(500) DEFAULT NULL,
        tanggal_rilis DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $chk_alt_prod = mysqli_query($conn, "SHOW COLUMNS FROM products LIKE 'alt_gambar'");
    if ($chk_alt_prod && mysqli_num_rows($chk_alt_prod) === 0) {
        mysqli_query($conn, "ALTER TABLE products ADD COLUMN alt_gambar VARCHAR(255) DEFAULT NULL AFTER gambar");
    }

    $chk_alt_art = mysqli_query($conn, "SHOW COLUMNS FROM articles LIKE 'alt_gambar'");
    if ($chk_alt_art && mysqli_num_rows($chk_alt_art) === 0) {
        mysqli_query($conn, "ALTER TABLE articles ADD COLUMN alt_gambar VARCHAR(255) DEFAULT NULL AFTER gambar");
    }
} catch (Throwable $e) {
    // Abaikan jika user DB tidak punya hak ALTER/CREATE agar halaman tetap jalan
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
if (isset($_POST['add_product'])) {$nama      = mysqli_real_escape_string($conn,$_POST['product_name']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['category']);$usia      = mysqli_real_escape_string($conn, isset($_POST['usia']) ? $_POST['usia'] : '');$harga     = str_replace('.', '', $_POST['price']);$stok      = (int)$_POST['stock'];$deskripsi = mysqli_real_escape_string($conn,$_POST['description']);
    $alt_raw   = isset($_POST['alt_gambar']) ? trim($_POST['alt_gambar']) : '';$alt_sql   = mysqli_real_escape_string($conn,$alt_raw !== '' ? $alt_raw :$_POST['product_name']);

    $gambar = 'default.jpg';

    if (isset($_FILES['product_image']) &&$_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file =$_FILES['product_image'];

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
        $finfo = finfo_open(FILEINFO_MIME_TYPE);$mime = finfo_file($finfo,$file['tmp_name']);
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

        if (!move_uploaded_file($file['tmp_name'], $upload_dir .$new_name)) {
            header("Location: admin.php?tab=add_product&upload_error=" . urlencode("Failed to save file to the server."));
            exit;
        }
        $gambar =$new_name;
    }

    $gambar_sql = mysqli_real_escape_string($conn,$gambar);
    mysqli_query($conn, "INSERT INTO products (nama_produk, kategori, usia, harga, deskripsi, stok, gambar, alt_gambar) VALUES ('$nama', '$kategori', '$usia', '$harga', '$deskripsi', '$stok', '$gambar_sql', '$alt_sql')");
    header("Location: admin.php?tab=products");
    exit;
}

// 4b. PROCESS UPDATE PRODUCT (EDIT)
if (isset($_POST['update_product'])) {$id_edit   = (int)$_POST['product_id'];$nama      = mysqli_real_escape_string($conn,$_POST['product_name']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['category']);$usia      = mysqli_real_escape_string($conn, isset($_POST['usia']) ? $_POST['usia'] : '');$harga     = str_replace('.', '', $_POST['price']);$stok      = (int)$_POST['stock'];$deskripsi = mysqli_real_escape_string($conn,$_POST['description']);
    $alt_raw   = isset($_POST['alt_gambar']) ? trim($_POST['alt_gambar']) : '';$alt_sql   = mysqli_real_escape_string($conn,$alt_raw !== '' ? $alt_raw :$_POST['product_name']);

    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM products WHERE id = '$id_edit'"));
    $gambar = ($old && !empty($old['gambar'])) ?$old['gambar'] : 'default.jpg';

    if (isset($_FILES['product_image']) &&$_FILES['product_image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file =$_FILES['product_image'];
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
        $finfo = finfo_open(FILEINFO_MIME_TYPE);$mime = finfo_file($finfo,$file['tmp_name']);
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
        if (!move_uploaded_file($file['tmp_name'], $upload_dir .$new_name)) {
            header("Location: " . $redirect_err . urlencode("Failed to save file to the server."));
            exit;
        }
        $gambar =$new_name;
    }

    $gambar_sql = mysqli_real_escape_string($conn,$gambar);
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

// 6. PROCESS SAVE ARTICLE (ADD / EDIT) + COVER UPLOAD & SEO