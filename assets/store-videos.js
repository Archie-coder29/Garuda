const allowStoreVideoAutoplay = 'IntersectionObserver' in window &&
  !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
  !navigator.connection?.saveData;

document.querySelectorAll('[data-store-video-preview]').forEach(preview => {
  const player = document.getElementById(preview.getAttribute('aria-controls'));
  if (!player) return;

  player.addEventListener('playing', () => {
    if (document.activeElement === preview) player.focus({ preventScroll: true });
    preview.hidden = true;
  });
  preview.addEventListener('click', () => {
    player.play().catch(() => {});
  });

  if (!allowStoreVideoAutoplay) {
    preview.hidden = false;
    return;
  }

  const visibleThreshold = 0.35;
  let inView = false;
  const observer = new IntersectionObserver(([entry]) => {
    const visible = entry.intersectionRatio >= visibleThreshold;
    if (visible === inView) return;

    inView = visible;
    if (!inView) {
      player.pause();
    } else {
      player.play().catch(() => {
        if (inView) preview.hidden = false;
      });
    }
  }, { threshold: visibleThreshold });

  observer.observe(player);
});
