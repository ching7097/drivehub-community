<?php

declare(strict_types=1);

final class Comment
{
    public static function forPost(int $postId, string $sort = 'popular'): array
    {
        $order = match ($sort) {
            'newest' => 'c.created_at DESC',
            'oldest' => 'c.created_at ASC',
            default => 'c.like_count DESC, c.created_at ASC',
        };
        $sql = "SELECT c.*, u.nickname
                FROM comments c
                JOIN users u ON u.id = c.user_id
                WHERE c.post_id = ? AND c.status IN ('visible','deleted')
                ORDER BY {$order}";
        $st = db()->prepare($sql);
        $st->execute([$postId]);
        $flat = $st->fetchAll();
        return self::nest($flat);
    }

    private static function nest(array $flat): array
    {
        /** @var array<int, list<array>> $byParent */
        $byParent = [];
        foreach ($flat as $row) {
            $pid = $row['parent_id'] === null || $row['parent_id'] === '' ? 0 : (int) $row['parent_id'];
            $byParent[$pid][] = $row;
        }
        $build = function (int $parentId) use (&$build, $byParent): array {
            $out = [];
            foreach ($byParent[$parentId] ?? [] as $row) {
                $row['children'] = $build((int) $row['id']);
                $out[] = $row;
            }
            return $out;
        };
        return $build(0);
    }

    /**
     * Visible comments in the last N hours on a post (for “alive” UI).
     */
    public static function countRecentOnPost(int $postId, int $hours = 1): int
    {
        if ($postId < 1) {
            return 0;
        }
        $h = max(1, min(168, $hours));
        $st = db()->prepare(
            "SELECT COUNT(*) c FROM comments
             WHERE post_id = ? AND status = 'visible'
               AND created_at >= (NOW() - INTERVAL {$h} HOUR)"
        );
        $st->execute([$postId]);
        $row = $st->fetch();

        return (int) ($row['c'] ?? 0);
    }

    public static function create(
        int $postId,
        int $userId,
        ?int $parentId,
        string $content,
        bool $anonymous
    ): int {
        $depth = 0;
        if ($parentId) {
            $st = db()->prepare('SELECT depth FROM comments WHERE id = ? AND post_id = ?');
            $st->execute([$parentId, $postId]);
            $p = $st->fetch();
            if (!$p) {
                throw new InvalidArgumentException('Invalid parent comment.');
            }
            $depth = min(6, (int) $p['depth'] + 1);
        }
        $st = db()->prepare(
            'INSERT INTO comments (post_id, user_id, parent_id, content, is_anonymous, depth)
             VALUES (?,?,?,?,?,?)'
        );
        $st->execute([
            $postId,
            $userId,
            $parentId,
            trim($content),
            $anonymous ? 1 : 0,
            $depth,
        ]);
        $id = (int) db()->lastInsertId();
        Post::recountComments($postId);
        Post::touchActivity($postId);
        TrendingService::recomputeHotScoreForPost($postId);
        return $id;
    }

    public static function vote(int $userId, int $commentId, int $value): void
    {
        if ($value !== 1 && $value !== -1 && $value !== 0) {
            return;
        }
        $pdo = db();
        $trendPostId = null;
        $pdo->beginTransaction();
        try {
            $meta = $pdo->prepare(
                'SELECT c.user_id, c.post_id FROM comments c WHERE c.id = ? FOR UPDATE'
            );
            $meta->execute([$commentId]);
            $crow = $meta->fetch();
            if (!$crow) {
                $pdo->rollBack();
                return;
            }
            $authorId = (int) $crow['user_id'];
            $trendPostId = (int) $crow['post_id'];

            $cur = $pdo->prepare('SELECT vote FROM comment_votes WHERE user_id = ? AND comment_id = ? FOR UPDATE');
            $cur->execute([$userId, $commentId]);
            $row = $cur->fetch();
            $prev = $row ? (int) $row['vote'] : 0;

            if ($value === 0) {
                if ($prev !== 0) {
                    $del = $pdo->prepare('DELETE FROM comment_votes WHERE user_id = ? AND comment_id = ?');
                    $del->execute([$userId, $commentId]);
                    self::recountCommentVotes($commentId);
                    if ($authorId !== $userId) {
                        User::adjustReputation($authorId, -self::commentVoteReputationImpact($prev));
                    }
                }
                $pdo->commit();
                TrendingService::recomputeHotScoreForPost($trendPostId);
                return;
            }

            if ($prev === $value) {
                $pdo->commit();
                return;
            }

            $ins = $pdo->prepare(
                'INSERT INTO comment_votes (user_id, comment_id, vote) VALUES (?,?,?)
                 ON DUPLICATE KEY UPDATE vote = VALUES(vote), created_at = CURRENT_TIMESTAMP'
            );
            $ins->execute([$userId, $commentId, $value]);
            self::recountCommentVotes($commentId);

            if ($authorId !== $userId) {
                $dRep = self::commentVoteReputationImpact($value) - self::commentVoteReputationImpact($prev);
                if ($dRep !== 0) {
                    User::adjustReputation($authorId, $dRep);
                }
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        if ($trendPostId) {
            TrendingService::recomputeHotScoreForPost($trendPostId);
        }
    }

    private static function commentVoteReputationImpact(int $vote): int
    {
        return match ($vote) {
            1 => 1,
            -1 => -1,
            default => 0,
        };
    }

    private static function recountCommentVotes(int $commentId): void
    {
        $st = db()->prepare(
            "UPDATE comments SET
                like_count = (SELECT COUNT(*) FROM comment_votes WHERE comment_id = ? AND vote = 1),
                dislike_count = (SELECT COUNT(*) FROM comment_votes WHERE comment_id = ? AND vote = -1)
             WHERE id = ?"
        );
        $st->execute([$commentId, $commentId, $commentId]);
    }

    public static function setStatus(int $commentId, string $status): void
    {
        $st = db()->prepare('SELECT post_id FROM comments WHERE id = ?');
        $st->execute([$commentId]);
        $r = $st->fetch();
        if (!$r) {
            return;
        }
        $pid = (int) $r['post_id'];
        $up = db()->prepare('UPDATE comments SET status = ? WHERE id = ?');
        $up->execute([$status, $commentId]);
        Post::recountComments($pid);
    }

    /**
     * Recent visible comments across the site — sidebar “live” pulse.
     *
     * @return list<array<string,mixed>>
     */
    public static function recentSiteWide(int $limit = 14): array
    {
        $lim = max(1, min(50, $limit));
        $st = db()->prepare(
            "SELECT c.id, c.content, c.created_at, c.is_anonymous, c.like_count, c.dislike_count,
                    u.nickname AS author_nickname,
                    p.id AS post_id, p.slug AS post_slug, p.title AS post_title,
                    cat.slug AS category_slug
             FROM comments c
             INNER JOIN users u ON u.id = c.user_id
             INNER JOIN posts p ON p.id = c.post_id AND p.status = 'published'
             INNER JOIN categories cat ON cat.id = p.category_id
             WHERE c.status = 'visible'
             ORDER BY c.id DESC
             LIMIT ?"
        );
        $st->bindValue(1, $lim, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * Recent comments with SQL OFFSET — home “live war” polling windows.
     *
     * @return list<array<string,mixed>>
     */
    public static function recentSiteWidePaged(int $offset, int $limit = 24): array
    {
        $off = max(0, min(2000, $offset));
        $lim = max(1, min(40, $limit));
        $st = db()->prepare(
            "SELECT c.id, c.content, c.created_at, c.is_anonymous, c.like_count, c.dislike_count,
                    u.nickname AS author_nickname,
                    p.id AS post_id, p.slug AS post_slug, p.title AS post_title,
                    cat.slug AS category_slug
             FROM comments c
             INNER JOIN users u ON u.id = c.user_id
             INNER JOIN posts p ON p.id = c.post_id AND p.status = 'published'
             INNER JOIN categories cat ON cat.id = p.category_id
             WHERE c.status = 'visible'
             ORDER BY c.id DESC
             LIMIT ? OFFSET ?"
        );
        $st->bindValue(1, $lim, PDO::PARAM_INT);
        $st->bindValue(2, $off, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * Popular comments site-wide (engagement-weighted) for homepage density.
     *
     * @return list<array<string,mixed>>
     */
    public static function popularSiteWide(int $limit = 18): array
    {
        $lim = max(1, min(60, $limit));
        $st = db()->prepare(
            "SELECT c.id, c.content, c.created_at, c.is_anonymous, c.like_count, c.dislike_count,
                    u.nickname AS author_nickname,
                    p.id AS post_id, p.slug AS post_slug, p.title AS post_title,
                    cat.name AS category_name, cat.slug AS category_slug
             FROM comments c
             INNER JOIN users u ON u.id = c.user_id
             INNER JOIN posts p ON p.id = c.post_id AND p.status = 'published'
             INNER JOIN categories cat ON cat.id = p.category_id
             WHERE c.status = 'visible'
             ORDER BY (c.like_count * 2.2 + c.dislike_count * 0.75 + LOG(1 + CHAR_LENGTH(c.content))) DESC,
                      c.created_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, $lim, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    /**
     * Top visible comments on one post (for “베스트 댓글” rail).
     *
     * @return list<array<string, mixed>>
     */
    public static function bestForPost(int $postId, int $limit = 6): array
    {
        if ($postId < 1) {
            return [];
        }
        $lim = max(1, min(12, $limit));
        $st = db()->prepare(
            "SELECT c.*, u.nickname
             FROM comments c
             INNER JOIN users u ON u.id = c.user_id
             WHERE c.post_id = ? AND c.status = 'visible'
             ORDER BY (c.like_count * 2 - c.dislike_count) DESC, c.like_count DESC, c.id DESC
             LIMIT ?"
        );
        $st->execute([$postId, $lim]);

        return $st->fetchAll();
    }

    /**
     * Same user’s recent comments on other threads (author activity trail).
     *
     * @return list<array<string, mixed>>
     */
    public static function recentByUserElsewhere(int $userId, int $excludePostId, int $limit = 8): array
    {
        if ($userId < 1) {
            return [];
        }
        $lim = max(1, min(16, $limit));
        $st = db()->prepare(
            "SELECT c.id, c.content, c.created_at, c.like_count, c.dislike_count, c.is_anonymous,
                    p.id AS post_id, p.slug AS post_slug, p.title AS post_title
             FROM comments c
             INNER JOIN posts p ON p.id = c.post_id AND p.status = 'published'
             WHERE c.user_id = ? AND c.post_id <> ? AND c.status = 'visible'
             ORDER BY c.id DESC
             LIMIT ?"
        );
        $st->execute([$userId, $excludePostId, $lim]);

        return $st->fetchAll();
    }

    /**
     * Sidebar “live” lines: recent comments, or momentum lines derived from HOT posts when quiet.
     *
     * @param list<array<string,mixed>> $hotFallback
     * @return list<array<string,mixed>>
     */
    public static function livePulse(int $limit, array $hotFallback): array
    {
        $lim = max(1, min(50, $limit));
        $live = self::recentSiteWide($lim);
        if ($live !== []) {
            return $live;
        }

        $pool = $hotFallback;
        if ($pool === []) {
            $pool = Post::listLatest(max($lim, 12));
        }

        $out = self::syntheticMomentumFromPosts($pool, $lim);
        if ($out !== []) {
            return $out;
        }

        return self::livePulseSiteBootstrap($lim);
    }

    /**
     * @param list<array<string,mixed>> $posts
     * @return list<array<string,mixed>>
     */
    private static function syntheticMomentumFromPosts(array $posts, int $limit): array
    {
        $out = [];
        foreach ($posts as $hp) {
            if (count($out) >= $limit) {
                break;
            }
            $out[] = [
                'id' => 0,
                'synthetic' => 1,
                'content' => '지금 이 스레드에 조회·추천이 몰림 — 댓글 달면 상단에 박힘.',
                'created_at' => (string) ($hp['last_activity_at'] ?? $hp['created_at'] ?? date('Y-m-d H:i:s')),
                'is_anonymous' => 0,
                'author_nickname' => '모멘텀',
                'post_id' => (int) $hp['id'],
                'post_slug' => (string) $hp['slug'],
                'post_title' => (string) $hp['title'],
                'category_slug' => (string) ($hp['category_slug'] ?? ''),
            ];
        }
        return $out;
    }

    /**
     * When the database has no posts yet: CTA lines for sidebar (href_override).
     *
     * @return list<array<string,mixed>>
     */
    private static function livePulseSiteBootstrap(int $limit): array
    {
        $base = defined('BASE_URL') ? (string) BASE_URL : '';
        $now = date('Y-m-d H:i:s');
        $rows = [
            [
                'id' => 0,
                'synthetic' => 1,
                'href_override' => $base . '/write.php',
                'content' => '첫 댓글 올리면 바로 여기 뜸 — 숫자부터 싸우는 중.',
                'created_at' => $now,
                'is_anonymous' => 0,
                'author_nickname' => '모더레이터',
                'post_id' => 0,
                'post_slug' => '',
                'post_title' => '새 스레드 열기',
            ],
            [
                'id' => 0,
                'synthetic' => 1,
                'href_override' => $base . '/forum.php',
                'content' => '판 넘나들며 싸우는 중 — 블박·중고·브랜드전 다 붙어있음.',
                'created_at' => $now,
                'is_anonymous' => 0,
                'author_nickname' => '트래픽봇',
                'post_id' => 0,
                'post_slug' => '',
                'post_title' => '게시판 허브',
            ],
            [
                'id' => 0,
                'synthetic' => 1,
                'href_override' => $base . '/hot.php',
                'content' => 'HOT 지금 갱신됨 — 안 보면 손해 각.',
                'created_at' => $now,
                'is_anonymous' => 0,
                'author_nickname' => 'HOT알림',
                'post_id' => 0,
                'post_slug' => '',
                'post_title' => 'HOT 보기',
            ],
        ];
        if ($limit < 1) {
            return [];
        }
        $out = [];
        for ($i = 0; $i < $limit; $i++) {
            $out[] = $rows[$i % count($rows)];
        }
        return $out;
    }
}
