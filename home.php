<?php
session_start();
require 'koneksi.php';
require 'partials/site.php';
require_once 'partials/routes.php';
require_once 'partials/faq_articles.php';
require 'partials/store_videos.php';

$homeFaq = require 'partials/home_faq.php';
$faqRecommendations = faq_articles_for_home($conn, $homeFaq);

// A few featured products for the homepage
$featured = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 4");
$featuredArticle = null;
try {
    $articleResult = mysqli_query($conn, "SELECT * FROM articles
        WHERE LOWER(status) = 'published' AND (external_url IS NULL OR TRIM(external_url) = '')
        ORDER BY tanggal_rilis DESC, id DESC LIMIT 1");
    $featuredArticle = $articleResult ? mysqli_fetch_assoc($articleResult) : null;
} catch (mysqli_sql_exception $error) {
    error_log('Could not load the featured homepage article: ' . $error->getMessage());
}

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
$screenTimeArticlePath = 'news/impact-of-gadget-use-on-early-childhood';
$videoArticles = store_video_article_links($conn);
$screenTimeVideoArticle = $videoArticles['reduce-screen-time-for-kids'] ?? $videoArticles['impact-of-gadget-use-on-early-childhood'] ?? null;
$playtimeVideoArticle = $videoArticles['playtime-social-communication-skills'] ?? null;
$videoLinks = [
    'building-blocks' => ['product/2-balok-susun-edukatif', 'View building blocks'],
    'screen-free-play' => [$screenTimeVideoArticle ?? 'news', $screenTimeVideoArticle ? 'Read the screen time guide' : 'Browse parenting guides'],
    'animal-jumping' => [$playtimeVideoArticle ?? 'shop', $playtimeVideoArticle ? 'Read about play and social skills' : 'Explore the toy collection'],
];
$heroSlides = [
    [
        'image' => 'home-banner-wooden-toys.webp', 'width' => 1376, 'height' => 768,
        'alt' => 'Wooden rainbow and puzzles', 'title' => 'Gift the Joy of Learning',
        'description' => 'Find wooden toys, play sets, and games for hands-on play. Browse by age or choose toys that build fine motor, sensory, or thinking skills.',
        'href' => 'shop', 'link' => 'Browse toys',
    ],
    [
        'image' => 'home-banner-playing-together.webp', 'width' => 1376, 'height' => 768,
        'alt' => 'Adult and child playing together', 'title' => 'Make time for play together',
        'description' => 'Explore how gadget use can affect young children and find practical ideas for making more room for screen-free play at home.',
        'href' => $screenTimeArticlePath, 'link' => 'Read screen time article', 'linkSlide' => true,
    ],
    [
        'image' => 'home-banner-building-blocks.webp', 'width' => 1376, 'height' => 768,
        'alt' => 'Child stacking colorful blocks', 'title' => 'Build, stack, and explore',
        'description' => 'Find toys that give children different ways to play with the same pieces. Browse by age and skill to find a set they can build with again and again.',
        'href' => 'shop', 'link' => 'Explore educational toys',
    ],
];
$collections = [
    ['Sensory Skills', 'mainan musik.jpg.jpeg', 510, 510, 'Musical activity table'],
    ['Fine Motor Skills', 'Donat Kerucut.jpg.jpeg', 516, 387, 'Colorful stacking rings'],
    ['Gross Motor Skills', 'animal jumping.jpg.jpeg', 447, 447, 'Bouncy animal toy'],
    ['Cognitive', 'blok plastik.jpg.jpeg', 562, 355, 'Child fitting blocks together'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'partials/head.php'; ?>
<link rel="stylesheet" href="assets/home-motion.css?v=<?= filemtime(__DIR__ . '/assets/home-motion.css') ?>">
<link rel="stylesheet" href="assets/store-videos.css?v=<?= filemtime(__DIR__ . '/assets/store-videos.css') ?>">
</head>
<body class="home-page bg-background font-body-md text-body-md text-on-surface antialiased">
<script>window.BASE = ''; window.IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;</script>

<?php include 'partials/customer_header.php'; ?>

<main class="w-full bg-background min-h-screen store-header-offset">

<!-- HERO -->
<section class="home-carousel" aria-label="Featured at Garuda Toys" aria-roledescription="carousel" data-home-carousel>
  <div class="home-carousel-window">
    <div class="home-holiday-garland" aria-hidden="true">
      <span class="home-holiday-swag"><i class="home-holiday-drop"></i></span>
      <span class="home-holiday-swag"><i class="home-holiday-drop"></i></span>
      <span class="home-holiday-swag"><i class="home-holiday-drop"></i></span>
      <span class="home-holiday-swag"><i class="home-holiday-drop"></i></span>
    </div>
    <div class="home-carousel-track">
      <?php foreach ($heroSlides as $index => $slide): ?>
        <?php $heading = $index === 0 ? 'h1' : 'h2'; ?>
        <div class="home-slide" role="group" aria-roledescription="slide" aria-label="<?= $index + 1 ?> of <?= count($heroSlides) ?>"<?= $index === 0 ? '' : ' aria-hidden="true" inert' ?>>
          <picture class="home-slide-photo">
            <?php if ($index !== 0): ?>
              <template>
            <?php endif; ?>
            <img src="Images/<?= htmlspecialchars($slide['image']) ?>" width="<?= $slide['width'] ?>" height="<?= $slide['height'] ?>" alt="<?= htmlspecialchars($slide['alt']) ?>" <?= $index === 0 ? 'fetchpriority="high"' : 'decoding="async"' ?>>
            <?php if ($index !== 0): ?>
              </template>
            <?php endif; ?>
          </picture>
          <div class="home-slide-copy">
            <<?= $heading ?> class="home-slide-title"><?= htmlspecialchars($slide['title']) ?></<?= $heading ?>>
            <p><?= htmlspecialchars($slide['description']) ?></p>
            <a class="home-slide-link<?= empty($slide['linkSlide']) ? '' : ' home-slide-link-full' ?>" href="<?= htmlspecialchars($slide['href']) ?>"><?= htmlspecialchars($slide['link']) ?> <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="home-carousel-controls" role="group" aria-label="Slide controls" hidden>
    <button type="button" data-carousel-prev aria-label="Previous slide"><span aria-hidden="true">&#8249;</span></button>
    <button type="button" data-carousel-next aria-label="Next slide"><span aria-hidden="true">&#8250;</span></button>
    <span class="home-carousel-announcement" aria-live="polite" aria-atomic="true"></span>
  </div>
</section>

<section id="favorite-collections" class="home-store-section" aria-labelledby="collections-title">
  <h2 id="collections-title" class="home-store-title" data-home-reveal>Favorite Collections</h2>
  <div class="home-collection-grid">
    <?php foreach ($collections as [$label, $file, $width, $height, $alt]): ?>
      <a class="home-collection-card" href="shop?<?= htmlspecialchars(http_build_query(['kategori' => $label])) ?>" data-home-reveal>
        <img src="<?= htmlspecialchars(catalog_image_path($file)) ?>" width="<?= $width ?>" height="<?= $height ?>" alt="<?= htmlspecialchars($alt) ?>" loading="lazy" decoding="async">
        <span><?= htmlspecialchars($label) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section id="first-purchase" class="home-store-section" aria-labelledby="first-purchase-title">
  <div class="home-promo" data-home-reveal>
    <div class="home-promo-copy">
      <h2 id="first-purchase-title">First Purchase Discount 50%</h2>
      <p>Get 50% off your first Garuda Toys order. The discount applies to all educational toy collections.</p>
      <a href="shop" class="home-slide-link">Shop the collection <span aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="home-promo-photo">
      <img src="Images/home-promo-first-purchase.webp" width="1040" height="580" alt="Parent and child browsing wooden toys" loading="lazy" decoding="async">
      <span class="home-promo-ribbon" aria-hidden="true">50% OFF</span>
      <div class="home-holiday-garland home-holiday-garland-compact" aria-hidden="true">
        <span class="home-holiday-swag"><i class="home-holiday-drop"></i></span>
        <span class="home-holiday-swag"><i class="home-holiday-drop"></i></span>
      </div>
    </div>
  </div>
</section>

<section id="garuda-launch-video" class="home-store-section store-video-section" aria-labelledby="garuda-launch-heading">
  <div class="store-video-feature">
    <div class="store-video-feature-copy">
      <h2 id="garuda-launch-heading">Garuda Toys <span>Website Launch</span></h2>
      <p class="store-video-copy"><?= htmlspecialchars(STORE_VIDEOS['garuda-launch']['description']) ?></p>
      <a class="store-video-feature-cta" href="shop">Explore the toy collection <span aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="store-video-feature-media">
      <?php render_store_video('garuda-launch'); ?>
    </div>
  </div>
</section>

<section id="video-hub" class="home-store-section store-video-section" aria-labelledby="video-hub-heading">
  <h2 id="video-hub-heading" class="store-video-heading">Watch the Toys in Action</h2>
  <div class="store-video-grid">
    <?php foreach ($videoLinks as $videoKey => [$href, $linkLabel]): $video = STORE_VIDEOS[$videoKey]; ?>
    <figure id="<?= htmlspecialchars($videoKey) ?>-video" class="store-video-section store-video-card">
      <?php render_store_video($videoKey); ?>
      <figcaption>
        <h3><?= htmlspecialchars($video['title']) ?></h3>
        <p class="store-video-copy"><?= htmlspecialchars($video['description']) ?></p>
        <a class="store-video-link" href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($linkLabel) ?> <span aria-hidden="true">&rarr;</span></a>
      </figcaption>
    </figure>
    <?php endforeach; ?>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section id="featured-toys" class="home-store-section" aria-labelledby="featured-toys-title">
  <div class="home-featured-heading" data-home-reveal>
    <h2 id="featured-toys-title" class="font-headline-lg text-headline-lg text-on-surface font-semibold">Our Finest Selection</h2>
    <a href="shop" class="font-label-lg text-primary font-semibold hover:underline flex items-center gap-1">View all toys <span aria-hidden="true">&rarr;</span></a>
  </div>
  <div class="home-product-grid grid grid-cols-2 md:grid-cols-4 gap-3.5 md:gap-space-md">
    <?php if ($featured && mysqli_num_rows($featured) > 0): ?>
      <?php $idx = 0; while ($row = mysqli_fetch_assoc($featured)): ?>
        <?php include 'partials/product_card.php'; $idx++; ?>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="col-span-full text-center text-on-surface-variant py-10" data-home-reveal>No products available yet.</p>
    <?php endif; ?>
  </div>
</section>

<?php if ($featuredArticle): ?>
  <?php
  $articleImage = catalog_image_path($featuredArticle['gambar']);
  $articleAlt = trim($featuredArticle['alt_gambar'] ?? '') ?: $featuredArticle['judul'];
  if ($articleImage === 'Images/logo.jpg') {
      $articleImage = catalog_image_path('blok plastik.jpg.jpeg');
      $articleAlt = $articleImage === 'Images/logo.jpg' ? 'Garuda Toys' : 'Child playing with colorful building blocks';
  }
  ?>
  <aside class="home-store-section" aria-label="Featured parenting article" data-home-reveal>
    <a class="home-article-card" href="<?= htmlspecialchars(article_path($featuredArticle)) ?>">
      <div class="home-article-photo"><img src="<?= htmlspecialchars($articleImage) ?>" alt="<?= htmlspecialchars($articleAlt) ?>" loading="lazy" decoding="async"></div>
      <div class="home-article-copy">
        <h2><?= htmlspecialchars($featuredArticle['judul']) ?></h2>
        <span>Read the article <span aria-hidden="true">&rarr;</span></span>
      </div>
    </a>
  </aside>
<?php endif; ?>

<!-- OUR STORY, VISION, AND MISSION -->
<section class="home-brand-section bg-surface py-space-xl" aria-label="About Garuda Toys">
  <div class="home-brand-list max-w-7xl mx-auto px-gutter grid grid-cols-1 md:grid-cols-3 gap-space-xl text-center">
    <div class="flex flex-col items-center gap-4" data-home-reveal>
      <img src="Images/home-brand-story.webp" width="640" height="477" alt="Parent and child building a wooden tower" loading="lazy" decoding="async" class="home-brand-photo">
      <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold border-b-[3px] border-dotted border-outline-variant pb-2"><a href="about" class="hover:text-primary">Our Story</a></h2>
      <p class="max-w-md text-on-surface-variant leading-relaxed">We started Garuda Toys to help busy parents find ways to keep children engaged away from screens. We brought together a curated selection of educational toys and practical play ideas to make it easier for Indonesian families to choose toys and enjoy playing together.</p>
    </div>
    <div class="flex flex-col items-center gap-4" data-home-reveal>
      <img src="Images/home-brand-vision.webp" width="640" height="477" alt="Wooden train and building blocks" loading="lazy" decoding="async" class="home-brand-photo">
      <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold border-b-[3px] border-dotted border-outline-variant pb-2">Our Vision</h2>
      <p class="max-w-md text-on-surface-variant leading-relaxed">We aim to become Indonesia’s most trusted source for parenting guidance and educational toys, helping families make safe, hands-on, screen-free play a part of everyday life in the early years.</p>
    </div>
    <div class="flex flex-col items-center gap-4" data-home-reveal>
      <img src="Images/home-brand-mission.webp" width="640" height="477" alt="Wooden stacking rings and a shape sorter on a shelf" loading="lazy" decoding="async" class="home-brand-photo">
      <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold border-b-[3px] border-dotted border-outline-variant pb-2">Our Mission</h2>
      <p class="max-w-md text-on-surface-variant leading-relaxed">We help parents choose toys with confidence. We share practical parenting guides and curate toys by age and skill, so families can find activities that fit their child’s stage of development.</p>
    </div>
  </div>
</section>

<section class="bg-surface-container-low py-space-xl" aria-labelledby="toy-shopping-guide"<?= $faqRecommendations['refresh'] ? ' data-faq-refresh' : '' ?>>
  <div class="home-faq-content">
    <h2 id="toy-shopping-guide" class="home-faq-heading font-headline-lg text-headline-lg font-semibold" data-home-reveal>Frequently Asked Questions</h2>
    <p class="home-faq-intro" data-home-reveal>Use these answers to narrow down your options before you shop. Start with the child's interests and age, then compare how each toy can be used during play. If you're choosing between two options, think about where the child will play, whether they will play with someone else, and which activities they already enjoy.</p>
    <div class="home-faq-grid">
      <?php foreach ($homeFaq as $faqKey => $faq): ?>
        <?php $relatedArticle = $faqRecommendations['links'][$faqKey] ?? null; ?>
        <details class="home-faq-item" data-home-reveal data-faq-key="<?= htmlspecialchars($faqKey) ?>">
          <summary><?= htmlspecialchars($faq['question']) ?></summary>
          <p class="mt-2 text-on-surface-variant"><?= htmlspecialchars($faq['answer']) ?></p>
          <p class="mt-2" data-faq-related<?= $relatedArticle ? '' : ' hidden' ?>>
            <a class="home-faq-link" href="<?= htmlspecialchars($relatedArticle['href'] ?? '') ?>"><?= htmlspecialchars($relatedArticle['title'] ?? '') ?></a>
          </p>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="home-company-section relative bg-surface py-space-xl overflow-hidden" aria-labelledby="home-company-title" data-home-reveal>
  <div class="home-holiday-garland home-holiday-garland-compact home-company-holiday" aria-hidden="true">
    <span class="home-holiday-swag"><i class="home-holiday-drop"></i></span>
    <span class="home-holiday-swag"><i class="home-holiday-drop"></i></span>
  </div>
  <div aria-hidden="true" class="absolute top-[20%] left-[15%] w-0 h-0 border-l-[40px] border-r-[40px] border-b-[70px] border-l-transparent border-r-transparent border-b-primary-container rotate-[30deg] opacity-80"></div>
  <div aria-hidden="true" class="absolute top-[25%] right-[18%] w-14 h-14 rounded-full bg-secondary"></div>
  <div aria-hidden="true" class="absolute bottom-[15%] left-[22%] w-8 h-8 rounded-full bg-primary-container"></div>
  <div aria-hidden="true" class="absolute top-[15%] right-[10%] w-12 h-12 bg-primary-container rotate-45"></div>
  <div class="max-w-7xl mx-auto px-gutter relative z-10 text-center flex flex-col items-center gap-4">
    <h2 id="home-company-title" class="font-headline-xl text-[44px] font-semibold text-on-surface leading-tight">Our Company</h2>
    <p class="max-w-xl font-body-lg text-on-surface-variant">Garuda Toys is an Indonesian toy store focused on hands-on learning. We bring together wooden toys made by local artisans and practical play guides to help families find activities that suit their child's age and interests.</p>
    <a href="about#our-company" class="inline-flex items-center gap-2 bg-primary-container text-on-primary-container font-label-lg font-semibold px-8 py-3 rounded-xl hover:bg-[#b3885b] hover:text-white transition-all">Learn about Garuda Toys <span aria-hidden="true">&rarr;</span></a>
  </div>
</section>

</main>

<div class="home-footer" data-home-reveal>
  <?php include 'partials/customer_footer.php'; ?>
</div>

<script src="assets/cart.js?v=3" defer></script>
<script src="assets/home-motion.js?v=<?= filemtime(__DIR__ . '/assets/home-motion.js') ?>" defer></script>
<script src="assets/store-videos.js?v=<?= filemtime(__DIR__ . '/assets/store-videos.js') ?>" defer></script>
</body>
</html>
