<?php

declare(strict_types=1);

final class SiteSetting
{
    public static function get(string $key, ?string $default = null): ?string
    {
        $st = db()->prepare('SELECT setting_value FROM site_settings WHERE setting_key = ?');
        $st->execute([$key]);
        $row = $st->fetch();
        if (!$row) {
            return $default;
        }
        return $row['setting_value'];
    }

    public static function set(string $key, ?string $value): void
    {
        $st = db()->prepare(
            'INSERT INTO site_settings (setting_key, setting_value) VALUES (?,?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        $st->execute([$key, $value]);
    }
}
