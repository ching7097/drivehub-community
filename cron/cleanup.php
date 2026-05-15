<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

try {
    $st = db()->exec("DELETE FROM post_views WHERE viewed_at < DATE_SUB(NOW(), INTERVAL 14 DAY)");
    fwrite(STDOUT, "Purged old post_views rows.\n");
} catch (\Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
