@echo off
chcp 65001 >nul
title DriveHub - DB 생성 및 스키마 임포트
echo.
echo ============================================================
echo  drivehub 데이터베이스 생성 + schema.sql 임포트
echo ============================================================
echo.
echo 기본 포트 3307 (XAMPP). 3306 을 쓰면 아래 set PORT=3306 으로 바꾸세요.
echo.

set "PORT=3307"
set "DBNAME=drivehub"

REM XAMPP 기본 경로 (다르면 여기 수정)
set "MYSQL_EXE=C:\xampp\mysql\bin\mysql.exe"
if not exist "%MYSQL_EXE%" (
  set "MYSQL_EXE=mysql.exe"
)

echo 사용: %MYSQL_EXE%  포트: %PORT%
echo.

"%MYSQL_EXE%" -P %PORT% -u root -e "CREATE DATABASE IF NOT EXISTS %DBNAME% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if errorlevel 1 (
  echo.
  echo [실패] DB 생성 안 됨. root 비밀번호가 있으면:
  echo   "%MYSQL_EXE%" -P %PORT% -u root -p -e "CREATE DATABASE IF NOT EXISTS %DBNAME% ..."
  echo.
  echo mysql.exe 경로를 찾지 못했다면 XAMPP 설치 경로의 mysql\bin\mysql.exe 를
  echo 이 배치 파일 맨 위 MYSQL_EXE 에 넣으세요.
  pause
  exit /b 1
)

echo [%DBNAME%] 생성 OK. 스키마 임포트 중...
"%MYSQL_EXE%" -P %PORT% -u root %DBNAME% < "%~dp0database\schema.sql"
if errorlevel 1 (
  echo.
  echo [실패] schema.sql 임포트 실패. root 비밀번호 사용 시:
  echo   "%MYSQL_EXE%" -P %PORT% -u root -p %DBNAME% ^< "%~dp0database\schema.sql"
  pause
  exit /b 1
)

echo.
echo ============================================================
echo  완료. 브라우저에서 http://localhost:8080/ 열기 (감시용: /health.php → OK).
echo ============================================================
echo.
pause
