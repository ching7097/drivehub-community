<?php

declare(strict_types=1);

final class NotificationService
{
    public static function notify(int $userId, string $body, ?string $url = null): void
    {
        $st = db()->prepare('INSERT INTO notifications (user_id, body, url) VALUES (?,?,?)');
        $st->execute([$userId, $body, $url]);
    }

    public static function unreadFor(int $userId): array
    {
        $st = db()->prepare(
            'SELECT * FROM notifications WHERE user_id = ? AND read_at IS NULL ORDER BY id DESC LIMIT 20'
        );
        $st->execute([$userId]);
        return $st->fetchAll();
    }
}
