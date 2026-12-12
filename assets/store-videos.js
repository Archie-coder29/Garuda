document.querySelectorAll('[data-store-video-preview]').forEach(preview => {
  const player = document.getElementById(preview.getAttribute('aria-controls'));
  if (!player) return;

  preview.hidden = false;
  preview.addEventListener('click', () => {
    preview.hidden = true;
    player.focus({ preventScroll: true });
    player.play().catch(() => {});
  });
});
