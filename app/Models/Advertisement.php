<?php

declare(strict_types=1);

final class Advertisement
{
    public static function forSlot(string $slot): array
    {
        $st = db()->prepare(
            'SELECT * FROM advertisements WHERE slot = ? AND active = 1 ORDER BY sort_order ASC, id ASC'
        );
        $st->execute([$slot]);
        return $st->fetchAll();
    }

    public static function all(): array
    {
        return db()->query('SELECT * FROM advertisements ORDER BY slot, sort_order, id')->fetchAll();
    }

    public static function create(array $data): int
    {
        $st = db()->prepare(
            'INSERT INTO advertisements (slot, title, html, image_path, link_url, active, sort_order)
             VALUES (?,?,?,?,?,?,?)'
        );
        $st->execute([
            $data['slot'],
            $data['title'] ?? null,
            $data['html'] ?? null,
            $data['image_path'] ?? null,
            $data['link_url'] ?? null,
            $data['active'] ?? 1,
            $data['sort_order'] ?? 0,
        ]);
        return (int) db()->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $st = db()->prepare('DELETE FROM advertisements WHERE id = ?');
        $st->execute([$id]);
    }
}
