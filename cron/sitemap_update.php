<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

try {
    $rows = Post::listRecentIdsForSitemap(50000);
    $base = rtrim(BASE_URL, '/');
    $pub = dirname(__DIR__) . '/public/sitemap.xml';
    $xml = new XMLWriter();
    $xml->openMemory();
    $xml->startDocument('1.0', 'UTF-8');
    $xml->startElement('urlset');
    $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

    $xml->startElement('url');
    $xml->writeElement('loc', $base . '/index.php');
    $xml->writeElement('changefreq', 'hourly');
    $xml->writeElement('priority', '1.0');
    $xml->endElement();

    foreach ($rows as $r) {
        $loc = $base . '/post.php?id=' . (int) $r['id'] . '&slug=' . rawurlencode((string) $r['slug']);
        $xml->startElement('url');
        $xml->writeElement('loc', $loc);
        $lm = date('c', strtotime($r['updated_at']));
        $xml->writeElement('lastmod', $lm);
        $xml->writeElement('changefreq', 'daily');
        $xml->writeElement('priority', '0.8');
        $xml->endElement();
    }

    foreach (Category::all() as $c) {
        $xml->startElement('url');
        $xml->writeElement('loc', $base . '/forum.php?c=' . rawurlencode((string) $c['slug']));
        $xml->writeElement('changefreq', 'daily');
        $xml->writeElement('priority', '0.7');
        $xml->endElement();
    }

    $hubFile = dirname(__DIR__) . '/config/media_hubs.php';
    if (is_file($hubFile)) {
        /** @var array{brands?: array<string, mixed>, topics?: array<string, mixed>} $hubCfg */
        $hubCfg = require $hubFile;
        foreach (array_keys($hubCfg['brands'] ?? []) as $bs) {
            $xml->startElement('url');
            $xml->writeElement('loc', $base . '/brand-hub.php?b=' . rawurlencode((string) $bs));
            $xml->writeElement('changefreq', 'hourly');
            $xml->writeElement('priority', '0.75');
            $xml->endElement();
        }
        foreach (array_keys($hubCfg['topics'] ?? []) as $ts) {
            $xml->startElement('url');
            $xml->writeElement('loc', $base . '/topic-hub.php?t=' . rawurlencode((string) $ts));
            $xml->writeElement('changefreq', 'hourly');
            $xml->writeElement('priority', '0.75');
            $xml->endElement();
        }
    }

    $xml->startElement('url');
    $xml->writeElement('loc', $base . '/hubs.php');
    $xml->writeElement('changefreq', 'daily');
    $xml->writeElement('priority', '0.72');
    $xml->endElement();

    $xml->endElement();
    file_put_contents($pub, $xml->outputMemory());
    fwrite(STDOUT, "Wrote sitemap (" . count($rows) . " posts).\n");
} catch (\Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
