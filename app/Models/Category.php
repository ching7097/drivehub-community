<?php

declare(strict_types=1);

final class Category
{
    public static function all(): array
    {
        $st = db()->query('SELECT * FROM categories ORDER BY sort_order ASC, id ASC');
        return $st->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $st = db()->prepare('SELECT * FROM categories WHERE slug = ? LIMIT 1');
        $st->execute([$slug]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function find(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function bumpPostCount(int $categoryId, int $delta = 1): void
    {
        $st = db()->prepare('UPDATE categories SET post_count = post_count + ? WHERE id = ?');
        $st->execute([$delta, $categoryId]);
    }
}
