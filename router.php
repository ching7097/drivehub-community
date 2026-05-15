<?php

declare(strict_types=1);

/**
 * PHP 내장 서버용 라우터 — 프로젝트 루트에서 실행하세요.
 *
 *   cd "...\car-community-php-structure"
 *   php -S localhost:8080 router.php
 *
 * 이렇게 하면 문서 루트가 실수로 C:\Users\user 가 되어 404 나는 문제를 막고,
 * / 는 public/index.php 로, /assets/… 등은 public 아래 정적 파일로 처리합니다.
 */
$publicDir = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'public');
if ($publicDir === false) {
    http_response_code(500);
    exit('Missing public/ directory.');
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (!is_string($path) || $path === '') {
    $path = '/';
}

$candidate = realpath($publicDir . str_replace('/', DIRECTORY_SEPARATOR, $path));

// public 밖으로 나가는 경로(..\ 등) 차단
if ($candidate !== false && str_starts_with($candidate, $publicDir) && is_file($candidate)) {
    return false;
}

// 루트 및 그 외 “파일이 없는” 요청은 홈으로 (정적 아님, 실제 PHP 엔드포인트 이름은 위에서 처리)
$_SERVER['SCRIPT_NAME'] = '/index.php';
chdir($publicDir);
require $publicDir . DIRECTORY_SEPARATOR . 'index.php';
