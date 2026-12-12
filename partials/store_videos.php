<?php

const STORE_VIDEOS = [
    'garuda-launch' => [
        'title' => 'Garuda Toys Website Launch',
        'poster_alt' => 'Garuda Toys website launch poster on a black gate',
        'description' => 'A look back at how we announced the launch of the Garuda Toys website.',
    ],
    'building-blocks' => [
        'title' => 'A Closer Look at Building Blocks',
        'poster_alt' => 'Colorful building blocks scattered across a tiled floor',
        'description' => 'See the colorful pieces up close before exploring the toy collection.',
    ],
    'screen-free-play' => [
        'title' => 'Screen-Free Play with a Toy Car',
        'poster_alt' => 'Green toy sports car on a smooth floor',
        'description' => 'Watch a toy car in action for a simple play idea away from the screen.',
    ],
    'animal-jumping' => [
        'title' => 'Animal Jumping in Action',
        'poster_alt' => 'Presenter standing beside green and pink animal bouncers',
        'description' => 'See the green and pink animal bouncers and how they move during play.',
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

function render_store_video(string $key): void {
    $video = STORE_VIDEOS[$key];
    $id = 'store-player-' . $key;
    $asset = 'assets/videos/' . $key;
    ?>
    <div class="store-video-media">
        <video id="<?= htmlspecialchars($id) ?>" class="store-video-player" controls playsinline preload="none"
            poster="<?= htmlspecialchars($asset . '.jpg') ?>" aria-label="<?= htmlspecialchars($video['title']) ?>">
            <source src="<?= htmlspecialchars($asset . '.mp4') ?>" type="video/mp4">
            This browser does not support video playback.
        </video>
        <button class="store-video-preview" type="button" aria-controls="<?= htmlspecialchars($id) ?>"
            aria-label="Play <?= htmlspecialchars($video['title']) ?>" data-store-video-preview hidden>
            <img src="<?= htmlspecialchars($asset . '.jpg') ?>" alt="<?= htmlspecialchars($video['poster_alt']) ?>" loading="lazy" decoding="async">
            <span class="store-video-play" aria-hidden="true"></span>
        </button>
    </div>
    <?php
}

function render_store_video_card(string $key, array $links): void {
    $video = STORE_VIDEOS[$key];
    ?>
    <figure id="<?= htmlspecialchars($key) ?>-video" class="store-video-section store-video-card">
        <?php render_store_video($key); ?>
        <figcaption>
            <h3><?= htmlspecialchars($video['title']) ?></h3>
            <p class="store-video-copy"><?= htmlspecialchars($video['description']) ?></p>
            <div class="store-video-links">
                <?php foreach ($links as [$href, $linkLabel]): ?>
                <a class="store-video-link" href="<?= htmlspecialchars($href) ?>"><?= htmlspecialchars($linkLabel) ?> <span aria-hidden="true">&rarr;</span></a>
                <?php endforeach; ?>
            </div>
        </figcaption>
    </figure>
    <?php
}
