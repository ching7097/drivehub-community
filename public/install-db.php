<?php

declare(strict_types=1);

/**
 * 로컬 전용: drivehub DB 생성 + database/schema.sql 일괄 실행.
 * 브라우저: http://localhost:8080/install-db.php
 */
// 이 파일만: 설정 오류·mysqli 미로드 시에도 메시지가 보이게
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
set_time_limit(300);

header('Content-Type: text/html; charset=utf-8');

if (!extension_loaded('mysqli')) {
    exit(
        '<h1>mysqli 확장 없음</h1>'
        . '<p>이 PC의 <strong>CLI용 PHP</strong>에서 mysqli 가 꺼져 있습니다. '
        . '빈 화면만 나오는 경우가 많습니다.</p>'
        . '<p>XAMPP면 <code>php.ini</code> 에서 <code>extension=mysqli</code> 주석을 제거한 뒤, '
        . '터미널에서 <code>php -m</code> 에 mysqli 가 보이는지 확인하세요.</p>'
    );
}

$ip = trim((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
$localOk = in_array($ip, ['127.0.0.1', '::1'], true)
    || str_starts_with($ip, '127.')
    || $ip === '::ffff:127.0.0.1';
if (!$localOk) {
    http_response_code(403);
    exit('로컬(127.0.0.1)에서만 사용할 수 있습니다.');
}

$local = [];
$localFile = dirname(__DIR__) . '/config/database.local.php';
if (is_file($localFile)) {
    $loaded = require $localFile;
    if (is_array($loaded)) {
        $local = $loaded;
    }
}

$host = getenv('DB_HOST') ?: ($local['host'] ?? '127.0.0.1');
$user = getenv('DB_USERNAME') ?: ($local['username'] ?? 'root');
$envPass = getenv('DB_PASSWORD');
$pass = $envPass !== false ? (string) $envPass : (string) ($local['password'] ?? '');

$dbNameRaw = getenv('DB_DATABASE') ?: ($local['database'] ?? 'drivehub');
$dbName = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $dbNameRaw) ?: 'drivehub';

$port = getenv('DB_PORT');
if ($port === false || $port === '') {
    $port = !empty($local['port']) ? (string) $local['port'] : '3307';
}

$schemaPath = dirname(__DIR__) . '/database/schema.sql';
if (!is_readable($schemaPath)) {
    exit('schema.sql 을 찾을 수 없습니다: ' . htmlspecialchars($schemaPath));
}

$run = isset($_GET['run']) && $_GET['run'] === '1';

if (!$run) {
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>DB 설치</title></head><body style="font-family:sans-serif;max-width:640px;margin:2rem auto">';
    echo '<h1>DriveHub 데이터베이스 설치</h1>';
    echo '<p>MySQL에 <strong>' . htmlspecialchars($dbName) . '</strong> 가 없을 때 사용합니다.</p>';
    echo '<p>연결 설정: <code>' . htmlspecialchars($host) . ':' . htmlspecialchars($port) . '</code> user <code>' . htmlspecialchars($user) . '</code></p>';
    echo '<p>포트가 다르면 <code>config/database.local.php</code> 의 <code>port</code> 를 수정하세요.</p>';
    echo '<p>XAMPP MySQL <strong>root</strong> 에 비밀번호가 있으면 같은 파일에 <code>password</code> 를 넣으세요.</p>';
    echo '<p><a href="/install-db.php?run=1" style="display:inline-block;padding:10px 16px;background:#0a7;color:#fff;text-decoration:none;border-radius:8px">실행: DB 만들기 + schema 임포트</a></p>';
    echo '<p style="color:#666;font-size:14px">완료 후 <a href="/">홈</a>을 여세요. (모니터링용 최소 응답만 필요하면 <a href="/health.php">/health.php</a>)</p>';
    echo '</body></html>';
    exit;
}

$sql = file_get_contents($schemaPath);
if ($sql === false || $sql === '') {
    exit('schema.sql 읽기 실패');
}

echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>DB 설치 진행</title></head><body style="font-family:sans-serif;max-width:720px;margin:2rem auto">';
echo '<h1>설치 실행 중…</h1>';
echo '<p>브라우저가 잠시 멈춘 것처럼 보일 수 있습니다. MySQL이 꺼져 있으면 여기서 오래 걸리거나 오류가 납니다.</p>';
echo '<p><strong>' . htmlspecialchars($host . ':' . $port) . '</strong> 에 연결합니다.</p>';
flush();

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $mysqli = mysqli_init();
    if ($mysqli === false) {
        throw new RuntimeException('mysqli_init() 실패');
    }
    $mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 10);
    $mysqli->real_connect($host, $user, $pass, '', (int) $port);
    $mysqli->set_charset('utf8mb4');
    $mysqli->query(
        "CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
    );
    $mysqli->select_db($dbName);
} catch (mysqli_sql_exception $e) {
    echo '<h1>실패 (DB 생성·선택 단계)</h1><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    echo '<p>MySQL(XAMPP)이 켜져 있는지, 포트가 맞는지 확인하세요. root 비밀번호가 있으면 <code>config/database.local.php</code> 에 <code>password</code> 를 넣으세요.</p>';
    echo '<p><a href="/install-db.php">← 설치 페이지로</a></p></body></html>';
    exit;
}

try {
    if (!$mysqli->multi_query($sql)) {
        throw new mysqli_sql_exception($mysqli->error, (int) $mysqli->errno);
    }
    do {
        if ($res = $mysqli->store_result()) {
            $res->free();
        }
        if ($mysqli->errno) {
            throw new mysqli_sql_exception($mysqli->error, (int) $mysqli->errno);
        }
    } while ($mysqli->more_results() && $mysqli->next_result());
} catch (mysqli_sql_exception $e) {
    echo '<h1>실패 (스키마 임포트)</h1><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    echo '<p>이미 테이블이 있으면 phpMyAdmin에서 <strong>' . htmlspecialchars($dbName) . '</strong> DB 를 드롭한 뒤 다시 실행하세요.</p>';
    echo '<p><a href="/install-db.php">← 설치 페이지로</a></p></body></html>';
    exit;
}

$mysqli->close();

echo '<p style="color:#070"><strong>완료:</strong> DB 생성 및 스키마 적용이 끝났습니다.</p>';
echo '<p><a href="/">홈으로</a> · 서버 감시용: <a href="/health.php">health</a> (본문 <code>OK</code>만)</p>';
echo '<p style="color:#666;font-size:14px">잠시 후 홈으로 이동합니다…</p>';
echo '<meta http-equiv="refresh" content="2;url=/">';
echo '</body></html>';
exit;
