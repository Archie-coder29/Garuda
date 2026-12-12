<?php
require_once __DIR__ . '/site.php';

/**
 * Shared <head> assets (fonts + Tailwind config + SEO meta).
 * Define before include (all optional):
 *   $PAGE_TITLE   - page title
 *   $META_DESC    - meta description (<=160 chars)
 *   $META_KEYWORDS - comma-separated keywords
 *   $CANONICAL_PATH - public route, or an empty string for the homepage
 *   $ROBOTS - indexing directive
 *   $STRUCTURED_DATA - optional Schema.org data
 *   $USE_HOME_STYLES - load the compiled homepage stylesheet and preload the hero
 */
$PAGE_TITLE    = isset($PAGE_TITLE) ? $PAGE_TITLE : 'Toko Mainan Garuda - Wooden Educational Toys';
$META_DESC     = isset($META_DESC) ? $META_DESC : 'Shop SNI-certified, non-toxic wooden educational and Montessori toys handcrafted by Indonesian artisans. Safe, natural toys for every age.';
$META_KEYWORDS = isset($META_KEYWORDS) ? $META_KEYWORDS : 'wooden educational toys, Montessori wooden toys, non-toxic wooden toys for kids, Indonesian handcrafted toys, SNI certified toys, eco-friendly toys Indonesia';
?>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0, viewport-fit=cover" name="viewport">
<?php if (!empty($USE_HOME_STYLES)): ?>
<link rel="preload" as="image" href="Images/home-banner-wooden-toys.webp" fetchpriority="high">
<?php endif; ?>
<title><?= htmlspecialchars($PAGE_TITLE) ?></title>
<meta name="description" content="<?= htmlspecialchars($META_DESC) ?>">
<meta name="keywords" content="<?= htmlspecialchars($META_KEYWORDS) ?>">
<meta name="author" content="Toko Mainan Garuda">
<meta name="robots" content="<?= htmlspecialchars($ROBOTS ?? 'index, follow') ?>">
<?php if (isset($CANONICAL_PATH)): ?>
<link rel="canonical" href="<?= htmlspecialchars(site_url($CANONICAL_PATH)) ?>">
<meta property="og:url" content="<?= htmlspecialchars(site_url($CANONICAL_PATH)) ?>">
<?php endif; ?>
<?php if (isset($STRUCTURED_DATA)): ?>
<script type="application/ld+json"><?= json_encode($STRUCTURED_DATA, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
<?php endif; ?>
<!-- Open Graph (social backlinks / sharing) -->
<meta property="og:type" content="website">
<meta property="og:site_name" content="Toko Mainan Garuda">
<meta property="og:title" content="<?= htmlspecialchars($PAGE_TITLE) ?>">
<meta property="og:description" content="<?= htmlspecialchars($META_DESC) ?>">
<meta property="og:image" content="<?= htmlspecialchars(site_url('Images/garuda-social-preview.jpg')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Puzzle and board games on display at a toy shop">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="<?= htmlspecialchars(site_url('Images/garuda-social-preview.jpg')) ?>">
<meta name="twitter:image:alt" content="Puzzle and board games on display at a toy shop">
<meta name="twitter:title" content="<?= htmlspecialchars($PAGE_TITLE) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($META_DESC) ?>">
<?php if (!empty($USE_HOME_STYLES)): ?>
<link rel="stylesheet" href="assets/home.css?v=<?= filemtime(__DIR__ . '/../assets/home.css') ?>">
<?php endif; ?>
<?php if (!empty($USE_STORE_VIDEOS)): ?>
<link rel="stylesheet" href="assets/store-videos.css?v=<?= filemtime(__DIR__ . '/../assets/store-videos.css') ?>">
<script src="assets/store-videos.js?v=<?= filemtime(__DIR__ . '/../assets/store-videos.js') ?>" defer></script>
<?php endif; ?>
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
<?php if (!empty($USE_HOME_STYLES)): ?>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&amp;icon_names=add,arrow_forward,close,delete,favorite,history,mail,remove,remove_shopping_cart,shopping_cart,shopping_cart_checkout,toys,verified,volume_off,volume_up" rel="stylesheet">
<?php else: ?>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
<?php endif; ?>
<style>
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}
::-webkit-scrollbar{display:none;}
/* Prevent raw icon names (e.g. "forest", "child_care") from flashing as text
   before the Material Symbols font finishes loading, especially on slow hosting. */
.material-symbols-outlined{
  font-family:'Material Symbols Outlined';
  font-weight:normal;font-style:normal;line-height:1;letter-spacing:normal;
  text-transform:none;display:inline-block;white-space:nowrap;word-wrap:normal;
  direction:ltr;-webkit-font-feature-settings:'liga';font-feature-settings:'liga';
  -webkit-font-smoothing:antialiased;overflow:hidden;max-width:1.3em;
}
/* Subtle, realistic depth — gentle, not heavy */
header.fixed{box-shadow:0 2px 10px rgba(0,0,0,.05);}
article{box-shadow:0 2px 10px rgba(27,28,28,.05);}
article:hover{box-shadow:0 8px 22px rgba(27,28,28,.09);}
button:not(:disabled){box-shadow:0 1px 3px rgba(0,0,0,.06);}
select, input[type="text"], input[type="email"], input[type="number"], input[type="url"], input[type="password"]{box-shadow:0 1px 2px rgba(0,0,0,.04) inset;}
footer{box-shadow:0 -2px 12px rgba(0,0,0,.04);}

:is(.store-instagram-float, .news-translate-button) {
  display: grid;
  width: 3.25rem;
  height: 3.25rem;
  place-items: center;
  border: 2px solid #fff;
  border-radius: 50%;
  color: #fff;
  box-shadow: 0 6px 18px rgba(42, 21, 28, .26);
}

.store-instagram-float {
  position: fixed;
  right: calc(1rem + env(safe-area-inset-right, 0px));
  bottom: calc(1rem + env(safe-area-inset-bottom, 0px));
  z-index: 45;
  background: radial-gradient(circle at 24% 100%, #f4a63a, #d13679 49%, #7834b0 88%);
}

:is(.store-instagram-float, .news-translate-button):hover { filter: brightness(1.08); }
:is(.store-instagram-float, .news-translate-button):focus-visible { outline: 2px solid var(--floating-action-focus); outline-offset: 3px; }
.store-instagram-float { --floating-action-focus: #602099; }

.news-translate-slot { flex: 0 0 3.25rem; height: 3.25rem; }

.news-translate-float {
  position: fixed;
  top: calc(var(--store-header-height) + .75rem);
  right: max(calc(1.5rem + env(safe-area-inset-right, 0px)), calc((100% - 80rem) / 2 + 1.5rem));
  z-index: 45;
}

.news-translate-button {
  --floating-action-focus: #7a582f;
  background: #7a582f;
  cursor: pointer;
  list-style: none;
}

.news-translate-button::-webkit-details-marker { display: none; }

.store-instagram-camera {
  position: relative;
  display: grid;
  width: 1.45rem;
  height: 1.45rem;
  place-items: center;
  border: 2px solid currentColor;
  border-radius: .42rem;
}

.store-instagram-camera::before {
  width: .63rem;
  height: .63rem;
  border: 2px solid currentColor;
  border-radius: 50%;
  content: '';
}

.store-instagram-camera::after {
  position: absolute;
  top: .14rem;
  right: .14rem;
  width: .2rem;
  height: .2rem;
  border-radius: 50%;
  background: currentColor;
  content: '';
}

@media (max-width: 63.99rem) {
  body:has(#mobilePayBar) .store-instagram-float {
    bottom: calc(5.5rem + env(safe-area-inset-bottom, 0px));
  }
}
:root { --store-header-height: 5rem; }
.store-header-shell { height: var(--store-header-height); }
.store-header-row { height: 100%; }
.store-header-offset { padding-top: var(--store-header-height); }
.store-header-tools .material-symbols-outlined { font-size: 1.5rem; }
.store-header-email-label { display: none; }
.store-address { font-style: normal; }

@media (min-width: 80rem) {
  .store-header-email-label { display: inline; }
}

@media (width < 48rem) {
  :root { --store-header-height: 6.5rem; }

  .store-header-shell .store-header-row {
    display: grid;
    grid-template: 3.5rem 1fr / minmax(0, 1fr) auto auto;
    gap: 0 .3rem;
    padding-inline: .75rem;
  }

  .store-header-shell .store-header-content { display: contents; }
  .store-header-shell .store-header-logo { grid-area: 1 / 1; gap: .35rem; }
  .store-header-shell .store-header-logo img { flex-shrink: 0; height: 1.8rem; }

  .store-header-shell .store-header-brand-name {
    display: block;
    overflow: hidden;
    color: #4f320d;
    font-size: .88rem;
    font-weight: 700;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  .store-header-shell .store-header-tools { grid-area: 1 / 2; gap: .1rem; }
  .store-header-tools > :is(a, button) {
    width: 2.75rem;
    min-height: 2.75rem;
    justify-content: center;
  }

  .store-header-shell .store-header-account {
    display: inline-flex;
    min-height: 2.5rem;
    grid-area: 1 / 3;
    align-items: center;
    justify-content: center;
    border-radius: .65rem;
    font-family: inherit;
    font-size: .82rem;
  }

  .store-header-shell .store-header-nav {
    display: grid;
    grid-area: 2 / 1 / 3 / -1;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    align-self: stretch;
    gap: .25rem;
    border-top: 1px solid #eee5dc;
    font-family: inherit;
  }

  .store-header-shell .store-header-nav a {
    display: grid;
    min-height: 2.75rem;
    place-items: center;
    border-bottom: 2px solid transparent;
  }

  .store-header-nav [aria-current='page'] { border-color: #9a683a; }
  .store-header-tools #cartBadge { top: .1rem; right: .1rem; }
}
</style>
<?php if (empty($USE_HOME_STYLES)): ?>
<script src="https://cdn.tailwindcss.com"></script>
<script id="tailwind-config">tailwind.config={darkMode:"class",theme:{extend:{colors:{"surface-container":"#f0eded","error":"#ba1a1a","surface":"#fbf9f8","on-surface":"#1b1c1c","surface-container-highest":"#e4e2e1","on-surface-variant":"#4f453b","on-tertiary-fixed-variant":"#464745","inverse-surface":"#303030","primary":"#7a582f","on-primary":"#ffffff","surface-container-low":"#f6f3f2","background":"#fbf9f8","tertiary-fixed-dim":"#c7c6c4","tertiary":"#5e5f5d","outline":"#81756a","on-background":"#1b1c1c","tertiary-fixed":"#e3e2e0","secondary-fixed-dim":"#b6c9d9","on-error":"#ffffff","error-container":"#ffdad6","on-secondary-fixed":"#0a1d29","on-tertiary-container":"#373937","surface-variant":"#e4e2e1","on-secondary":"#ffffff","primary-fixed":"#ffddba","surface-container-high":"#eae8e7","surface-dim":"#dcd9d9","secondary-container":"#cfe2f3","tertiary-container":"#a2a29f","outline-variant":"#d3c4b7","surface-bright":"#fbf9f8","inverse-on-surface":"#f3f0f0","surface-container-lowest":"#ffffff","on-tertiary-fixed":"#1a1c1a","inverse-primary":"#ecbe8e","surface-tint":"#7a582f","primary-fixed-dim":"#ecbe8e","on-secondary-container":"#536573","on-tertiary":"#ffffff","on-primary-container":"#4f320d","on-primary-fixed-variant":"#5f401a","on-error-container":"#93000a","primary-container":"#c49a6c","secondary-fixed":"#d2e5f6","on-primary-fixed":"#2b1700","on-secondary-fixed-variant":"#374956","secondary":"#4f616f"},borderRadius:{DEFAULT:"1rem",lg:"2rem",xl:"3rem",full:"9999px"},spacing:{gutter:"1.5rem","margin-mobile":"1rem","space-md":"1rem","space-xl":"2.5rem","space-lg":"1.5rem",margin:"2rem","space-sm":"0.5rem","space-xs":"0.25rem","gutter-mobile":"1rem"},fontFamily:{"headline-xl-mobile":["Outfit"],"headline-lg":["Outfit"],"body-sm":["Outfit"],"label-lg":["Outfit"],"headline-sm":["Outfit"],"headline-xl":["Outfit"],"label-sm":["Outfit"],"headline-lg-mobile":["Outfit"],"body-lg":["Outfit"],"headline-md":["Outfit"],"label-md":["Outfit"],"body-md":["Outfit"]},fontSize:{"headline-xl-mobile":["30px",{lineHeight:"38px",letterSpacing:"-0.01em",fontWeight:"600"}],"headline-lg":["30px",{lineHeight:"38px",letterSpacing:"-0.015em",fontWeight:"600"}],"body-sm":["13px",{lineHeight:"18px",letterSpacing:"0.01em",fontWeight:"400"}],"label-lg":["14px",{lineHeight:"20px",letterSpacing:"0.01em",fontWeight:"600"}],"headline-sm":["18px",{lineHeight:"26px",letterSpacing:"0em",fontWeight:"500"}],"headline-xl":["40px",{lineHeight:"48px",letterSpacing:"-0.02em",fontWeight:"600"}],"label-sm":["11px",{lineHeight:"14px",letterSpacing:"0.04em",fontWeight:"600"}],"headline-lg-mobile":["24px",{lineHeight:"32px",letterSpacing:"-0.01em",fontWeight:"600"}],"body-lg":["16px",{lineHeight:"24px",letterSpacing:"0em",fontWeight:"400"}],"headline-md":["22px",{lineHeight:"30px",letterSpacing:"-0.01em",fontWeight:"500"}],"label-md":["12px",{lineHeight:"16px",letterSpacing:"0.02em",fontWeight:"500"}],"body-md":["14px",{lineHeight:"20px",letterSpacing:"0.005em",fontWeight:"400"}]}}}};</script>
<?php endif; ?>
