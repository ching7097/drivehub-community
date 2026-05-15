<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

try {
    $n = TrendingService::recomputeAllPublished();
    fwrite(STDOUT, "Recomputed hot scores for {$n} posts.\n");
} catch (\Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
