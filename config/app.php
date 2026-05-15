<?php

declare(strict_types=1);

/**
 * DriveHub — core application configuration.
 * Override BASE_URL in production (env DRIVEHUB_BASE_URL or edit below).
 */
const APP_NAME = 'DriveHub';

error_reporting(E_ALL);
$drivehubDebug = getenv('DRIVEHUB_DEBUG');
$showErrors = PHP_SAPI === 'cli-server'
    || $drivehubDebug === '1'
    || $drivehubDebug === 'true';
ini_set('display_errors', $showErrors ? '1' : '0');
ini_set('display_startup_errors', $showErrors ? '1' : '0');
ini_set('log_errors', '1');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$detectedBase = rtrim($scheme . '://' . $host . $scriptDir, '/');

if (!defined('BASE_URL')) {
    $envBase = getenv('DRIVEHUB_BASE_URL');
    define('BASE_URL', is_string($envBase) && $envBase !== '' ? rtrim($envBase, '/') : $detectedBase);
}

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

const UPLOAD_MAX_BYTES = 5 * 1024 * 1024;
const ALLOWED_IMAGE_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
