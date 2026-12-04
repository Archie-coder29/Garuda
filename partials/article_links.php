<?php

function article_external_url($url) {
    $url = trim((string) $url);
    $parts = parse_url(strpos($url, '//') === 0 ? 'https:' . $url : $url);
    if (empty($parts['host']) || !in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
        return '';
    }
    if (article_commercial_url($url) && rtrim($parts['path'] ?? '', '/') === '/3-5-tahun/mainan-edukasi-anak') {
        return 'https://www.akudankau.co.id/3-5-tahun/mainan-edukasi-anak';
    }
    return $url;
}

function article_commercial_url($url) {
    $host = strtolower(rtrim((string) parse_url($url, PHP_URL_HOST), '.'));
    return $host === 'akudankau.co.id' || substr($host, -strlen('.akudankau.co.id')) === '.akudankau.co.id';
}

function article_external_attributes($url) {
    $rel = 'noopener noreferrer' . (article_commercial_url($url) ? ' nofollow' : '');
    return ' target="_blank" rel="' . $rel . '"';
}
