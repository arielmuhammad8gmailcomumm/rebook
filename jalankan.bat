@echo off
REM ============================================================
REM  REBOOK - jalankan dengan PHP built-in server (Windows)
REM  Syarat: PHP sudah terpasang & ada di PATH (php -v berhasil)
REM ============================================================
cd /d "%~dp0"
echo Menjalankan REBOOK di http://127.0.0.1:8000 ...
start "" http://127.0.0.1:8000
php -S 127.0.0.1:8000 -t public router.php
