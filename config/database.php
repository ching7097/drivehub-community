<?php

declare(strict_types=1);

/**
 * PDO singleton. See config/database.local.php
 * Default port order: 3307 then 3306 — XAMPP often uses 3307; another MySQL on 3306 may
 * connect first and throw “Unknown database” if drivehub only exists on XAMPP.
 * With multiple ports, 1049 (unknown database) also tries the next port.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $local = [];
    if (is_file(__DIR__ . '/database.local.php')) {
        $loaded = require __DIR__ . '/database.local.php';
        if (is_array($loaded)) {
            $local = $loaded;
        }
    }

    $host = getenv('DB_HOST') ?: ($local['host'] ?? '127.0.0.1');
    $name = getenv('DB_DATABASE') ?: ($local['database'] ?? 'drivehub');
    $user = getenv('DB_USERNAME') ?: ($local['username'] ?? 'root');
    $envPass = getenv('DB_PASSWORD');
    if ($envPass !== false) {
        $pass = (string) $envPass;
    } else {
        $pass = (string) ($local['password'] ?? '');
    }

    $portsToTry = [];
    $envPort = getenv('DB_PORT');
    if ($envPort !== false && $envPort !== '') {
        $portsToTry[] = (string) $envPort;
    } elseif (!empty($local['port'])) {
        $portsToTry[] = (string) $local['port'];
    } else {
        $portsToTry[] = '3307';
        $portsToTry[] = '3306';
    }

    $charset = 'utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $last = null;
    foreach ($portsToTry as $i => $port) {
        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";
        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
            return $pdo;
        } catch (PDOException $e) {
            $last = $e;
            if (should_try_next_mysql_port($e, $portsToTry, $i)) {
                continue;
            }
            throw $e;
        }
    }

    if ($last instanceof PDOException) {
        throw $last;
    }

    throw new RuntimeException('Database connection not configured.');
}

function should_try_next_mysql_port(PDOException $e, array $ports, int $index): bool
{
    if ($index >= count($ports) - 1) {
        return false;
    }
    $m = $e->getMessage();
    // 다른 포트의 MySQL에 붙었는데 drivehub 만 없는 경우 → 다음 포트 시도
    if (str_contains($m, '1049')) {
        return true;
    }
    if (str_contains($m, '2002')) {
        return true;
    }
    if (stripos($m, 'refused') !== false) {
        return true;
    }
    if (str_contains($m, '거부')) {
        return true;
    }
    if (stripos($m, 'actively refused') !== false) {
        return true;
    }

    return false;
}
