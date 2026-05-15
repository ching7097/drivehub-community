<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=UTF-8');

$seed = isset($_GET['s']) ? (int) $_GET['s'] : (int) (microtime(true) * 1000) % 240000;
$off = ($seed % 120) * 2;

$rows = home_feed_array(Comment::recentSiteWidePaged($off, 28));
if ($rows === []) {
    $rows = home_feed_array(Comment::recentSiteWide(24));
}
if ($rows === []) {
    $rows = home_demo_fallback_comments(20);
}

ob_start();
view('partials/home_comment_war_lines.php', ['warRows' => $rows]);
$html = ob_get_clean();

echo json_encode(['html' => $html], JSON_UNESCAPED_UNICODE);
