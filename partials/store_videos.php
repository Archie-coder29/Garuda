<?php

const STORE_VIDEOS = [
    'garuda-toys-hero' => [
        'title' => ['Garuda Toys', 'in Action'],
        'poster_alt' => 'Two presenters talking at a table with a toy between them',
    ],
    'garuda-launch' => [
        'title' => ['Garuda Toys', 'Website Launch'],
        'feature_title' => ['50% Off', 'Your First Purchase'],
        'label' => 'Garuda Toys Website Launch',
        'poster_alt' => 'Garuda Toys website launch poster on a black gate',
        'description' => 'Enjoy the discount across all our educational toy collections on your first Garuda Toys order.',
    ],
    'first-purchase-promo' => [
        'title' => ['Garuda Toys', 'First Purchase Promo'],
        'poster_alt' => 'A presenter reads a Garuda Toys promotional flyer in front of a gate',
    ],
    'building-blocks' => [
        'title' => ['Building Blocks', 'Up Close'],
        'poster_alt' => 'Colorful building blocks scattered across a tiled floor',
        'frame_crops' => [
            ['start' => 0, 'left' => 222, 'width' => 202],
            ['start' => 3.083333, 'left' => 80, 'width' => 480],
        ],
    ],
    'screen-free-play' => [
        'title' => ['Screen-Free Play', 'with a Toy Car'],
        'label' => 'Parenting Guide',
        'poster_alt' => 'Green toy sports car on a smooth floor',
        'description' => 'Watch a toy car in action for a simple play idea away from the screen.',
    ],
    'animal-jumping' => [
        'title' => ['Animal', 'Jumping'],
        'feature_title' => ['Animal Jumping', '& Building Blocks'],
        'label' => 'Holiday Spotlight',
        'poster_alt' => 'Presenter standing beside green and pink animal bouncers',
        'description' => 'Watch the animal bouncers in action and get a closer look at the colorful building blocks.',
    ],
];

function store_toy_car_product_path(mysqli $conn): ?string {
    $result = $conn->query("SELECT id, nama_produk FROM products
        WHERE LOWER(nama_produk) REGEXP 'mobil balap|sports car|race car|toy car|spinning car|remote control jeep|remote control cargo truck'
        ORDER BY (stok > 0) DESC,
            CASE WHEN LOWER(nama_produk) REGEXP 'mobil balap|sports car|race car|toy car|spinning car' THEN 0
                 WHEN LOWER(nama_produk) LIKE '%jeep%' THEN 1 ELSE 2 END,
            id DESC LIMIT 1");
    $product = $result ? $result->fetch_assoc() : null;
    return $product ? product_path($product) : null;
}

function store_animal_jumping_product_path(mysqli $conn): ?string {
    $result = $conn->query("SELECT id, nama_produk FROM products
        WHERE LOWER(nama_produk) LIKE '%animal jumping%'
        ORDER BY (LOWER(TRIM(nama_produk)) = 'animal jumping') DESC, id DESC LIMIT 1");
    $product = $result ? $result->fetch_assoc() : null;
    return $product ? product_path($product) : null;
}

function store_playtime_article_path(mysqli $conn): ?string {
    $result = $conn->query("SELECT id, slug FROM articles
        WHERE LOWER(status) = 'published' AND (external_url IS NULL OR TRIM(external_url) = '')
        AND slug = 'playtime-social-communication-skills' ORDER BY id LIMIT 1");
    $article = $result ? $result->fetch_assoc() : null;
    return $article ? article_path($article) : null;
}

function render_store_video_frame(string $key): void {
    $video = STORE_VIDEOS[$key];
    $title = implode(' ', $video['title']);
    $playerId = 'store-player-' . $key;
    $asset = 'assets/videos/' . $key;
    $videoFile = $asset . '.mp4';
    $posterFile = $asset . '.jpg';
    $posterPath = __DIR__ . '/../' . $posterFile;
    [$posterWidth, $posterHeight] = getimagesize($posterPath) ?: [16, 9];
    $posterUrl = $posterFile . '?v=' . filemtime($posterPath);
    ?>
    <figure class="store-video-frame">
        <div class="store-video-media"<?php if (!empty($video['frame_crops'])): ?> data-store-video-crops="<?= htmlspecialchars(json_encode($video['frame_crops'])) ?>"<?php endif; ?>>
            <video id="<?= htmlspecialchars($playerId) ?>" class="store-video-player" muted loop playsinline preload="none" tabindex="-1"
                width="<?= $posterWidth ?>" height="<?= $posterHeight ?>"
                poster="<?= htmlspecialchars($posterUrl) ?>" aria-label="<?= htmlspecialchars($title) ?>">
                <source src="<?= htmlspecialchars($videoFile) ?>?v=<?= filemtime(__DIR__ . '/../' . $videoFile) ?>" type="video/mp4">
                This browser does not support video playback.
            </video>
            <button class="store-video-preview" type="button" aria-controls="<?= htmlspecialchars($playerId) ?>"
                aria-label="Play <?= htmlspecialchars($title) ?>" data-store-video-preview hidden>
                <img src="<?= htmlspecialchars($posterUrl) ?>" alt="<?= htmlspecialchars($video['poster_alt']) ?>" decoding="async">
                <span class="store-video-play" aria-hidden="true"></span>
            </button>
            <button class="store-video-sound" type="button" aria-controls="<?= htmlspecialchars($playerId) ?>"
                aria-label="Sound for <?= htmlspecialchars($title) ?>" aria-pressed="false" data-store-video-sound hidden>
                <span class="material-symbols-outlined" aria-hidden="true">volume_off</span>
            </button>
        </div>
    </figure>
    <?php
}

function render_store_video_feature(string $key, array $primaryLink, array $secondaryLinks = [], array $companions = []): void {
    $video = STORE_VIDEOS[$key];
    $featureTitle = $video['feature_title'] ?? $video['title'];
    $headingId = $key . '-heading';
    ?>
    <section id="<?= htmlspecialchars($key) ?>-video" class="store-video-section store-video-feature store-video-feature--<?= htmlspecialchars($key) ?><?= $companions ? ' store-video-feature--paired' : '' ?>" aria-labelledby="<?= htmlspecialchars($headingId) ?>">
        <span class="store-video-garland" aria-hidden="true"></span>
        <span class="store-video-garland store-video-garland--right" aria-hidden="true"></span>
        <div class="store-video-feature-copy">
            <p class="store-video-label"><?= htmlspecialchars($video['label']) ?></p>
            <h2 id="<?= htmlspecialchars($headingId) ?>"><?= htmlspecialchars($featureTitle[0]) ?> <span><?= htmlspecialchars($featureTitle[1]) ?></span></h2>
            <p class="store-video-copy"><?= htmlspecialchars($video['description']) ?></p>
            <div class="store-video-links">
                <?php foreach ([$primaryLink, ...$secondaryLinks] as [$href, $linkLabel]): ?>
                <a class="store-video-link" href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($linkLabel) ?> <span aria-hidden="true">&rarr;</span></a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="store-video-feature-media">
            <?php render_store_video_frame($key); ?>
            <?php foreach ($companions as $companionKey): ?>
            <div id="<?= htmlspecialchars($companionKey) ?>-video" class="store-video-section store-video-companion">
                <?php render_store_video_frame($companionKey); ?>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php
}
