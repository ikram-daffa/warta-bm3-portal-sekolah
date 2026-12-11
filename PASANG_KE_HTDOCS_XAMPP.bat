@echo off
title Pasang Warta BM3 ke Folder htdocs Apache XAMPP
cd /d "%~dp0"

if not exist "C:\xampp\htdocs" (
    echo [GAGAL] Folder C:\xampp\htdocs tidak ditemukan di komputer ini.
    pause
    exit /b 1
)

if exist "C:\xampp\htdocs\warta-bm3" (
    echo [OK] Tautan C:\xampp\htdocs\warta-bm3 sudah ada.
) else (
    mklink /J "C:\xampp\htdocs\warta-bm3" "%~dp0"
)

echo.
echo [SELESAI] Pastikan Apache dan MySQL sudah di-Start di XAMPP Control Panel.
echo Lalu buka di browser: http://localhost/warta-bm3/public
echo.
pause
