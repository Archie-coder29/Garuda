const allowStoreVideoAutoplay = 'IntersectionObserver' in window &&
  !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
  !navigator.connection?.saveData;

document.querySelectorAll('[data-store-video-preview]').forEach(preview => {
  const player = document.getElementById(preview.getAttribute('aria-controls'));
  if (!player) return;

  preview.hidden = false;
  player.addEventListener('playing', () => {
    if (document.activeElement === preview) player.focus({ preventScroll: true });
    preview.hidden = true;
  }, { once: true });
  preview.addEventListener('click', () => {
    player.play().catch(() => {});
  });

  if (!allowStoreVideoAutoplay) return;

  const visibleThreshold = 0.35;
  let inView = false;
  let resumeInView = true;
  const observer = new IntersectionObserver(([entry]) => {
    const visible = entry.intersectionRatio >= visibleThreshold;
    if (visible === inView) return;

    inView = visible;
    if (!inView) {
      resumeInView = !player.paused;
      player.pause();
    } else if (resumeInView) {
      player.play().catch(() => {});
    }
  }, { threshold: visibleThreshold });

  observer.observe(player);
});
