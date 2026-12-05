@echo off
setlocal
chcp 65001 >nul
title invitationCard

set "ROOT_DIR=%~dp0.."
set "PORT=8686"
if not "%IC_PORT%"=="" set "PORT=%IC_PORT%"

where php >nul 2>&1
if errorlevel 1 (
    echo [LOI] Khong tim thay PHP trong bien moi truong PATH.
    echo       Vui long cai dat PHP 8.1+ tu https://windows.php.net/download/
    pause
    exit /b 1
)

echo ============================================================
echo   invitationCard - Nguyen Tuan Kiet ^& Nguyen Thi Thanh Thuy
echo   Trang cuoi : http://localhost:%PORT%
echo   Quan tri   : http://localhost:%PORT%/admin
echo   Dong cua so nay de dung may chu
echo ============================================================

cd /d "%ROOT_DIR%"
start "" "http://localhost:%PORT%/"
php -d upload_max_filesize=32M -d post_max_size=40M -d memory_limit=512M -d date.timezone=Asia/Ho_Chi_Minh -d expose_php=Off -S localhost:%PORT% -t public public\router.php
