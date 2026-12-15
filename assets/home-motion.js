(() => {
  const carousel = document.querySelector('[data-home-carousel]');
  if (!carousel) return;

  const track = carousel.querySelector('.home-carousel-track');
  const viewport = carousel.querySelector('.home-carousel-window');
  const slides = [...carousel.querySelectorAll('.home-slide')];
  const controls = carousel.querySelector('.home-carousel-controls');
  const announcement = controls.querySelector('.home-carousel-announcement');
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const rotationInterval = 4000;
  let current = 0;
  let request = 0;
  let timer;
  let touchStart;
  let ignoreClickUntil = 0;
  let visible = !('IntersectionObserver' in window);

  function canRotate() {
    return visible && !reducedMotion.matches && !document.hidden
      && !slides[current].classList.contains('home-slide--video')
      && !carousel.querySelector(':focus-visible');
  }

  function schedule() {
    clearTimeout(timer);
    if (canRotate()) timer = setTimeout(() => showSlide(current + 1, true), rotationInterval);
  }

  async function showSlide(index, automatic = false) {
    clearTimeout(timer);
    const next = (index + slides.length) % slides.length;
    const latestRequest = ++request;
    const slide = slides[next];
    const template = slide.querySelector('template');
    if (template) template.replaceWith(template.content);
    const image = slide.querySelector('.home-slide-photo img');
    if (image && !image.complete && image.decode) {
      // Keep the current photo on screen while a new slide loads.
      await image.decode().catch(() => {});
    }
    if (request !== latestRequest) return;
    if (automatic && !canRotate()) {
      schedule();
      return;
    }

    slides[current].inert = true;
    slides[current].setAttribute('aria-hidden', 'true');
    current = next;
    slide.inert = false;
    slide.removeAttribute('aria-hidden');
    track.style.setProperty('--slide-index', current);
    if (!automatic) {
      announcement.textContent = `Slide ${current + 1} of ${slides.length}. ${slide.querySelector('.home-slide-title').textContent}`;
    }
    schedule();
  }

  controls.querySelector('[data-carousel-prev]').addEventListener('click', () => showSlide(current - 1));
  controls.querySelector('[data-carousel-next]').addEventListener('click', () => showSlide(current + 1));
  controls.addEventListener('keydown', event => {
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    event.preventDefault();
    showSlide(current + (event.key === 'ArrowRight' ? 1 : -1));
  });

  viewport.addEventListener('pointerdown', event => {
    if (event.pointerType !== 'touch' || !event.isPrimary) return;
    touchStart = { id: event.pointerId, x: event.clientX, y: event.clientY };
  });
  viewport.addEventListener('pointerup', event => {
    if (touchStart?.id !== event.pointerId) return;
    const dx = event.clientX - touchStart.x;
    const dy = event.clientY - touchStart.y;
    touchStart = undefined;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy)) {
      ignoreClickUntil = performance.now() + 400;
      showSlide(current + (dx < 0 ? 1 : -1));
    }
  });
  viewport.addEventListener('pointercancel', () => { touchStart = undefined; });
  viewport.addEventListener('click', event => {
    if (event.detail && performance.now() < ignoreClickUntil) event.preventDefault();
  }, true);

  carousel.addEventListener('focusin', schedule);
  carousel.addEventListener('focusout', () => queueMicrotask(schedule));
  document.addEventListener('visibilitychange', schedule);
  reducedMotion.addEventListener('change', schedule);

  if ('IntersectionObserver' in window) {
    const visibility = new IntersectionObserver(([entry]) => {
      visible = entry.intersectionRatio >= .25;
      schedule();
    }, { threshold: .25 });
    visibility.observe(carousel);

    const reveal = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-revealed');
        observer.unobserve(entry.target);
      });
    }, { threshold: .12 });
    document.querySelectorAll('[data-home-reveal]').forEach(section => reveal.observe(section));
    document.documentElement.classList.add('home-reveal-ready');
  }

  controls.hidden = false;
  schedule();
})();

(() => {
  const faq = document.querySelector('[data-faq-refresh]');
  if (!faq) return;

  async function refresh() {
    try {
      const response = await fetch('related-refresh', {
        method: 'POST',
        body: new URLSearchParams({ type: 'faq' }),
      });
      if (!response.ok) return;
      const { links } = await response.json();
      if (!links) return;

      for (const item of faq.querySelectorAll('[data-faq-key]')) {
        const related = item.querySelector('[data-faq-related]');
        const link = related.querySelector('a');
        const article = links[item.dataset.faqKey];
        if (article) {
          link.href = article.href;
          link.textContent = article.title;
        }
        related.hidden = !article;
      }
    } catch {
      // Keep the server-rendered links if the recommendation request fails.
    }
  }

  if (document.readyState === 'complete') refresh();
  else window.addEventListener('load', refresh, { once: true });
})();
