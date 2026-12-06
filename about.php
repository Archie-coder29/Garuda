<?php
session_start();
$CANONICAL_PATH = 'about';
$PAGE_TITLE = 'About Garuda Toys | Wooden Educational Toys';
$META_DESC = 'Meet Garuda Toys, an Indonesian wooden educational toy store. Contact us on WhatsApp or follow @garuda.toys on Instagram.';
$BASE = '';
$ACTIVE = 'about';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>
<?php include 'partials/customer_header.php'; ?>
<main class="min-h-screen pt-20">
  <div class="max-w-5xl mx-auto px-gutter py-space-xl">
    <h1 class="font-headline-xl text-headline-xl font-semibold mb-4">About Garuda Toys</h1>
    <section id="our-company" class="scroll-mt-24" aria-labelledby="our-company-title">
      <h2 id="our-company-title" class="font-headline-lg text-headline-lg font-semibold mb-2">Our Company</h2>
      <p class="max-w-2xl text-body-lg text-on-surface-variant leading-relaxed">Garuda Toys is an Indonesian toy store specializing in wooden educational toys. Our collection is handcrafted by Indonesian artisans and designed to help children explore, build skills, and learn through play with their families.</p>
    </section>
    <section class="mt-space-lg rounded-2xl bg-surface-container-low p-space-lg">
      <h2 class="font-headline-sm text-headline-sm font-semibold mb-3">Contact &amp; Social Media</h2>
      <div class="flex flex-wrap gap-3">
        <a class="rounded-full bg-primary text-on-primary px-5 py-2.5 font-semibold" href="https://wa.me/6289619729582" target="_blank" rel="noopener noreferrer">WhatsApp +62 896-1972-9582</a>
        <a class="rounded-full bg-surface-container-high text-on-surface px-5 py-2.5 font-semibold" href="https://www.instagram.com/garuda.toys?fqnt=MTc0ZGp2bG10Z3Q2bg==" target="_blank" rel="noopener noreferrer">Instagram @garuda.toys</a>
      </div>
    </section>
  </div>
</main>
<?php include 'partials/customer_footer.php'; ?>
<script src="assets/cart.js?v=3"></script>
</body>
</html>
