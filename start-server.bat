@echo off
chcp 65001 >nul
title DriveHub - PHP Server (do not close)
color 0A

echo.
echo ============================================================
echo  DriveHub 로컬 서버
echo ============================================================
echo.

cd /d "%~dp0"
if not exist "router.php" (
  echo [오류] router.php 가 없습니다. 배치 파일은 프로젝트 루트에 두세요.
  pause
  exit /b 1
)
if not exist "public\index.php" (
  echo [오류] public\index.php 없음
  pause
  exit /b 1
)

echo 프로젝트 루트: %CD%
echo 문서 루트:    public\
echo 브라우저:      http://localhost:8080/
echo 진단(옵션):   http://localhost:8080/health.php  (응답 OK = DB 통과)
echo DB 처음만:     setup-drivehub-db.bat  (drivehub 생성 + schema.sql)
echo.
echo [중요] 반드시 이 start-server.bat 으로 실행하세요.
echo        C:\Users\user 에서 php -S 만 치면 404 납니다.
echo.
echo MySQL(XAMPP) 켜 두기. 서버 중지: Ctrl+C
echo ============================================================
echo.

php -S localhost:8080 -t public router.php
echo.
pause
