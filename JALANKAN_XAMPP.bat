@echo off
title Warta BM3 - Server Lokal XAMPP (SMK Bina Mandiri Multimedia)
color 0F
cd /d "%~dp0"

echo ====================================================================
echo   WARTA BM3 - PORTAL BERITA DAN AGENDA SMK BINA MANDIRI MULTIMEDIA
echo   Modul A Lomba Web Development Kelas 11 ^& 12 PPLG
echo ====================================================================
echo.

if not exist "C:\xampp\php\php.exe" (
    echo [PERINGATAN] C:\xampp\php\php.exe tidak ditemukan. Mencoba PHP dari PATH...
    set PHP_BIN=php
) else (
    set PHP_BIN="C:\xampp\php\php.exe"
)

tasklist /FI "IMAGENAME eq mysqld.exe" 2>NUL | find /I /N "mysqld.exe">NUL
if "%ERRORLEVEL%"=="0" (
    echo [OK] MySQL XAMPP sudah aktif berjalan.
) else (
    if exist "C:\xampp\mysql\bin\mysqld.exe" (
        echo [INFO] Menyalakan service MySQL XAMPP secara otomatis...
        start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
        timeout /t 4 /nobreak >NUL
        echo [OK] MySQL XAMPP berhasil dinyalakan.
    ) else (
        echo [PERINGATAN] Pastikan MySQL di XAMPP Control Panel sudah diklik Start!
    )
)

if exist "C:\xampp\mysql\bin\mysql.exe" (
    "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS db_portal_bm3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>NUL
)

echo [INFO] Memastikan tabel migrasi tersedia di database db_portal_bm3...
%PHP_BIN% artisan migrate --no-interaction

echo.
echo ====================================================================
echo   Aplikasi siap dibuka di browser pada alamat:
echo   http://127.0.0.1:8000
echo.
echo   Akun Uji Demonstrasi (Kata sandi semua akun: password123):
echo   - Admin / Pembina : pembina@bm3.sch.id
echo   - Redaktur OSIS   : redaksi.osis@bm3.sch.id
echo   - Siswa Pembaca   : siswa.pplg@bm3.sch.id
echo ====================================================================
echo.

start "" "http://127.0.0.1:8000"
%PHP_BIN% artisan serve --host=127.0.0.1 --port=8000
pause
