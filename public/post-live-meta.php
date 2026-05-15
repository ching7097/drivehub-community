<?php

declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$id = max(0, (int) ($_GET['id'] ?? 0));
if ($id < 1) {
    echo json_encode(['ok' => false, 'error' => 'bad_id'], JSON_UNESCAPED_UNICODE);
    exit;
}

$snap = Post::liveSnapshot($id);
if ($snap === null) {
    echo json_encode(['ok' => false, 'error' => 'not_found'], JSON_UNESCAPED_UNICODE);
    exit;
}

$recent1h = Comment::countRecentOnPost($id, 1);

echo json_encode(
    [
        'ok' => true,
        'comment_count' => $snap['comment_count'],
        'last_activity_at' => $snap['last_activity_at'],
        'recent_1h' => $recent1h,
    ],
    JSON_UNESCAPED_UNICODE
);
