<?php

const STORE_VIDEOS = [
    'garuda-launch' => [
        'title' => 'Garuda Toys Website Launch',
        'description' => 'A look back at how we announced the launch of the Garuda Toys website.',
        'target' => './#garuda-launch-video',
    ],
    'building-blocks' => [
        'title' => 'A Closer Look at Building Blocks',
        'description' => 'See the colorful pieces up close before exploring the toy collection.',
        'target' => 'shop#building-blocks-video',
    ],
    'screen-free-play' => [
        'title' => 'Screen-Free Play with a Toy Car',
        'description' => 'Watch a toy car in action for a simple play idea away from the screen.',
        'target' => null,
    ],
    'animal-jumping' => [
        'title' => 'Animal Jumping in Action',
        'description' => 'See the green and pink animal bouncers and how they move during play.',
        'target' => 'shop#animal-jumping-video',
    ],
];

const SCREEN_TIME_VIDEO_ARTICLES = ['reduce-screen-time-for-kids', 'impact-of-gadget-use-on-early-childhood'];

function store_video_path(string $key, string $extension, string $base = ''): string {
    return $base . 'assets/videos/' . $key . '.' . $extension;
}

function render_store_video(string $key, string $base = ''): void {
    $video = STORE_VIDEOS[$key];
    ?>
    <video class="store-video-player" controls playsinline preload="none"
        poster="<?= htmlspecialchars(store_video_path($key, 'jpg', $base)) ?>"
        aria-label="<?= htmlspecialchars($video['title']) ?>">
        <source src="<?= htmlspecialchars(store_video_path($key, 'mp4', $base)) ?>" type="video/mp4">
        This browser does not support video playback.
    </video>
    <?php
}
