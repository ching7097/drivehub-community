<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require dirname(__DIR__) . '/config/app.php';
require dirname(__DIR__) . '/config/database.php';

spl_autoload_register(static function (string $class): void {
    $base = dirname(__DIR__) . '/app/';
    foreach (['Models/', 'Controllers/', 'Services/'] as $sub) {
        $file = $base . $sub . $class . '.php';
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require __DIR__ . '/helpers.php';
