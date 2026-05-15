<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');

$offset = max(0, (int) ($_GET['offset'] ?? 0));
$lim = max(10, min(80, (int) ($_GET['lim'] ?? 48)));

$rows = home_feed_array(Post::listTrendingOffset($offset, $lim));

ob_start();
foreach ($rows as $ri => $p) {
    $cc = (int) $p['comment_count'];
    $pill = ($cc >= 72 && ($offset + $ri) % 6 === 0) ? 'HOT' : null;
    view('partials/home_thread_row.php', [
        'p' => $p,
        'pill' => $pill,
        'rank' => null,
        'heatMode' => 'normal',
        'hideBoard' => false,
        'clean' => true,
    ]);
}
$html = ob_get_clean();

echo json_encode([
    'html' => $html,
    'next' => $offset + count($rows),
    'hasMore' => count($rows) >= $lim,
], JSON_UNESCAPED_UNICODE);
