const allowStoreVideoAutoplay = 'IntersectionObserver' in window &&
  !window.matchMedia('(prefers-reduced-motion: reduce)').matches &&
  !navigator.connection?.saveData;

function syncStoreVideoCrops(player, media) {
  const crops = JSON.parse(media.dataset.storeVideoCrops).reverse();
  let activeCrop;

  const update = time => {
    const crop = crops.find(({ start }) => time >= start);
    if (!crop || activeCrop === crop) return;

    activeCrop = crop;
    const sourceWidth = player.videoWidth || player.width;
    const sourceHeight = player.videoHeight || player.height;
    media.style.setProperty('--video-crop-ratio', `${crop.width} / ${sourceHeight}`);
    media.style.setProperty('--video-crop-width', `${100 * sourceWidth / crop.width}%`);
    media.style.setProperty('--video-crop-left', `${-100 * crop.left / crop.width}%`);
    media.classList.add('store-video-media--cropped');
  };

  update(player.currentTime);
  player.addEventListener('seeked', () => update(player.currentTime));
  if ('requestVideoFrameCallback' in player) {
    const updateForFrame = (_, frame) => {
      update(frame.mediaTime);
      player.requestVideoFrameCallback(updateForFrame);
    };
    player.requestVideoFrameCallback(updateForFrame);
  } else {
    player.addEventListener('timeupdate', () => update(player.currentTime));
  }
}

const storeVideoPlayers = document.querySelectorAll('.store-video-player');
storeVideoPlayers.forEach(player => {
  const media = player.parentElement;
  const preview = media.querySelector('[data-store-video-preview]');
  const sound = media.querySelector('[data-store-video-sound]');

  if (media.dataset.storeVideoCrops) syncStoreVideoCrops(player, media);

  player.addEventListener('playing', () => {
    if (document.activeElement === preview) player.focus({ preventScroll: true });
    preview.hidden = true;
    sound.hidden = false;
  });
  preview.addEventListener('click', () => {
    player.play().catch(() => {});
  });
  player.addEventListener('volumechange', () => {
    sound.setAttribute('aria-pressed', String(!player.muted));
    sound.firstElementChild.textContent = player.muted ? 'volume_off' : 'volume_up';
  });
  sound.addEventListener('click', () => {
    if (!player.muted) {
      player.muted = true;
      return;
    }

    storeVideoPlayers.forEach(other => {
      if (other !== player) other.muted = true;
    });
    player.muted = false;
    player.play().catch(() => { player.muted = true; });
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

  observer.observe(media);
});
