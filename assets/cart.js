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

  function requireLogin() {
    if (!LOGGED_IN) {
      if (confirm('You need to sign in first to use the cart. Go to the login page now?')) {
        window.location.href = BASE + 'login.php';
      }
      return false;
    }
    return true;
  }

  // Add one unit of a product (or increment qty if already present)
  function addItem(data, qty) {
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
    window.location.href = BASE + 'payment.php';
  }

  // Called by payment.php to finalize the order after shipping is chosen
  // Called by payment.php to finalize the order after shipping & payment are chosen
  function placeOrder(shippingKey, paymentKey, onDone) {
    if (!requireLogin()) return;
    const cart = getCart();
    if (cart.length === 0) { onDone && onDone({ success: false, message: 'Your cart is empty.' }); return; }

    fetch(BASE + 'checkout.php', {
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
      if (res.success) { saveCart([]); }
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
    if (typeof window.syncFavButtons === 'function') window.syncFavButtons();
  }
  window.Fav = { toggle: toggleFav, has: isFav };

  // Public API
  window.Cart = {
    add: addItem,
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
    if (typeof window.syncProductButtons === 'function') window.syncProductButtons();
  });
  window.addEventListener('storage', function (e) { if (e.key === CART_KEY) afterChange(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
})();
