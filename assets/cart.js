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
    const source = card.querySelector('img');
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
    ], { duration: 800, easing: 'cubic-bezier(.4,0,.2,1)' }).onfinish = () => {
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
  function showToast(data) {
    if (!toast) {
      toast = document.createElement('div');
      toast.className = 'cart-toast';
      toast.setAttribute('role', 'status');
      toast.innerHTML = '<img alt=""><div><strong>✓ Masuk ke keranjang</strong><span></span></div>';
      document.body.appendChild(toast);
    }
    toast.querySelector('img').src = data.img;
    toast.querySelector('span').textContent = data.name;
    requestAnimationFrame(() => toast.classList.add('show'));
    clearTimeout(timer);
    timer = setTimeout(() => toast.classList.remove('show'), 2500);
  }

  // Fase capture: tombol ditangkap sebelum isinya diganti oleh syncProductButtons
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.add-cart-btn, .add-cart-btn-mobile');
    if (!btn || btn.disabled) return;
    const card = btn.closest('.product-item');
    if (!card) return;
    if (!window.IS_LOGGED_IN) return; // cart.js akan minta login dulu

    // Tunggu Cart.add selesai, animasi hanya jika produk benar-benar masuk
    setTimeout(() => {
      if (window.Cart && Cart.inCart && !Cart.inCart(card.dataset.id)) return;
      flyToCart(card);
      showToast(card.dataset);
    }, 50);
  }, true);
})();