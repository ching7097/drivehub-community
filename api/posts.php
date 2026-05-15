<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

$hot = isset($_GET['hot']);
if ($hot) {
    echo json_encode(Post::listTrending(30), JSON_UNESCAPED_UNICODE);
    exit;
}

$id = (int) ($_GET['id'] ?? 0);
if ($id > 0) {
    $p = Post::find($id);
    echo json_encode($p, JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Specify id= or hot=1']);
