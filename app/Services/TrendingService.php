<?php

declare(strict_types=1);

/**
 * Hot score: combines totals + 24h velocity (views / comments / likes) with time decay.
 */
final class TrendingService
{
    public static function recomputeHotScoreForPost(int $postId): void
    {
        $st = db()->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
        $st->execute([$postId]);
        $post = $st->fetch();
        if (!$post || $post['status'] !== 'published') {
            return;
        }
        $score = self::computeScore($post);
        $up = db()->prepare('UPDATE posts SET hot_score = ? WHERE id = ?');
        $up->execute([$score, $postId]);
    }

    public static function recomputeAllPublished(): int
    {
        $rows = db()->query("SELECT * FROM posts WHERE status = 'published'")->fetchAll();
        $n = 0;
        foreach ($rows as $post) {
            $score = self::computeScore($post);
            $up = db()->prepare('UPDATE posts SET hot_score = ? WHERE id = ?');
            $up->execute([$score, (int) $post['id']]);
            $n++;
        }
        return $n;
    }

    /**
     * @param array<string,mixed> $post
     */
    public static function computeScore(array $post): float
    {
        $id = (int) $post['id'];
        $views24 = self::countSince('post_views', 'post_id', $id, 24);
        $comments24 = self::countSince('comments', 'post_id', $id, 24, "AND status = 'visible'");
        $likes24 = self::countPostVotesSince($id, 24);

        $views6 = self::countSince('post_views', 'post_id', $id, 6);
        $comments6 = self::countSince('comments', 'post_id', $id, 6, "AND status = 'visible'");
        $likes6 = self::countPostVotesSince($id, 6);

        $views = max(1, (int) $post['view_count']);
        $comments = (int) $post['comment_count'];
        $likes = (int) $post['like_count'];
        $dislikes = (int) $post['dislike_count'];

        $gravity = log(1 + $views) * 0.95
            + log(1 + $comments) * 2.8
            + log(1 + max(0, $likes - (int) ($dislikes * 0.45))) * 1.6;

        // Recent engagement weighted heavily — short-window pulse drives “alive” homepage feel.
        $velocity = $views24 * 0.14 + $comments24 * 9.5 + $likes24 * 5.5
            + $views6 * 0.22 + $comments6 * 16.0 + $likes6 * 9.0;

        $created = strtotime($post['created_at'] ?: 'now');
        $ageH = max(0.25, (time() - $created) / 3600);
        $boostRecent = 1.0;
        if (!empty($post['last_activity_at'])) {
            $lag = (time() - strtotime($post['last_activity_at'])) / 3600;
            if ($lag < 1) {
                $boostRecent += 0.65;
            } elseif ($lag < 3) {
                $boostRecent += 0.4;
            } elseif ($lag < 8) {
                $boostRecent += 0.22;
            } elseif ($lag < 24) {
                $boostRecent += 0.1;
            }
        }

        $raw = ($gravity * 0.55 + $velocity * 1.35) * $boostRecent;
        $score = $raw / pow($ageH + 2.0, 1.22);

        return round(max(0, $score), 6);
    }

    private static function countSince(
        string $table,
        string $fkCol,
        int $fk,
        int $hours,
        string $extraWhere = ''
    ): int {
        $sql = "SELECT COUNT(*) c FROM {$table}
                WHERE {$fkCol} = ?
                  AND created_at >= DATE_SUB(NOW(), INTERVAL {$hours} HOUR) {$extraWhere}";
        if ($table === 'post_views') {
            $sql = "SELECT COUNT(*) c FROM post_views
                    WHERE post_id = ?
                      AND viewed_at >= DATE_SUB(NOW(), INTERVAL {$hours} HOUR)";
        }
        $st = db()->prepare($sql);
        $st->execute([$fk]);
        return (int) $st->fetch()['c'];
    }

    private static function countPostVotesSince(int $postId, int $hours): int
    {
        $hours = max(1, min(168, $hours));
        $st = db()->prepare(
            "SELECT COUNT(*) c FROM post_votes
             WHERE post_id = ? AND vote = 1
               AND created_at >= DATE_SUB(NOW(), INTERVAL {$hours} HOUR)"
        );
        $st->execute([$postId]);
        return (int) $st->fetch()['c'];
    }
}
