<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$postId = (int) ($_GET['post_id'] ?? 0);
if ($postId < 1) {
    http_response_code(400);
    echo json_encode(['error' => 'post_id required']);
    exit;
}

$sort = (string) ($_GET['sort'] ?? 'popular');
echo json_encode(Comment::forPost($postId, $sort), JSON_UNESCAPED_UNICODE);
