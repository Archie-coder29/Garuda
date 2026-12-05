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
