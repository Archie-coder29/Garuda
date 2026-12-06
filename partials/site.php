<?php

const SITE_URL = 'https://garuda-toys.free.nf/';

function site_url(string $path = ''): string {
    return SITE_URL . $path;
}

function catalog_image_path(?string $filename): string {
    $filename = ltrim(trim($filename ?? ''), '/');
    $parts = explode('/', $filename);
    if ($filename === '' || $filename === 'default_article.jpg'
        || strpbrk($filename, "\\:") !== false || strpos($filename, "\0") !== false
        || array_intersect($parts, ['', '.', '..'])
        || !is_file(__DIR__ . '/../Images/' . $filename)) {
        return 'Images/logo.jpg';
    }

    return 'Images/' . implode('/', array_map('rawurlencode', $parts));
}

function catalog_image_alt(string $imagePath, ?string $description, string $productName): string {
    if ($imagePath === 'Images/logo.jpg') {
        return 'Garuda Toys';
    }

    // Older catalog imports may still contain the original long descriptions.
    $shortDescriptions = [
        'Smooth natural wooden Montessori object permanence box with tray and red wooden ball' => 'Wooden box with red ball',
        'Colorful soft PVC stacking rings tower and embossed number blocks set for babies 6 months and up' => 'Stacking rings and number blocks',
        'Set of pastel soft squeeze animal building blocks with embossed numbers and shapes for babies' => 'Pastel animal number blocks',
        'Natural wooden Montessori busy board with 8 different toggle switches and colorful LED lights' => 'Busy board with LED switches',
        'Wooden permanence box with red ball' => 'Wooden box with red ball',
        'Soft stacking rings and number blocks' => 'Stacking rings and number blocks',
        'Pastel animal blocks with raised numbers' => 'Pastel animal number blocks',
        'Wooden busy board with switches and LEDs' => 'Busy board with LED switches',
    ];
    $description = trim($description ?? '');
    return $shortDescriptions[$description] ?? ($description !== '' ? $description : $productName);
}
