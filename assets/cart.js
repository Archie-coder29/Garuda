/* =========================================================
   Shared cart logic for Toko Mainan Garuda
   Used by: shop.php, product/detail.php (and any page with the cart modal)
   Requires a global BASE path ('' for root pages, '../' for subfolders)
   and IS_LOGGED_IN boolean, both set inline before this script loads.
   ========================================================= */
(function () {
  const CART_KEY = 'garuda_cart';
  const BASE = (typeof window.BASE !== 'undefined') ? window.BASE : '';
  const LOGGED_IN = (typeof window.IS_LOGGED_IN !== 'undefined') ? window.IS_LOGGED_IN : false;

  function getCart() {
    try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
    catch (e) { return []; }
  }
  function saveCart(c) { localStorage.setItem(CART_KEY, JSON.stringify(c)); }
  function rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

  function requireLogin(returnToBuy = false, pendingItem = null) {
    if (!LOGGED_IN) {
      if (confirm('You need to sign in first to use the cart. Go to the login page now?')) {
        if (returnToBuy) sessionStorage.setItem('garuda_buy_now', JSON.stringify(pendingItem));
        window.location.href = BASE + (returnToBuy ? 'login?next=buy' : 'login');
      }
      return false;
    }
    return true;
  }

  // Add one unit of a product (or increment qty if already present)
  function addItem(data, qty, card) {
    if (!requireLogin()) return;
    const addQty = Math.max(1, parseInt(qty, 10) || 1);
    let cart = getCart();
    const idx = cart.findIndex(it => String(it.id) === String(data.id));
    if (idx > -1) {
      cart[idx].qty = (cart[idx].qty || 1) + addQty;
    } else {
      cart.push({ id: String(data.id), name: data.name, price: Number(data.price), img: data.img, qty: addQty });
    }
    saveCart(cart);
    afterChange();
    showFeedback(card, "Added to Cart");
  }

  let leavingForCheckout = false;
  function buyNow(data, qty, card) {
    const image = card?.querySelector('img') || card?.closest('section')?.querySelector('img');
    const item = { id: data.id, name: data.name, price: Number(data.price), img: image?.currentSrc || image?.src || data.img, qty: Math.max(1, parseInt(qty, 10) || 1) };
    if (leavingForCheckout || !requireLogin(true, item)) return;
    sessionStorage.setItem('garuda_buy_now', JSON.stringify(item));
    leavingForCheckout = true;
    showFeedback(card, 'Opening Checkout');
    setTimeout(() => { window.location.href = BASE + 'payment?buy=1'; }, 650);
  }

  window.addEventListener('pageshow', () => { leavingForCheckout = false; });

  function showFeedback(card, message) {
    if (card) document.dispatchEvent(new CustomEvent('cartfeedback', { detail: { card, message } }));
  }

  function purchaseItems() {
    if (new URLSearchParams(window.location.search).get('buy') !== '1') return getCart();
    try {
      const item = JSON.parse(sessionStorage.getItem('garuda_buy_now'));
      return item ? [item] : [];
    } catch {
      return [];
    }
  }

  function syncCards() {
    document.querySelectorAll('.product-item').forEach(card => {
      const heart = card.querySelector('.fav-btn');
      if (heart) {
        const saved = isFav(card.dataset.id);
        heart.setAttribute('aria-pressed', String(saved));
        heart.setAttribute('aria-label', saved ? 'Remove from Wishlist' : 'Save to Wishlist');
        heart.firstElementChild.style.fontVariationSettings = saved ? "'FILL' 1" : "'FILL' 0";
      }
    });
  }

  function removeItem(id) {
    saveCart(getCart().filter(it => String(it.id) !== String(id)));
    afterChange();
  }

  function setQty(id, qty) {
    let cart = getCart();
    const idx = cart.findIndex(it => String(it.id) === String(id));
    if (idx > -1) {
      cart[idx].qty = Math.max(1, qty);
      saveCart(cart);
      afterChange();
    }
  }
  function incQty(id) { const it = getCart().find(i => String(i.id) === String(id)); if (it) setQty(id, (it.qty || 1) + 1); }
  function decQty(id) { const it = getCart().find(i => String(i.id) === String(id)); if (it) setQty(id, (it.qty || 1) - 1); }

  function inCart(id) { return getCart().some(it => String(it.id) === String(id)); }

  function cartCount() { return getCart().reduce((s, it) => s + (it.qty || 1), 0); }

  function updateBadge() {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;
    const count = cartCount();
    if (count > 0) { badge.textContent = count; badge.classList.remove('hidden'); }
    else { badge.classList.add('hidden'); }
  }

  // Called after any cart mutation: refresh badge, product buttons, modal
  function afterChange() {
    updateBadge();
    syncCards();
    if (typeof window.syncProductButtons === 'function') window.syncProductButtons();
    renderCart();
  }

  function renderCart() {
    const itemsEl = document.getElementById('cartItems');
    const emptyEl = document.getElementById('cartEmpty');
    const footerEl = document.getElementById('cartFooter');
    const totalEl = document.getElementById('cartTotal');
    if (!itemsEl) return;
    const cart = getCart();

    if (cart.length === 0) {
      itemsEl.classList.add('hidden'); itemsEl.innerHTML = '';
      if (emptyEl) emptyEl.classList.remove('hidden');
      if (footerEl) footerEl.classList.add('hidden');
      return;
    }
    if (emptyEl) emptyEl.classList.add('hidden');
    itemsEl.classList.remove('hidden');
    if (footerEl) footerEl.classList.remove('hidden');

    let total = 0;
    itemsEl.innerHTML = cart.map(it => {
      const qty = it.qty || 1;
      const sub = it.price * qty;
      total += sub;
      return `
      <div class="flex items-center gap-space-sm bg-surface-container-low rounded-2xl p-2.5">
        <img src="${it.img}" alt="" class="w-16 h-16 rounded-xl object-cover bg-surface-container shrink-0" onerror="this.src='${BASE}Images/logo.jpg'">
        <div class="flex-1 min-w-0">
          <p class="font-body-md font-semibold text-on-surface line-clamp-1">${it.name}</p>
          <p class="font-label-sm text-on-surface-variant">${rupiah(it.price)}</p>
          <div class="flex items-center gap-2 mt-1">
            <button type="button" onclick="Cart.dec('${it.id}')" class="w-7 h-7 rounded-full bg-surface-container hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-[16px]">remove</span></button>
            <span class="font-label-md font-semibold text-on-surface w-6 text-center">${qty}</span>
            <button type="button" onclick="Cart.inc('${it.id}')" class="w-7 h-7 rounded-full bg-surface-container hover:bg-primary hover:text-on-primary flex items-center justify-center transition-colors"><span class="material-symbols-outlined text-[16px]">add</span></button>
            <span class="font-label-md font-bold text-primary ml-auto">${rupiah(sub)}</span>
          </div>
        </div>
        <button type="button" onclick="Cart.remove('${it.id}')" class="w-9 h-9 rounded-full hover:bg-error-container text-on-surface-variant hover:text-error flex items-center justify-center transition-colors shrink-0" title="Remove">
          <span class="material-symbols-outlined text-[18px]">delete</span>
        </button>
      </div>`;
    }).join('');

    if (totalEl) totalEl.textContent = rupiah(total);
  }

  function openModal() {
    renderCart();
    const modal = document.getElementById('cartModal');
    if (!modal) return;
    modal.classList.remove('hidden');
    requestAnimationFrame(() => {
      document.getElementById('cartBackdrop')?.classList.remove('opacity-0');
      document.getElementById('cartPanel')?.classList.remove('translate-x-full');
    });
  }
  function closeModal() {
    document.getElementById('cartBackdrop')?.classList.add('opacity-0');
    document.getElementById('cartPanel')?.classList.add('translate-x-full');
    setTimeout(() => document.getElementById('cartModal')?.classList.add('hidden'), 300);
  }

  // "Checkout" in the cart popup now goes to the payment page (choose shipping there)
  function checkout() {
    if (!requireLogin()) return;
    const cart = getCart();
    if (cart.length === 0) return;
    window.location.href = BASE + 'payment';
  }

  // Called by payment.php to finalize the order after shipping is chosen
  // Called by payment.php to finalize the order after shipping & payment are chosen
  function placeOrder(shippingKey, paymentKey, onDone) {
    if (!requireLogin()) return;
    const direct = new URLSearchParams(window.location.search).get('buy') === '1';
    const cart = purchaseItems();
    if (cart.length === 0) { onDone && onDone({ success: false, message: 'Your cart is empty.' }); return; }

    fetch(BASE + 'checkout', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        items: cart.map(it => ({ id: it.id, qty: it.qty || 1 })),
        shipping: shippingKey,
        payment: paymentKey
      })
    })
    .then(r => r.json())
    .then(res => {
      if (res.success) {
        if (direct) sessionStorage.removeItem('garuda_buy_now');
        else saveCart([]);
      }
      onDone && onDone(res);
    })
    .catch(() => { onDone && onDone({ success: false, message: 'An error occurred during checkout.' }); });
  }

  /* ---- Favorites (localStorage) ---- */
  const FAV_KEY = 'garuda_favorites';
  function getFav() { try { return JSON.parse(localStorage.getItem(FAV_KEY)) || []; } catch (e) { return []; } }
  function saveFav(f) { localStorage.setItem(FAV_KEY, JSON.stringify(f)); }
  function isFav(id) { return getFav().some(it => String(it.id) === String(id)); }
  function toggleFav(data) {
    let fav = getFav();
    const idx = fav.findIndex(it => String(it.id) === String(data.id));
    if (idx > -1) { fav.splice(idx, 1); }
    else { fav.push({ id: String(data.id), name: data.name, price: Number(data.price), img: data.img }); }
    saveFav(fav);
    syncCards();
    window.dispatchEvent(new Event('favoriteschange'));
  }
  window.Fav = { toggle: toggleFav, has: isFav, getAll: getFav };

  // Public API
  window.Cart = {
    add: addItem,
    buyNow: buyNow,
    purchaseItems: purchaseItems,
    setQty: setQty,
    remove: removeItem,
    inc: incQty,
    dec: decQty,
    inCart: inCart,
    open: openModal,
    close: closeModal,
    checkout: checkout,
    placeOrder: placeOrder,
    refresh: afterChange,
    getCount: cartCount
  };

  document.addEventListener('DOMContentLoaded', function () {
    updateBadge();
    syncCards();
    if (typeof window.syncProductButtons === 'function') window.syncProductButtons();
  });
  window.addEventListener('storage', function (e) { if (e.key === CART_KEY) afterChange();
    if (e.key === FAV_KEY) syncCards(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
})();

/**
 * Animasi "terbang ke keranjang" + popup kecil.
 * Pasang SETELAH assets/cart.js.
 */
(function () {
  const style = document.createElement('style');
  style.textContent = `
    .fly-img{position:fixed;z-index:9999;object-fit:cover;border-radius:16px;pointer-events:none;
      box-shadow:0 8px 24px rgba(0,0,0,.2)}
    .cart-toast{position:fixed;z-index:9998;right:16px;top:90px;display:flex;align-items:center;gap:12px;
      width:300px;max-width:calc(100vw - 32px);box-sizing:border-box;padding:12px;background:#fff;color:#1b1c1c;
      border-radius:16px;box-shadow:0 12px 32px rgba(0,0,0,.16);opacity:0;transform:translateY(-12px);
      transition:opacity .25s,transform .25s;pointer-events:none}
    .cart-toast.show{opacity:1;transform:translateY(0)}
    .cart-toast img{width:48px;height:48px;object-fit:cover;border-radius:10px;flex-shrink:0}
    .cart-toast div{min-width:0}
    .cart-toast strong{display:block;font-size:13px;color:#4E9F3D}
    .cart-toast span{display:block;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    @media (max-width:767px){.cart-toast{top:auto;bottom:80px;left:16px;right:16px;width:auto}}
  `;
  document.head.appendChild(style);

  // Cari ikon keranjang yang sedang terlihat di layar
  function findCartIcon() {
    const visible = el => {
      const r = el.getBoundingClientRect();
      return r.width > 0 && r.height > 0 && r.bottom > 0 && r.top < window.innerHeight;
    };
    // Angka keranjang (#cartBadge) dari cart.js menempel di tombol keranjang
    const badge = document.getElementById('cartBadge');
    if (badge && badge.parentElement && visible(badge.parentElement)) return badge.parentElement;
    const marked = Array.from(document.querySelectorAll('[data-cart-icon]')).find(visible);
    if (marked) return marked;
    return Array.from(document.querySelectorAll('header .material-symbols-outlined, nav .material-symbols-outlined'))
      .find(el => ['shopping_cart', 'shopping_bag'].includes(el.textContent.trim()) && visible(el));
  }

  function flyToCart(card) {
    // Halaman detail: foto ada di section yang sama, bukan di dalam card
    const source = card.querySelector('img') || card.closest('section')?.querySelector('img');
    if (!source || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const from = source.getBoundingClientRect();
    const icon = findCartIcon();
    const to = icon
      ? icon.getBoundingClientRect()
      : { left: window.innerWidth - 60, top: 20, width: 24, height: 24 };

    const img = document.createElement('img');
    img.src = source.currentSrc || source.src;
    img.alt = '';
    img.className = 'fly-img';
    Object.assign(img.style, {
      left: from.left + 'px', top: from.top + 'px',
      width: from.width + 'px', height: from.height + 'px'
    });
    document.body.appendChild(img);

    const dx = (to.left + to.width / 2) - (from.left + from.width / 2);
    const dy = (to.top + to.height / 2) - (from.top + from.height / 2);

    img.animate([
      { transform: 'translate(0,0) scale(1)', opacity: 1 },
      { transform: `translate(${dx * 0.4}px, ${dy * 0.4 - 80}px) scale(.5)`, opacity: 1, offset: 0.45 },
      { transform: `translate(${dx}px, ${dy}px) scale(.08)`, opacity: 0.4 }
    ], { duration: 600, easing: 'cubic-bezier(.4,0,.2,1)' }).onfinish = () => {
      img.remove();
      if (icon) {
        icon.animate(
          [{ transform: 'scale(1)' }, { transform: 'scale(1.45)' }, { transform: 'scale(1)' }],
          { duration: 350 }
        );
      }
    };
  }

  let toast, timer;
  function showToast(data, message) {
    if (!toast) {
      toast = document.createElement('div');
      toast.className = 'cart-toast';
      toast.setAttribute('role', 'status');
      toast.innerHTML = '<img alt=""><div><strong>Added to Cart</strong><span></span></div>';
      document.body.appendChild(toast);
    }
    toast.querySelector('strong').textContent = message;
    toast.querySelector('img').src = data.img;
    toast.querySelector('span').textContent = data.name;
    requestAnimationFrame(() => toast.classList.add('show'));
    clearTimeout(timer);
    timer = setTimeout(() => toast.classList.remove('show'), 2500);
  }

  document.addEventListener('cartfeedback', ({ detail: { card, message } }) => {
    flyToCart(card);
    showToast(card.dataset, message);
  });
})();
