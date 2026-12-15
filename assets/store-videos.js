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
const playbackGroups = new Map();

storeVideoPlayers.forEach(player => {
  const group = player.closest('[data-store-video-sequence]') ?? player;
  const media = player.parentElement;
  if (!playbackGroups.has(group)) playbackGroups.set(group, []);
  playbackGroups.get(group).push({
    player,
    media,
    preview: media.querySelector('[data-store-video-preview]'),
    sound: media.querySelector('[data-store-video-sound]'),
  });
});

playbackGroups.forEach(clips => {
  let activeIndex = 0;
  let inView = !allowStoreVideoAutoplay;

  function playCurrent() {
    const clip = clips[activeIndex];
    clip.player.play().catch(() => {
      if (inView && clips[activeIndex] === clip && clip.player.paused) clip.preview.hidden = false;
    });
  }

  clips.forEach((clip, index) => {
    const { player, media, preview, sound } = clip;

    if (media.dataset.storeVideoCrops) syncStoreVideoCrops(player, media);

    if (clips.length > 1) {
      player.loop = false;
      player.addEventListener('ended', () => {
        if (activeIndex !== index) return;

        sound.hidden = true;
        activeIndex = (index + 1) % clips.length;
        if (inView) playCurrent();
      });
    }

    player.addEventListener('playing', () => {
      if (document.activeElement === preview) player.focus({ preventScroll: true });
      preview.hidden = true;
      sound.hidden = false;
    });
    preview.addEventListener('click', () => {
      if (activeIndex === index) playCurrent();
    });
    player.addEventListener('volumechange', () => {
      sound.setAttribute('aria-pressed', String(!player.muted));
      sound.firstElementChild.textContent = player.muted ? 'volume_off' : 'volume_up';
    });
    sound.addEventListener('click', () => {
      if (activeIndex !== index) return;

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
  });

  if (!allowStoreVideoAutoplay) {
    clips[0].preview.hidden = false;
    return;
  }

  const visibleThreshold = 0.35;
  const observer = new IntersectionObserver(([entry]) => {
    const visible = entry.intersectionRatio >= visibleThreshold;
    if (visible === inView) return;

    inView = visible;
    if (inView) playCurrent();
    else clips[activeIndex].player.pause();
  }, { threshold: visibleThreshold });

  observer.observe(clips[0].media);
});
