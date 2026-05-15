<?php

declare(strict_types=1);

final class User
{
    public static function find(int $id): ?array
    {
        $st = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $st->execute([$id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $st = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $st->execute([mb_strtolower(trim($email))]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function findByNickname(string $nick): ?array
    {
        $st = db()->prepare('SELECT * FROM users WHERE nickname = ? LIMIT 1');
        $st->execute([trim($nick)]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public static function create(string $email, string $password, string $nickname): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = db()->prepare(
            'INSERT INTO users (email, password_hash, nickname) VALUES (?,?,?)'
        );
        $st->execute([mb_strtolower(trim($email)), $hash, trim($nickname)]);
        return (int) db()->lastInsertId();
    }

    public static function verifyPassword(array $user, string $password): bool
    {
        return password_verify($password, $user['password_hash']);
    }

    public static function adjustReputation(int $userId, int $delta): void
    {
        $st = db()->prepare('UPDATE users SET reputation = reputation + ? WHERE id = ?');
        $st->execute([$delta, $userId]);
    }

    public static function listPaged(int $page, int $perPage = 30): array
    {
        $off = max(0, ($page - 1) * $perPage);
        $st = db()->prepare(
            'SELECT id, email, nickname, reputation, is_admin, banned_until, created_at FROM users ORDER BY id DESC LIMIT ? OFFSET ?'
        );
        $st->bindValue(1, $perPage, PDO::PARAM_INT);
        $st->bindValue(2, $off, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function setBanned(int $userId, ?string $untilDatetime): void
    {
        $st = db()->prepare('UPDATE users SET banned_until = ? WHERE id = ?');
        $st->execute([$untilDatetime, $userId]);
    }

    public static function setAdmin(int $userId, bool $isAdmin): void
    {
        $st = db()->prepare('UPDATE users SET is_admin = ? WHERE id = ?');
        $st->execute([$isAdmin ? 1 : 0, $userId]);
    }

    public static function isBanned(?array $user): bool
    {
        if (!$user || empty($user['banned_until'])) {
            return false;
        }
        return strtotime($user['banned_until']) > time();
    }

    public static function countAll(): int
    {
        return (int) db()->query('SELECT COUNT(*) c FROM users')->fetch()['c'];
    }

    public static function updateNickname(int $userId, string $nick): bool
    {
        $nick = trim($nick);
        if (strlen($nick) < 2 || strlen($nick) > 64) {
            return false;
        }
        $o = self::findByNickname($nick);
        if ($o && (int) $o['id'] !== $userId) {
            return false;
        }
        $st = db()->prepare('UPDATE users SET nickname = ? WHERE id = ?');
        $st->execute([$nick, $userId]);
        return true;
    }
}
