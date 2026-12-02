<?php
session_start();
require 'koneksi.php';

// A few featured products for the homepage
$featured = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 4");

$PAGE_TITLE = 'Toko Mainan Garuda - Wooden Educational Toys for Kids';
$META_DESC = 'A little place of wonder. Discover SNI-certified, non-toxic wooden educational and Montessori toys handcrafted by Indonesian artisans for every age.';
$META_KEYWORDS = 'wooden educational toys, Montessori wooden toys, non-toxic wooden toys for kids, Indonesian handcrafted toys, SNI certified toys, eco-friendly toys Indonesia';
$BASE = '';
$ACTIVE = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
<style>
  .hero-bg { background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('Images/hero.png') center/cover no-repeat; }
  .blob-1 { border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; }
  .blob-2 { border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%; }
  .blob-3 { border-radius: 50% 50% 20% 80% / 25% 80% 20% 75%; }
  .blob-big { border-radius: 50% 20% 40% 10% / 40% 40% 60% 50%; }
</style>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen pt-20">

<!-- HERO -->
<section class="hero-bg relative w-full" style="min-height: 72vh;">
  <div class="max-w-7xl mx-auto px-gutter h-full flex items-center" style="min-height:72vh;">
    <div class="max-w-xl py-space-xl">
      <h1 class="text-white font-headline-xl text-[52px] leading-tight font-semibold tracking-tight">A little place<br>of wonder</h1>
      <p class="text-white/90 font-body-lg mt-4 mb-8 max-w-md">Our goal is to create a safe and welcoming space where kids can play, learn, and grow.</p>
      <a href="shop.php" class="inline-flex items-center gap-2 bg-primary-container text-on-primary-container font-label-lg font-semibold px-7 py-3 rounded-full hover:bg-[#b3885b] hover:text-white transition-all shadow-lg">Play Today <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
    </div>
  </div>
</section>

<!-- PARTY GAMES -->
<section class="bg-surface-container-low py-space-xl">
  <div class="max-w-7xl mx-auto px-gutter grid grid-cols-1 md:grid-cols-2 gap-space-xl items-center">
    <div class="flex justify-center">
      <img src="Images/party-games.png" alt="Wooden educational party game toys for children" loading="lazy" class="w-full max-w-md h-[400px] object-cover blob-big shadow-sm">
    </div>
    <div class="flex flex-col gap-space-md">
      <h2 class="font-headline-xl text-[40px] font-semibold text-on-surface">First Purchase Discount 50%</h2>
      <div class="w-36 border-t-[3px] border-dotted border-outline-variant"></div>
      <p class="font-body-lg text-on-surface-variant leading-relaxed">Spark your child’s curiosity and reduce screen time with our modern interactive toys. Enjoy an exclusive 50% discount on your first order at Garuda Toys—valid across all educational collections!</p>
      <a href="shop.php" class="inline-flex items-center gap-2 w-max bg-secondary text-on-secondary font-label-lg font-semibold px-6 py-2.5 rounded-full hover:bg-[#384652] transition-all">Shop now</a>
    </div>
  </div>
</section>

<!-- OUR STORY (3 columns) -->
<section class="bg-surface py-space-xl">
  <div class="max-w-7xl mx-auto px-gutter grid grid-cols-1 md:grid-cols-3 gap-space-xl text-center">
    <a href="articles.php" class="flex flex-col items-center gap-4 group">
      <img src="Images/our story.png" alt="Our story - Indonesian handcrafted wooden toy makers" loading="lazy" class="w-56 h-44 object-cover blob-1 group-hover:scale-105 transition-transform">
      <h5 class="font-headline-sm text-on-surface font-medium border-b-[3px] border-dotted border-outline-variant pb-2">Our story</h5>
    </a>
    <a href="articles.php" class="flex flex-col items-center gap-4 group">
      <img src="Images/for every family.png" alt="Safe non-toxic wooden toys for every family" loading="lazy" class="w-56 h-44 object-cover blob-2 border-[3px] border-[#6ab0b3] p-1 group-hover:scale-105 transition-transform">
      <h5 class="font-headline-sm text-on-surface font-medium border-b-[3px] border-dotted border-outline-variant pb-2">For every family</h5>
    </a>
    <a href="articles.php" class="flex flex-col items-center gap-4 group">
      <img src="Images/friendly service.png" alt="Friendly service at Toko Mainan Garuda toy store" loading="lazy" class="w-56 h-44 object-cover blob-3 group-hover:scale-105 transition-transform">
      <h5 class="font-headline-sm text-on-surface font-medium border-b-[3px] border-dotted border-outline-variant pb-2">Friendly service</h5>
    </a>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="bg-surface-container-low py-space-xl">
  <div class="max-w-7xl mx-auto px-gutter flex flex-col gap-space-lg">
    <div class="flex items-end justify-between">
      <h2 class="font-headline-lg text-headline-lg text-on-surface font-semibold">Our finest selection</h2>
      <a href="shop.php" class="font-label-lg text-primary font-semibold hover:underline flex items-center gap-1">View all <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-space-md">
      <?php if ($featured && mysqli_num_rows($featured) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($featured)):
        $img = !empty($row['gambar']) ? 'Images/' . $row['gambar'] : 'Images/logo.jpg';
      ?>
      <a href="product/detail.php?id=<?= $row['id'] ?>" class="group flex flex-col bg-surface-container-lowest rounded-2xl p-3 shadow-[0_10px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_14px_40px_rgba(74,92,106,0.08)] transition-all">
        <div class="w-full aspect-square rounded-xl overflow-hidden bg-surface-container-low mb-2">
          <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($row['nama_produk']) ?> - <?= htmlspecialchars($row['kategori']) ?> wooden educational toy" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" onerror="this.src='Images/logo.jpg'">
        </div>
        <span class="font-body-md font-semibold text-on-surface group-hover:text-primary line-clamp-1"><?= htmlspecialchars($row['nama_produk']) ?></span>
        <span class="font-headline-sm text-[15px] font-bold text-on-surface">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
      </a>
      <?php endwhile; ?>
      <?php else: ?>
      <p class="col-span-full text-center text-on-surface-variant py-10">No products available yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="relative bg-surface py-space-xl overflow-hidden">
  <div class="absolute top-[20%] left-[15%] w-0 h-0 border-l-[40px] border-r-[40px] border-b-[70px] border-l-transparent border-r-transparent border-b-primary-container rotate-[30deg] opacity-80"></div>
  <div class="absolute top-[25%] right-[18%] w-14 h-14 rounded-full bg-secondary"></div>
  <div class="absolute bottom-[15%] left-[22%] w-8 h-8 rounded-full bg-primary-container"></div>
  <div class="absolute top-[15%] right-[10%] w-12 h-12 bg-primary-container rotate-45"></div>
  <div class="max-w-7xl mx-auto px-gutter relative z-10 text-center flex flex-col items-center gap-4">
    <h2 class="font-headline-xl text-[44px] font-semibold text-on-surface leading-tight">2,000 families<br>found the perfect toy at our store.</h2>
    <p class="font-body-lg text-on-surface-variant">Find the perfect toy and shop with confidence every day</p>
    <a href="shop.php" class="inline-flex items-center gap-2 bg-primary-container text-on-primary-container font-label-lg font-semibold px-8 py-3 rounded-xl hover:bg-[#b3885b] hover:text-white transition-all">Shop Now</a>
  </div>
</section>

</main>

<?php include 'partials/customer_footer.php'; ?>

<script src="assets/cart.js"></script>
</body>
</html>
