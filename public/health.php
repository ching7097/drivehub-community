<?php

declare(strict_types=1);

/**
 * Uptime probe: plain "OK" / "FAIL" for curl & monitors.
 * Browsers (Accept: text/html): short note + link to the real homepage.
 */
require dirname(__DIR__) . '/config/database.php';

$accept = (string) ($_SERVER['HTTP_ACCEPT'] ?? '');
$wantHtml = $accept !== '' && stripos($accept, 'text/html') !== false;

$ok = false;
try {
    db()->query('SELECT 1');
    $ok = true;
} catch (Throwable) {
    $ok = false;
}

if (!$ok) {
    http_response_code(503);
    if ($wantHtml) {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html lang="ko"><head><meta charset="utf-8"><title>DB 오류</title>';
        echo '<meta http-equiv="refresh" content="4;url=/">';
        echo '<style>body{font-family:system-ui,sans-serif;background:#0b0e14;color:#e9eef7;padding:2rem;max-width:36rem} a{color:#5ec8ff}</style></head><body>';
        echo '<p><strong>데이터베이스에 연결되지 않았습니다.</strong></p>';
        echo '<p>MySQL이 켜져 있는지, <code>config/database.local.php</code> 포트·비밀번호를 확인한 뒤 <a href="/install-db.php">install-db.php</a> 로 스키마를 넣거나,</p>';
        echo '<p>4초 후 <a href="/">홈</a>으로 이동합니다.</p></body></html>';
    } else {
        header('Content-Type: text/plain; charset=utf-8');
        echo 'FAIL';
    }
    exit;
}

if ($wantHtml) {
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    echo '<!DOCTYPE html><html lang="ko"><head><meta charset="utf-8"><title>DriveHub — 상태</title>';
    echo '<meta http-equiv="refresh" content="0;url=/">';
    echo '<style>body{font-family:system-ui,sans-serif;background:#0b0e14;color:#e9eef7;padding:2rem;max-width:40rem;line-height:1.5} a{color:#5ec8ff;font-weight:700} code{color:#7ae8b0}</style></head><body>';
    echo '<p><strong>OK</strong> — DB 연결 정상입니다.</p>';
    echo '<p>이 주소(<code>/health.php</code>)는 <strong>서버·로드밸런서 점검용</strong>입니다. 커뮤니티 화면은 <a href="/">홈(메인)</a>입니다.</p>';
    echo '<p>자동으로 홈으로 넘어갑니다… 바로 가기: <a href="/">/</a></p>';
    echo '</body></html>';
    exit;
}

header('Content-Type: text/plain; charset=utf-8');
echo 'OK';
