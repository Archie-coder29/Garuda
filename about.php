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
<link rel="stylesheet" href="assets/about.css?v=<?= filemtime(__DIR__ . '/assets/about.css') ?>">
</head>
<body class="about-page bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>
<?php include 'partials/customer_header.php'; ?>
<main class="about-content">
  <section id="our-company" class="about-hero" aria-labelledby="our-company-title">
    <div class="about-hero-copy">
      <h1 id="our-company-title">Helping Children Learn Through Hands-On Play</h1>
      <p>Garuda Toys is an Indonesian educational toy store. We bring together wooden toys handcrafted by local artisans and practical play ideas to help families make more time for screen-free play. Our collection gives children ways to explore, build, and learn together at home.</p>
      <div class="about-hero-actions">
        <a class="about-button" href="#contact">Contact Us <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
    <div class="about-hero-image">
      <img src="Images/about-garuda-logo.webp" width="655" height="432" alt="Garuda Toys logo" fetchpriority="high">
    </div>
  </section>

  <section class="about-values" aria-label="Our values">
    <section class="about-value">
      <span class="about-value-icon about-value-icon-quality" aria-hidden="true"></span>
      <h2>Quality and Safety</h2>
      <p>We select toys for hands-on play. Check the recommended age, materials, and any safety certification shown in the product details when choosing a toy.</p>
    </section>
    <section class="about-value">
      <span class="about-value-icon about-value-icon-skill" aria-hidden="true"></span>
      <h2>Chosen by Age and Skill</h2>
      <p>Browse by age or by the skills your child enjoys practicing. Find toys for sensory exploration, fine and gross motor play, and problem-solving.</p>
    </section>
    <section class="about-value">
      <span class="about-value-icon about-value-icon-guide" aria-hidden="true"></span>
      <h2>Practical Play Guides</h2>
      <p>Our articles share simple activities and toy-buying guidance that parents can use during everyday play at home.</p>
    </section>
  </section>

  <section id="contact" class="about-contact" aria-labelledby="about-contact-title">
    <h2 id="about-contact-title">Need Help Choosing a Toy?</h2>
    <p>Tell us your child’s age, interests, and budget. We can help you compare options from the collection.</p>
    <div class="about-contact-links">
      <a class="about-contact-card" href="https://wa.me/6289619729582" target="_blank" rel="noopener noreferrer">
        <img src="Images/brand-whatsapp.png" width="96" height="96" alt="" loading="lazy">
        <span><strong>Chat on WhatsApp</strong><small>+62 896-1972-9582</small></span>
        <span class="about-contact-arrow" aria-hidden="true">&nearr;</span>
      </a>
      <a class="about-contact-card" href="https://www.instagram.com/garuda.toys/" target="_blank" rel="noopener noreferrer">
        <img src="Images/brand-instagram.png" width="96" height="96" alt="" loading="lazy">
        <span><strong>Follow us on Instagram</strong><small>@garuda.toys</small></span>
        <span class="about-contact-arrow" aria-hidden="true">&nearr;</span>
      </a>
    </div>
  </section>
</main>
<?php include 'partials/customer_footer.php'; ?>
<script src="assets/cart.js?v=3"></script>
</body>
</html>
