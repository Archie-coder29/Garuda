<?php
/**
 * Shared customer-facing header + cart modal.
 * Before including, define:
 *   $BASE   - relative path to project root ('' for root pages, '../' for subfolders)
 *   $ACTIVE - one of: 'home', 'news', 'shop', 'about' (for nav highlight)
 * Requires an active session (session_start called by the including page).
 */
$BASE   = isset($BASE) ? $BASE : '';
$ACTIVE = isset($ACTIVE) ? $ACTIVE : '';
$is_logged_in = isset($_SESSION['nama']);
$storeEmail = 'Garuda@gmail.com';
$gmail = 'https://mail.google.com/mail/?view=cm&fs=1&to=' . rawurlencode($storeEmail);
function navcls($on) { return $on ? 'text-primary font-semibold' : 'text-on-surface'; }
?>
<header class="fixed top-0 left-0 w-full z-50 shadow-[0_1px_8px_rgba(0,0,0,0.04)]">
<div class="store-header-shell w-full bg-white shadow-sm border-b border-surface-container">
<div class="store-header-row max-w-7xl mx-auto px-2 sm:px-gutter flex items-center justify-between">
<a href="<?= $BASE ?>./" class="store-header-logo flex items-center gap-2 group">
<img src="<?= $BASE ?>Images/header-logo.webp" width="216" height="142" alt="Garuda Toys" class="h-8 sm:h-12 w-auto object-contain">
<span class="store-header-brand-name hidden" aria-hidden="true">Garuda Toys</span>
</a>
<div class="store-header-content flex items-center gap-2 md:gap-4 lg:gap-8">
<nav class="store-header-nav flex items-center gap-8 font-headline-sm text-sm md:text-body-lg font-medium text-on-surface" aria-label="Main navigation">
<a href="<?= $BASE ?>./" class="<?= navcls($ACTIVE==='home') ?> hover:text-primary transition-colors"<?= $ACTIVE === 'home' ? ' aria-current="page"' : '' ?>>Home</a>
<a href="<?= $BASE ?>news" class="<?= navcls($ACTIVE==='news') ?> hover:text-primary transition-colors"<?= $ACTIVE === 'news' ? ' aria-current="page"' : '' ?>>News</a>
<a href="<?= $BASE ?>shop" class="<?= navcls($ACTIVE==='shop') ?> hover:text-primary transition-colors"<?= $ACTIVE === 'shop' ? ' aria-current="page"' : '' ?>>Shop</a>
<a href="<?= $BASE ?>about" class="<?= navcls($ACTIVE==='about') ?> hover:text-primary transition-colors"<?= $ACTIVE === 'about' ? ' aria-current="page"' : '' ?>>About</a>
</nav>
<div class="store-header-tools flex items-center gap-2 md:gap-5">
<a href="<?= $BASE ?>wishlist" aria-label="Wishlist" class="text-on-surface hover:text-primary transition-colors flex items-center"><span class="material-symbols-outlined">favorite</span></a>
<a href="<?= $BASE ?>history" aria-label="Order History" class="text-on-surface hover:text-primary transition-colors hidden sm:flex items-center"><span class="material-symbols-outlined">history</span></a>
<button type="button" onclick="Cart.open()" aria-label="Cart" class="relative text-on-surface hover:text-primary transition-colors flex items-center">
<span class="material-symbols-outlined">shopping_cart</span>
<span id="cartBadge" class="hidden absolute -top-2 -right-2 min-w-[18px] h-[18px] px-1 rounded-full bg-primary text-on-primary text-[11px] font-bold flex items-center justify-center">0</span>
</button>
<a href="<?= htmlspecialchars($gmail) ?>" target="_blank" rel="noopener noreferrer" class="text-on-surface hover:text-primary transition-colors flex items-center gap-2 font-body-md text-sm font-medium" aria-label="Email <?= htmlspecialchars($storeEmail) ?> (opens Gmail in a new tab)" title="<?= htmlspecialchars($storeEmail) ?>">
<span class="material-symbols-outlined" aria-hidden="true">mail</span>
<span class="store-header-email-label whitespace-nowrap"><?= htmlspecialchars($storeEmail) ?></span>
</a>
</div>
<?php if($is_logged_in): ?>
<div class="hidden lg:block font-headline-sm text-[16px] font-bold text-on-surface">Hi, <?= htmlspecialchars(explode(' ', $_SESSION['nama'])[0]) ?>!</div>
<a href="<?= $BASE ?>logout" class="store-header-account px-2 sm:px-4 py-1.5 whitespace-nowrap rounded-md border border-red-500 text-red-500 hover:bg-red-50 font-body-md text-sm transition-colors">Logout</a>
<?php else: ?>
<a href="<?= $BASE ?>login" class="store-header-account px-2 sm:px-4 py-1.5 whitespace-nowrap rounded-md border border-primary text-primary hover:bg-primary-container/20 font-body-md text-sm transition-colors">Sign in</a>
<?php endif; ?>
</div>
</div>
</div>
</header>

<a class="store-instagram-float" href="https://www.instagram.com/garuda.toys/" target="_blank" rel="noopener noreferrer" aria-label="Visit Garuda Toys on Instagram (opens in a new tab)">
  <span class="store-instagram-camera" aria-hidden="true"></span>
</a>

<!-- CART MODAL -->
<div id="cartModal" class="fixed inset-0 z-[60] hidden">
  <div class="absolute inset-0 bg-inverse-surface/40 backdrop-blur-sm opacity-0 transition-opacity duration-200" id="cartBackdrop" onclick="Cart.close()"></div>
  <div id="cartPanel" class="absolute top-0 right-0 h-full w-full max-w-md bg-surface-container-lowest shadow-[0_0_40px_rgba(0,0,0,0.2)] flex flex-col translate-x-full transition-transform duration-300">
    <div class="flex items-center justify-between px-space-lg py-space-md border-b border-surface-container">
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-[24px]">shopping_cart</span>
        <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold">Shopping Cart</h2>
      </div>
      <button type="button" onclick="Cart.close()" class="w-9 h-9 rounded-full hover:bg-surface-container text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </div>
    <div id="cartItems" class="flex-1 overflow-y-auto px-space-lg py-space-md flex flex-col gap-space-sm"></div>
    <div id="cartEmpty" class="flex-1 flex flex-col items-center justify-center text-center gap-2 text-on-surface-variant px-space-lg">
      <span class="material-symbols-outlined text-[48px] text-outline">remove_shopping_cart</span>
      <p class="font-body-md">Your cart is empty.</p>
      <p class="font-body-sm text-outline">Add products to start shopping.</p>
    </div>
    <div id="cartFooter" class="border-t border-surface-container px-space-lg py-space-md flex flex-col gap-space-md">
      <div class="flex items-center justify-between">
        <span class="font-body-md text-on-surface-variant">Total</span>
        <span id="cartTotal" class="font-headline-sm text-headline-sm font-bold text-on-surface">Rp 0</span>
      </div>
      <button type="button" id="checkoutBtn" onclick="Cart.checkout()" class="w-full h-12 rounded-full bg-primary text-on-primary font-label-lg font-semibold flex items-center justify-center gap-2 hover:bg-primary-container hover:text-on-primary-container transition-colors shadow-[0_4px_16px_rgba(122,88,47,0.25)]">
        <span class="material-symbols-outlined text-[20px]">shopping_cart_checkout</span>
        <span>Checkout</span>
      </button>
    </div>
  </div>
</div>


