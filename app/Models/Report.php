<?php

declare(strict_types=1);

final class Report
{
    public static function create(
        int $userId,
        string $targetType,
        int $targetId,
        string $reason,
        ?string $detail
    ): void {
        $st = db()->prepare(
            'INSERT INTO reports (user_id, target_type, target_id, reason, detail) VALUES (?,?,?,?,?)'
        );
        $st->execute([$userId, $targetType, $targetId, $reason, $detail]);
    }

    public static function listOpen(int $limit = 100): array
    {
        $st = db()->prepare(
            "SELECT r.*, u.nickname AS reporter_nick
             FROM reports r
             JOIN users u ON u.id = r.user_id
             WHERE r.status = 'open'
             ORDER BY r.created_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, $limit, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function setStatus(int $id, string $status): void
    {
        $st = db()->prepare('UPDATE reports SET status = ? WHERE id = ?');
        $st->execute([$status, $id]);
    }

    /**
     * @return array{open:int, reviewed:int, dismissed:int}
     */
    public static function countsByStatus(): array
    {
        $stmt = db()->query("SELECT status, COUNT(*) AS n FROM reports GROUP BY status");
        $raw = $stmt ? $stmt->fetchAll(PDO::FETCH_KEY_PAIR) : [];
        if (!is_array($raw)) {
            $raw = [];
        }

        return [
            'open' => (int) ($raw['open'] ?? 0),
            'reviewed' => (int) ($raw['reviewed'] ?? 0),
            'dismissed' => (int) ($raw['dismissed'] ?? 0),
        ];
    }
}
