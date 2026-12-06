<?php
session_start();
require 'koneksi.php';
require 'partials/site.php';

// A few featured products for the homepage
$featured = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 4");

$CANONICAL_PATH = '';
$STRUCTURED_DATA = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Garuda Toys',
    'url' => site_url(),
    'logo' => site_url('Images/logo.jpg'),
    'sameAs' => ['https://www.instagram.com/garuda.toys/'],
];
$PAGE_TITLE = 'Educational Toys, Play Sets & Games for Kids | Garuda Toys';
$META_DESC = 'Shop educational toys for kids at Garuda Toys. Browse wooden toys, play sets, and games by age or skill, from sensory play to building and problem-solving.';
$META_KEYWORDS = 'wooden educational toys, Montessori wooden toys, non-toxic wooden toys for kids, Indonesian handcrafted toys, SNI certified toys, eco-friendly toys Indonesia';
$BASE = '';
$ACTIVE = 'home';
$USE_HOME_STYLES = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
<style>
  .home-hero { min-height: 72vh; background-color: #4f453b; }
  .home-hero-image, .home-hero-image::after { position: absolute; inset: 0; }
  .home-hero-image::after { content: ''; background: rgba(0, 0, 0, .4); }
  .home-hero-image img { width: 100%; height: 100%; object-fit: cover; }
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
<section class="home-hero relative w-full">
  <picture class="home-hero-image">
    <source media="(width >= 768px)" srcset="Images/home-hero.webp" width="1600" height="704">
    <img src="Images/home-hero-mobile.webp" width="900" height="396" alt="Puzzle and board games" fetchpriority="high">
  </picture>
  <div class="relative max-w-7xl mx-auto px-gutter h-full flex items-center" style="min-height:72vh;">
    <div class="max-w-xl py-space-xl">
      <h1 class="text-white font-headline-xl text-[38px] sm:text-[52px] leading-tight font-semibold tracking-tight">Educational Toys<br> by Garuda Toys</h1>
      <p class="text-white/90 font-body-lg mt-4 mb-8 max-w-md">Find wooden toys, play sets, and games for hands-on play. Browse by age or choose toys that build fine motor, sensory, or thinking skills.</p>
      <a href="shop" class="inline-flex items-center gap-2 bg-primary-container text-on-primary-container font-label-lg font-semibold px-7 py-3 rounded-full hover:bg-[#b3885b] hover:text-white transition-all shadow-lg">Browse toys <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
    </div>
  </div>
</section>

<!-- PARTY GAMES -->
<section class="bg-surface-container-low py-space-xl">
  <div class="max-w-7xl mx-auto px-gutter grid grid-cols-1 md:grid-cols-2 gap-space-xl items-center">
    <div class="flex justify-center">
      <img src="Images/home-party-games.webp" width="900" height="530" alt="Child choosing a toy" loading="lazy" decoding="async" class="w-full max-w-md h-[400px] object-cover blob-big shadow-sm">
    </div>
    <div class="flex flex-col gap-space-md">
      <h2 class="font-headline-xl text-[40px] font-semibold text-on-surface">First Purchase Discount 50%</h2>
      <div class="w-36 border-t-[3px] border-dotted border-outline-variant"></div>
      <p class="font-body-lg text-on-surface-variant leading-relaxed">Get 50% off your first Garuda Toys order. The discount applies to all educational toy collections.</p>
      <a href="shop" class="inline-flex items-center gap-2 w-max bg-secondary text-on-secondary font-label-lg font-semibold px-6 py-2.5 rounded-full hover:bg-[#384652] transition-all">Shop now</a>
    </div>
  </div>
</section>

<!-- OUR STORY, VISION, AND MISSION -->
<section class="bg-surface py-space-xl" aria-label="About Garuda Toys">
  <div class="max-w-7xl mx-auto px-gutter grid grid-cols-1 md:grid-cols-3 gap-space-xl text-center">
    <div class="flex flex-col items-center gap-4">
      <img src="Images/home-our-story.webp" width="448" height="247" alt="Painted wooden block" loading="lazy" decoding="async" class="w-56 h-44 object-cover blob-1">
      <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold border-b-[3px] border-dotted border-outline-variant pb-2"><a href="about" class="hover:text-primary">Our Story</a></h2>
      <p class="max-w-md text-on-surface-variant leading-relaxed">We started Garuda Toys to help busy parents find ways to keep children engaged away from screens. We brought together a curated selection of educational toys and practical play ideas to make it easier for Indonesian families to choose toys and enjoy playing together.</p>
    </div>
    <div class="flex flex-col items-center gap-4">
      <img src="Images/home-for-every-family.webp" width="448" height="306" alt="Board games" loading="lazy" decoding="async" class="w-56 h-44 object-cover blob-2 border-[3px] border-[#6ab0b3] p-1">
      <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold border-b-[3px] border-dotted border-outline-variant pb-2">Our Vision</h2>
      <p class="max-w-md text-on-surface-variant leading-relaxed">We aim to become Indonesia’s most trusted source for parenting guidance and educational toys, helping families make safe, hands-on, screen-free play a part of everyday life in the early years.</p>
    </div>
    <div class="flex flex-col items-center gap-4">
      <img src="Images/home-friendly-service.webp" width="448" height="280" alt="Plush rabbit" loading="lazy" decoding="async" class="w-56 h-44 object-cover blob-3">
      <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold border-b-[3px] border-dotted border-outline-variant pb-2">Our Mission</h2>
      <p class="max-w-md text-on-surface-variant leading-relaxed">We help parents choose toys with confidence. We share practical parenting guides and curate toys by age and skill, so families can find activities that fit their child’s stage of development.</p>
    </div>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="bg-surface-container-low py-space-xl">
  <div class="max-w-7xl mx-auto px-gutter flex flex-col gap-space-lg">
    <div class="flex items-end justify-between">
      <h2 class="font-headline-lg text-headline-lg text-on-surface font-semibold">Our finest selection</h2>
      <a href="shop" class="font-label-lg text-primary font-semibold hover:underline flex items-center gap-1">View all toys <span aria-hidden="true" class="material-symbols-outlined text-[18px]">arrow_forward</span></a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 md:gap-space-md">
      <?php if ($featured && mysqli_num_rows($featured) > 0): ?>
      <?php $idx = 0; while ($row = mysqli_fetch_assoc($featured)): ?>
      <?php include 'partials/product_card.php'; $idx++; ?>
      <?php endwhile; ?>
      <?php else: ?>
      <p class="col-span-full text-center text-on-surface-variant py-10">No products available yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="bg-surface py-space-xl" aria-labelledby="toy-guide">
  <div class="max-w-7xl mx-auto px-gutter">
    <h2 id="toy-guide" class="font-headline-lg text-headline-lg font-semibold">How to choose an educational toy</h2>
    <div class="mt-space-md grid gap-space-lg md:grid-cols-3">
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">Start with the age range</h3>
        <p class="mt-2 text-on-surface-variant">Use the age filter in Shop to narrow down the catalog. On the product page, check the recommended age and read the description to see if the pieces and activities suit the child.</p>
      </div>
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">Pick an activity they enjoy</h3>
        <p class="mt-2 text-on-surface-variant">For a child who likes to build, look for pieces they can stack or fit together. For a child who enjoys puzzles, try a sorting or matching game. You can also browse sensory, fine motor, gross motor, and cognitive toys.</p>
      </div>
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">Compare before you buy</h3>
        <p class="mt-2 text-on-surface-variant">Save a few options to your Wishlist, then compare the photos, age ranges, prices, and availability. If you are buying a gift, start with something the child can play with alongside a family member.</p>
      </div>
    </div>
  </div>
</section>

<section class="bg-surface-container-low py-space-xl" aria-labelledby="toy-shopping-guide">
  <div class="max-w-7xl mx-auto px-gutter">
    <h2 id="toy-shopping-guide" class="font-headline-lg text-headline-lg font-semibold">Toy shopping questions</h2>
    <div class="mt-space-md grid gap-space-lg md:grid-cols-2">
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">What can I choose for a child who likes building?</h3>
        <p class="mt-2 text-on-surface-variant">Stacking toys and building blocks give children several ways to use the same pieces. They can copy a simple tower, build a bridge for a toy vehicle, or sort the blocks before starting a new design. Check the product photos for the size and shape of the pieces. Think about whether the child prefers building independently or sharing pieces with a sibling.</p>
      </div>
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">What suits a child who enjoys puzzles?</h3>
        <p class="mt-2 text-on-surface-variant">A picture puzzle gives the child a scene to work toward. A matching or sorting game gives them a shorter task they can repeat with different pieces. Look at the number and size of the pieces before choosing. For a gift, choose a theme the child already enjoys so you can talk about the pictures or characters as you play together.</p>
      </div>
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">What works for play with the whole family?</h3>
        <p class="mt-2 text-on-surface-variant">Look for a game with rules you can explain in a few minutes. Younger players can help sort pieces or move a token while older players take turns reading the rules. When comparing games, check the suggested age and, when available, the number of players and time needed for a round. That helps you choose between a quick activity and a longer game night.</p>
      </div>
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">How do I choose a gift for a younger child?</h3>
        <p class="mt-2 text-on-surface-variant">Ask the parent or caregiver about the child's age, interests, and toys they already use. Look at the recommended age on the product page and check whether the set includes small pieces or needs adult supervision. A toy that fits an existing interest, such as sorting shapes or making up stories, is easier to introduce during a short play session.</p>
      </div>
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">What should I check before placing an order?</h3>
        <p class="mt-2 text-on-surface-variant">Open the product page to review the images, price, recommended age, and current stock. Check what comes in the set so you know which pieces are included. If a photo shows several items together, use the product description to confirm what you will receive. Compare the total in your cart with your budget, including any delivery cost shown at checkout. For a gift, double-check the delivery address and order details before paying.</p>
      </div>
      <div>
        <h3 class="font-headline-sm text-headline-sm font-semibold">Can I compare toys before I decide?</h3>
        <p class="mt-2 text-on-surface-variant">Save the products you are considering to your Wishlist. When you return, compare the activities the child can do with each one. For example, a stacker gives them pieces to fit together in order, while a block set lets them build something different each time. Once you have picked a toy, add it to your cart and review the quantity before checkout.</p>
      </div>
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
    <h2 class="font-headline-xl text-[44px] font-semibold text-on-surface leading-tight">2,000 families<br> found the perfect toy at our store.</h2>
    <p class="font-body-lg text-on-surface-variant">Find the perfect toy and shop with confidence every day</p>
    <a href="shop" class="inline-flex items-center gap-2 bg-primary-container text-on-primary-container font-label-lg font-semibold px-8 py-3 rounded-xl hover:bg-[#b3885b] hover:text-white transition-all">Shop Now</a>
  </div>
</section>

</main>

<?php include 'partials/customer_footer.php'; ?>

<script src="assets/cart.js?v=3" defer></script>
</body>
</html>
