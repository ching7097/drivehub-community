<?php

declare(strict_types=1);

final class Post
{
    public static function find(int $id): ?array
    {
        $st = db()->prepare(
            'SELECT p.*, c.slug AS category_slug, c.name AS category_name,
                    u.nickname AS author_nickname, u.reputation AS author_reputation,
                    u.banned_until AS author_banned_until, u.created_at AS author_joined_at
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             JOIN users u ON u.id = p.user_id
             WHERE p.id = ? LIMIT 1'
        );
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function uniqueSlug(string $base): string
    {
        $slug = slugify($base);
        $check = db()->prepare('SELECT COUNT(*) n FROM posts WHERE slug = ?');
        for ($i = 0; $i < 12; $i++) {
            $candidate = $i === 0 ? $slug : $slug . '-' . bin2hex(random_bytes(2));
            $check->execute([$candidate]);
            if ((int) $check->fetch()['n'] === 0) {
                return $candidate;
            }
        }
        return $slug . '-' . bin2hex(random_bytes(4));
    }

    public static function create(
        int $userId,
        int $categoryId,
        string $title,
        string $content,
        bool $anonymous,
        ?string $vehicleBrand,
        ?string $imagePath
    ): int {
        $slug = self::uniqueSlug($title);
        $st = db()->prepare(
            'INSERT INTO posts (user_id, category_id, title, slug, content, image_path, vehicle_brand, is_anonymous)
             VALUES (?,?,?,?,?,?,?,?)'
        );
        $st->execute([
            $userId,
            $categoryId,
            $title,
            $slug,
            $content,
            $imagePath,
            $vehicleBrand ? trim($vehicleBrand) : null,
            $anonymous ? 1 : 0,
        ]);
        $id = (int) db()->lastInsertId();
        Category::bumpPostCount($categoryId, 1);
        TrendingService::recomputeHotScoreForPost($id);
        return $id;
    }

    public static function recordView(int $postId): void
    {
        $ins = db()->prepare('INSERT INTO post_views (post_id) VALUES (?)');
        $ins->execute([$postId]);
        $up = db()->prepare('UPDATE posts SET view_count = view_count + 1 WHERE id = ? AND status = \'published\'');
        $up->execute([$postId]);
    }

    public static function listTrending(int $limit = 12): array
    {
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY p.hot_score DESC, p.last_activity_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * Trending page for infinite home stream (same sort as listTrending).
     *
     * @return list<array<string,mixed>>
     */
    public static function listTrendingOffset(int $offset, int $limit): array
    {
        $off = max(0, $offset);
        $lim = max(1, min(100, $limit));
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY p.hot_score DESC, p.last_activity_at DESC, p.id DESC
             LIMIT ? OFFSET ?"
        );
        $st->bindValue(1, $lim, PDO::PARAM_INT);
        $st->bindValue(2, $off, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * Batch-fill author_nickname for list rows that only have user_id.
     *
     * @param list<array<string,mixed>> $posts
     * @return list<array<string,mixed>>
     */
    public static function hydrateAuthorNicknames(array $posts): array
    {
        if ($posts === []) {
            return [];
        }
        $need = [];
        foreach ($posts as $p) {
            $uid = (int) ($p['user_id'] ?? 0);
            if ($uid < 1) {
                continue;
            }
            if (!isset($p['author_nickname']) || (string) $p['author_nickname'] === '') {
                $need[$uid] = true;
            }
        }
        if ($need === []) {
            return $posts;
        }
        $ids = array_keys($need);
        $ph = implode(',', array_fill(0, count($ids), '?'));
        $st = db()->prepare("SELECT id, nickname FROM users WHERE id IN ({$ph})");
        $st->execute(array_map(static fn (int $id): int => $id, $ids));
        $map = [];
        foreach ($st->fetchAll() as $row) {
            $map[(int) $row['id']] = (string) $row['nickname'];
        }
        foreach ($posts as $i => $p) {
            $uid = (int) ($p['user_id'] ?? 0);
            if ($uid > 0 && ($posts[$i]['author_nickname'] ?? '') === '' && isset($map[$uid])) {
                $posts[$i]['author_nickname'] = $map[$uid];
            }
        }

        return $posts;
    }

    public static function listHotRaw(int $limit = 15): array
    {
        return self::listTrending($limit);
    }

    public static function listMostCommented(int $limit = 10): array
    {
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY p.comment_count DESC, p.last_activity_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function listLatest(int $limit = 20): array
    {
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
             ORDER BY p.created_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function listByCategory(int $categoryId, int $page, int $perPage = 25): array
    {
        $off = max(0, ($page - 1) * $perPage);
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND p.category_id = ?
             ORDER BY p.last_activity_at DESC
             LIMIT ? OFFSET ?"
        );
        $st->bindValue(1, $categoryId, PDO::PARAM_INT);
        $st->bindValue(2, $perPage, PDO::PARAM_INT);
        $st->bindValue(3, $off, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function brandHighlights(int $limitGroups = 8, int $perBrand = 3): array
    {
        $st = db()->query(
            "SELECT vehicle_brand FROM posts
             WHERE status = 'published' AND vehicle_brand IS NOT NULL AND vehicle_brand <> ''
             GROUP BY vehicle_brand
             ORDER BY COUNT(*) DESC, MAX(last_activity_at) DESC
             LIMIT " . (int) $limitGroups
        );
        $brands = $st->fetchAll(PDO::FETCH_COLUMN);
        $out = [];
        foreach ($brands as $b) {
            if (!is_string($b) || $b === '') {
                continue;
            }
            $q = db()->prepare(
                "SELECT p.*, c.slug AS category_slug, c.name AS category_name
                 FROM posts p
                 JOIN categories c ON c.id = p.category_id
                 WHERE p.status = 'published' AND p.vehicle_brand = ?
                 ORDER BY p.hot_score DESC
                 LIMIT ?"
            );
            $q->execute([$b, $perBrand]);
            $out[$b] = $q->fetchAll();
        }
        return $out;
    }

    /**
     * When vehicle_brand is sparse: rails grouped by busiest boards (still feels “brand-heavy”).
     *
     * @return array<string, list<array<string,mixed>>>
     */
    public static function fallbackBrandRails(int $groupLimit = 6, int $per = 4): array
    {
        $limG = max(1, min(20, $groupLimit));
        $st = db()->prepare(
            'SELECT c.id, c.name FROM categories c
             WHERE c.post_count > 0
             ORDER BY c.post_count DESC, c.sort_order ASC, c.id ASC
             LIMIT ?'
        );
        $st->bindValue(1, $limG, PDO::PARAM_INT);
        $st->execute();
        $cats = $st->fetchAll();
        $out = [];
        $per = max(1, min(12, $per));
        foreach ($cats as $c) {
            $q = db()->prepare(
                "SELECT p.*, cat.slug AS category_slug, cat.name AS category_name
                 FROM posts p
                 JOIN categories cat ON cat.id = p.category_id
                 WHERE p.status = 'published' AND p.category_id = ?
                 ORDER BY p.hot_score DESC, p.last_activity_at DESC
                 LIMIT ?"
            );
            $q->execute([(int) $c['id'], $per]);
            $rows = $q->fetchAll();
            if ($rows) {
                $out[(string) $c['name']] = $rows;
            }
        }
        return $out;
    }

    public static function search(string $q, int $page, int $perPage = 20): array
    {
        $term = trim($q);
        if ($term === '') {
            return [];
        }
        $off = max(0, ($page - 1) * $perPage);
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name,
                    MATCH(p.title, p.content) AGAINST (? IN BOOLEAN MODE) AS rel
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
               AND MATCH(p.title, p.content) AGAINST (? IN BOOLEAN MODE)
             ORDER BY rel DESC, p.last_activity_at DESC
             LIMIT ? OFFSET ?"
        );
        $bool = preg_replace('/[^\p{L}\p{N}\s\-"]+/u', ' ', $term);
        $bool = trim(preg_replace('/\s+/', ' ', $bool) ?? '');
        if ($bool === '') {
            return [];
        }
        $st->execute([$bool, $bool, $perPage, $off]);
        return $st->fetchAll();
    }

    public static function searchFallback(string $q, int $page, int $perPage = 20): array
    {
        $term = '%' . str_replace(['%', '_'], ['\\%', '\\_'], trim($q)) . '%';
        $off = max(0, ($page - 1) * $perPage);
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND (p.title LIKE ? OR p.content LIKE ?)
             ORDER BY p.last_activity_at DESC
             LIMIT ? OFFSET ?"
        );
        $st->execute([$term, $term, $perPage, $off]);
        return $st->fetchAll();
    }

    public static function vote(int $userId, int $postId, int $value): void
    {
        if ($value !== 1 && $value !== -1 && $value !== 0) {
            return;
        }
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $cur = $pdo->prepare('SELECT vote FROM post_votes WHERE user_id = ? AND post_id = ? FOR UPDATE');
            $cur->execute([$userId, $postId]);
            $row = $cur->fetch();
            $prev = $row ? (int) $row['vote'] : 0;

            if ($value === 0) {
                if ($prev !== 0) {
                    $del = $pdo->prepare('DELETE FROM post_votes WHERE user_id = ? AND post_id = ?');
                    $del->execute([$userId, $postId]);
                    self::recountVotes($postId);
                    $author = self::authorId($postId);
                    if ($author && $author !== $userId) {
                        User::adjustReputation($author, -self::postVoteReputationImpact($prev));
                    }
                }
                $pdo->commit();
                TrendingService::recomputeHotScoreForPost($postId);
                return;
            }

            if ($prev === $value) {
                $pdo->commit();
                return;
            }

            $ins = $pdo->prepare(
                'INSERT INTO post_votes (user_id, post_id, vote) VALUES (?,?,?)
                 ON DUPLICATE KEY UPDATE vote = VALUES(vote), created_at = CURRENT_TIMESTAMP'
            );
            $ins->execute([$userId, $postId, $value]);
            self::recountVotes($postId);

            $author = self::authorId($postId);
            if ($author && $author !== $userId) {
                $deltaRep = self::postVoteReputationImpact($value) - self::postVoteReputationImpact($prev);
                if ($deltaRep !== 0) {
                    User::adjustReputation($author, $deltaRep);
                }
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        TrendingService::recomputeHotScoreForPost($postId);
    }

    private static function authorId(int $postId): ?int
    {
        $st = db()->prepare('SELECT user_id FROM posts WHERE id = ?');
        $st->execute([$postId]);
        $r = $st->fetch();
        return $r ? (int) $r['user_id'] : null;
    }

    private static function postVoteReputationImpact(int $vote): int
    {
        return match ($vote) {
            1 => 3,
            -1 => -2,
            default => 0,
        };
    }

    public static function recountVotes(int $postId): void
    {
        $st = db()->prepare(
            "UPDATE posts SET
                like_count = (SELECT COUNT(*) FROM post_votes WHERE post_id = ? AND vote = 1),
                dislike_count = (SELECT COUNT(*) FROM post_votes WHERE post_id = ? AND vote = -1)
             WHERE id = ?"
        );
        $st->execute([$postId, $postId, $postId]);
    }

    public static function touchActivity(int $postId): void
    {
        $st = db()->prepare('UPDATE posts SET last_activity_at = NOW() WHERE id = ?');
        $st->execute([$postId]);
    }

    public static function recountComments(int $postId): void
    {
        $st = db()->prepare(
            "UPDATE posts p SET comment_count = (
                SELECT COUNT(*) FROM comments co WHERE co.post_id = p.id AND co.status = 'visible'
            ) WHERE p.id = ?"
        );
        $st->execute([$postId]);
    }

    public static function setStatus(int $postId, string $status): void
    {
        $st = db()->prepare("UPDATE posts SET status = ? WHERE id = ?");
        $st->execute([$status, $postId]);
    }

    public static function deleteHard(int $postId): void
    {
        $p = self::find($postId);
        if ($p && $p['status'] === 'published') {
            Category::bumpPostCount((int) $p['category_id'], -1);
        }
        $st = db()->prepare('DELETE FROM posts WHERE id = ?');
        $st->execute([$postId]);
    }

    public static function listRecentIdsForSitemap(int $max = 20000): array
    {
        $st = db()->prepare(
            "SELECT id, slug, updated_at FROM posts WHERE status = 'published' ORDER BY id DESC LIMIT ?"
        );
        $st->bindValue(1, $max, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function countPublished(): int
    {
        return (int) db()->query("SELECT COUNT(*) c FROM posts WHERE status = 'published'")->fetch()['c'];
    }

    /**
     * Posts picking up steam: 24h comment/view bursts weighted by recency (younger threads favoured).
     */
    public static function listRising(int $limit = 15): array
    {
        $lim = max(1, min(80, $limit));
        $sql = "
          SELECT * FROM (
            SELECT p.*, c.slug AS category_slug, c.name AS category_name,
              (SELECT COUNT(*) FROM comments co WHERE co.post_id = p.id AND co.status = 'visible'
                AND co.created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)) AS rise_c24,
              (SELECT COUNT(*) FROM post_views pv WHERE pv.post_id = p.id
                AND pv.viewed_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)) AS rise_v24
            FROM posts p
            JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published'
              AND p.created_at >= DATE_SUB(NOW(), INTERVAL 120 HOUR)
          ) x
          WHERE x.rise_c24 + x.rise_v24 > 0
          ORDER BY (
            x.rise_c24 * 18 + x.rise_v24 * 0.2 + x.comment_count * 0.35 + x.like_count * 0.12
          ) / POW(GREATEST(TIMESTAMPDIFF(HOUR, x.created_at, NOW()), 1), 0.62) DESC
          LIMIT {$lim}
        ";
        $rows = db()->query($sql)->fetchAll();
        if ($rows) {
            return $rows;
        }
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
               AND p.created_at >= DATE_SUB(NOW(), INTERVAL 72 HOUR)
             ORDER BY p.last_activity_at DESC, p.comment_count DESC
             LIMIT ?"
        );
        $st->bindValue(1, $lim, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * High reply volume + polar voting → “everyone’s fighting” threads.
     */
    public static function listHotDebates(int $limit = 12): array
    {
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
               AND p.comment_count >= 3
             ORDER BY
               p.comment_count DESC,
               (p.like_count + p.dislike_count * 1.15) DESC,
               p.last_activity_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, max(1, min(80, $limit)), PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * Humor / memes board only — still ranked by hot score for consistency with global algorithm.
     */
    public static function listHumorHot(int $limit = 12): array
    {
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             JOIN categories c ON c.id = p.category_id AND c.slug = 'humor-memes'
             WHERE p.status = 'published'
             ORDER BY p.hot_score DESC, p.last_activity_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, max(1, min(80, $limit)), PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * HOT posts limited to one or more board slugs (chaos rails / automotive verticals).
     *
     * @param list<string> $categorySlugs
     * @return list<array<string,mixed>>
     */
    public static function listHotInCategorySlugs(array $categorySlugs, int $limit = 20): array
    {
        $slugs = [];
        foreach ($categorySlugs as $s) {
            $s = trim((string) $s);
            if ($s !== '' && !in_array($s, $slugs, true)) {
                $slugs[] = $s;
            }
        }
        if ($slugs === []) {
            return [];
        }
        $lim = max(1, min(100, $limit));
        $placeholders = implode(',', array_fill(0, count($slugs), '?'));
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             INNER JOIN categories c ON c.id = p.category_id AND c.slug IN ({$placeholders})
             WHERE p.status = 'published'
             ORDER BY p.hot_score DESC, p.comment_count DESC, p.last_activity_at DESC
             LIMIT {$lim}"
        );
        $st->execute($slugs);
        return $st->fetchAll();
    }

    /**
     * Short-window velocity (6h comments + 6h views) for a “fast lane” homepage rail.
     *
     * @return list<array<string,mixed>>
     */
    public static function listFastMoving(int $limit = 22): array
    {
        $lim = max(1, min(80, $limit));
        $sql = "
          SELECT * FROM (
            SELECT p.*, c.slug AS category_slug, c.name AS category_name,
              (SELECT COUNT(*) FROM comments co WHERE co.post_id = p.id AND co.status = 'visible'
                AND co.created_at >= DATE_SUB(NOW(), INTERVAL 6 HOUR)) AS fm_c6,
              (SELECT COUNT(*) FROM post_views pv WHERE pv.post_id = p.id
                AND pv.viewed_at >= DATE_SUB(NOW(), INTERVAL 6 HOUR)) AS fm_v6
            FROM posts p
            JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published'
          ) x
          ORDER BY (x.fm_c6 * 16 + x.fm_v6 * 0.2 + x.comment_count * 0.22 + x.like_count * 0.08) DESC,
                   x.hot_score DESC
          LIMIT {$lim}
        ";
        $rows = db()->query($sql)->fetchAll();
        if ($rows) {
            return $rows;
        }
        return self::listTrending($lim);
    }

    /**
     * Published posts that already have a cover image (remote demo URL or uploads path).
     *
     * @return list<array<string,mixed>>
     */
    public static function listPublishedWithImages(int $limit = 24): array
    {
        $lim = max(1, min(80, $limit));
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published'
               AND p.image_path IS NOT NULL AND TRIM(p.image_path) <> ''
             ORDER BY p.hot_score DESC, p.comment_count DESC, p.last_activity_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, $lim, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * Mega-hero strip: prefer image-backed HOT threads, pad with global HOT.
     *
     * @return list<array<string,mixed>>
     */
    public static function listHotMediaFirst(int $limit = 6): array
    {
        $lim = max(1, min(12, $limit));
        $with = self::listPublishedWithImages($lim);
        $have = [];
        $out = [];
        foreach ($with as $row) {
            $id = (int) ($row['id'] ?? 0);
            if ($id < 1 || isset($have[$id])) {
                continue;
            }
            $have[$id] = true;
            $out[] = $row;
        }
        if (count($out) >= $lim) {
            return array_slice($out, 0, $lim);
        }
        foreach (self::listTrending($lim + 28) as $row) {
            $id = (int) ($row['id'] ?? 0);
            if ($id < 1 || isset($have[$id])) {
                continue;
            }
            $have[$id] = true;
            $out[] = $row;
            if (count($out) >= $lim) {
                break;
            }
        }
        return $out;
    }

    /**
     * SEO brand hub: match vehicle_brand aliases OR bounded title token OR-group.
     *
     * @param array<string, mixed> $hubCfg one entry from config/media_hubs.php brands
     * @return list<array<string, mixed>>
     */
    public static function listForBrandHub(array $hubCfg, int $page, int $perPage = 28): array
    {
        $perPage = max(1, min(60, $perPage));
        $page = max(1, $page);
        $off = ($page - 1) * $perPage;

        $aliases = $hubCfg['vehicle_aliases'] ?? [];
        $tokens = array_slice($hubCfg['title_tokens'] ?? [], 0, 14);
        $parts = [];
        $params = [];

        if ($aliases !== []) {
            $ph = implode(',', array_fill(0, count($aliases), '?'));
            $parts[] = 'LOWER(TRIM(COALESCE(p.vehicle_brand, \'\'))) IN (' . $ph . ')';
            foreach ($aliases as $a) {
                $params[] = strtolower(trim((string) $a));
            }
        }
        foreach ($tokens as $t) {
            $t = trim((string) $t);
            if ($t === '') {
                continue;
            }
            $parts[] = 'LOWER(p.title) LIKE ?';
            $params[] = '%' . strtolower($t) . '%';
        }
        if ($parts === []) {
            return [];
        }

        $where = '(' . implode(' OR ', $parts) . ')';
        $sql = "SELECT p.*, c.slug AS category_slug, c.name AS category_name
                FROM posts p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.status = 'published' AND {$where}
                ORDER BY p.hot_score DESC, p.last_activity_at DESC, p.comment_count DESC
                LIMIT ? OFFSET ?";
        $params[] = $perPage;
        $params[] = $off;
        $st = db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /**
     * SEO topic silo: union of one or more board slugs.
     *
     * @param list<string> $categorySlugs
     * @return list<array<string, mixed>>
     */
    public static function listForTopicHub(array $categorySlugs, int $page, int $perPage = 28): array
    {
        $perPage = max(1, min(60, $perPage));
        $page = max(1, $page);
        $off = ($page - 1) * $perPage;

        $ids = [];
        foreach ($categorySlugs as $slug) {
            $c = Category::findBySlug((string) $slug);
            if ($c) {
                $ids[] = (int) $c['id'];
            }
        }
        $ids = array_values(array_unique($ids));
        if ($ids === []) {
            return [];
        }

        $ph = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT p.*, c.slug AS category_slug, c.name AS category_name
                FROM posts p
                INNER JOIN categories c ON c.id = p.category_id
                WHERE p.status = 'published' AND p.category_id IN ({$ph})
                ORDER BY p.hot_score DESC, p.last_activity_at DESC, p.comment_count DESC
                LIMIT ? OFFSET ?";
        $params = array_map(static fn (int $id): int => $id, $ids);
        $params[] = $perPage;
        $params[] = $off;
        $st = db()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /**
     * Same-board HOT first, then same normalized brand if needed (internal linking / SEO).
     *
     * @return list<array<string, mixed>>
     */
    public static function listRelatedForPost(int $postId, int $categoryId, ?string $vehicleBrand, int $limit = 10): array
    {
        $lim = max(1, min(20, $limit));
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND p.category_id = ? AND p.id <> ?
             ORDER BY p.hot_score DESC, p.comment_count DESC, p.last_activity_at DESC
             LIMIT ?"
        );
        $st->execute([$categoryId, $postId, $lim]);
        $rows = $st->fetchAll();
        if (count($rows) >= min(6, $lim) || $vehicleBrand === null || trim($vehicleBrand) === '') {
            return $rows;
        }

        $brand = strtolower(trim($vehicleBrand));
        $st2 = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND p.id <> ?
               AND LOWER(TRIM(COALESCE(p.vehicle_brand, ''))) = ?
             ORDER BY p.hot_score DESC, p.comment_count DESC
             LIMIT ?"
        );
        $st2->execute([$postId, $brand, $lim]);
        $extra = $st2->fetchAll();
        $seen = [];
        $out = [];
        foreach ($rows as $r) {
            $id = (int) $r['id'];
            $seen[$id] = true;
            $out[] = $r;
        }
        foreach ($extra as $r) {
            if (count($out) >= $lim) {
                break;
            }
            $id = (int) $r['id'];
            if (!isset($seen[$id])) {
                $seen[$id] = true;
                $out[] = $r;
            }
        }
        return $out;
    }

    /**
     * Lightweight row for thread “live” polling (comment_count / activity).
     *
     * @return array{id:int,comment_count:int,last_activity_at:string}|null
     */
    public static function liveSnapshot(int $id): ?array
    {
        if ($id < 1) {
            return null;
        }
        $st = db()->prepare(
            'SELECT id, comment_count, last_activity_at FROM posts WHERE id = ? AND status = \'published\' LIMIT 1'
        );
        $st->execute([$id]);
        $r = $st->fetch();
        if (!$r) {
            return null;
        }

        return [
            'id' => (int) $r['id'],
            'comment_count' => (int) $r['comment_count'],
            'last_activity_at' => (string) $r['last_activity_at'],
        ];
    }

    /**
     * Image-heavy neighbours: same board → same brand → global HOT with images.
     *
     * @return list<array<string, mixed>>
     */
    public static function listGalleryForPostContext(int $postId, int $categoryId, ?string $vehicleBrand, int $limit = 28): array
    {
        $lim = max(10, min(44, $limit));
        $seen = [$postId => true];
        $out = [];

        $push = static function (array $rows) use (&$out, &$seen, $lim): void {
            foreach ($rows as $r) {
                if (count($out) >= $lim) {
                    break;
                }
                $id = (int) ($r['id'] ?? 0);
                if ($id < 1 || isset($seen[$id])) {
                    continue;
                }
                $seen[$id] = true;
                $out[] = $r;
            }
        };

        $st1 = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND p.id <> ? AND p.category_id = ?
               AND p.image_path IS NOT NULL AND TRIM(p.image_path) <> ''
             ORDER BY p.hot_score DESC, p.comment_count DESC, p.last_activity_at DESC
             LIMIT ?"
        );
        $st1->execute([$postId, $categoryId, $lim]);
        $push($st1->fetchAll());

        $brand = $vehicleBrand !== null ? strtolower(trim($vehicleBrand)) : '';
        if ($brand !== '' && count($out) < $lim) {
            $st2 = db()->prepare(
                "SELECT p.*, c.slug AS category_slug, c.name AS category_name
                 FROM posts p
                 INNER JOIN categories c ON c.id = p.category_id
                 WHERE p.status = 'published' AND p.id <> ?
                   AND LOWER(TRIM(COALESCE(p.vehicle_brand, ''))) = ?
                   AND p.image_path IS NOT NULL AND TRIM(p.image_path) <> ''
                 ORDER BY p.hot_score DESC, p.last_activity_at DESC
                 LIMIT ?"
            );
            $st2->execute([$postId, $brand, $lim]);
            $push($st2->fetchAll());
        }

        if (count($out) < $lim) {
            $push(self::listPublishedWithImages($lim + 12));
        }

        return array_slice($out, 0, $lim);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function listByAuthorExcluding(int $userId, int $excludePostId, int $limit = 6): array
    {
        if ($userId < 1) {
            return [];
        }
        $lim = max(1, min(12, $limit));
        $st = db()->prepare(
            "SELECT p.*, c.slug AS category_slug, c.name AS category_name
             FROM posts p
             INNER JOIN categories c ON c.id = p.category_id
             WHERE p.status = 'published' AND p.user_id = ? AND p.id <> ?
             ORDER BY p.last_activity_at DESC
             LIMIT ?"
        );
        $st->execute([$userId, $excludePostId, $lim]);

        return $st->fetchAll();
    }
}
