<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

if (isset($_GET['leaderboard'])) {
    $st = db()->query('SELECT id, nickname, reputation FROM users ORDER BY reputation DESC, id ASC LIMIT 50');
    echo json_encode($st->fetchAll(), JSON_UNESCAPED_UNICODE);
    exit;
}

$q = $_GET['q'] ?? '';
if (!is_string($q) || trim($q) === '') {
    http_response_code(400);
    echo json_encode(['error' => 'q or leaderboard required']);
    exit;
}

try {
    $rows = Post::search(trim($q), 1, 25);
} catch (Throwable $e) {
    $rows = [];
}
if (!$rows) {
    $rows = Post::searchFallback(trim($q), 1, 25);
}
echo json_encode($rows, JSON_UNESCAPED_UNICODE);
