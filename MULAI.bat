@echo off
setlocal
pushd "%~dp0"
title Pasar Mahasiswa - Server Lokal

echo ==================================================
echo   PASAR MAHASISWA - MENJALANKAN APLIKASI LOKAL
echo ==================================================
echo.

:: 1. Lepas blokir Mark-of-the-Web (Zone.Identifier) pada php-portable jika ada
if not exist "%~dp0php-portable\php.exe" goto skip_unblock
dir /r "%~dp0php-portable\php.exe" 2>nul | find /i "Zone.Identifier" >nul 2>&1
if errorlevel 1 goto skip_unblock
echo [INFO] Membuka blokir keamanan file PHP portable...
powershell -NoProfile -ExecutionPolicy Bypass -Command "Get-ChildItem -LiteralPath '%~dp0php-portable' -Recurse -File -ErrorAction SilentlyContinue | Unblock-File -ErrorAction SilentlyContinue" >nul 2>&1
:skip_unblock

:: 2. Cari PHP (prioritaskan php-portable di dalam folder ini)
set "PHP_BIN="
if exist "%~dp0php-portable\php.exe" (
    set "PHP_BIN=%~dp0php-portable\php.exe"
    goto php_found
)
where php >nul 2>&1
if not errorlevel 1 set "PHP_BIN=php"

:php_found
if not "%PHP_BIN%"=="" goto php_ok
echo [ERROR] PHP tidak ditemukan!
echo Pastikan folder "php-portable" ada di sebelah file MULAI.bat ini.
echo.
pause
popd
exit /b 1

:php_ok
:: 3. Jika server sudah berjalan di port 8000, langsung buka browser saja
"%PHP_BIN%" -r "$c = @fsockopen('127.0.0.1', 8000, $en, $es, 1); if ($c) { fclose($c); exit(0); } exit(1);" >nul 2>&1
if errorlevel 1 goto start_checks
echo [INFO] Aplikasi Pasar Mahasiswa sudah berjalan di http://127.0.0.1:8000
echo        Membuka ulang di browser...
start "" "http://127.0.0.1:8000"
timeout /t 3 /nobreak >nul
popd
exit /b 0

:start_checks
:: 4. Pastikan mode production/built (hapus public\hot jika ada)
if exist "public\hot" del /f /q "public\hot" >nul 2>&1

:: 5. Pastikan folder storage & cache tersedia
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\framework\cache\data" mkdir "storage\framework\cache\data"
if not exist "storage\logs" mkdir "storage\logs"
if not exist "storage\app\public" mkdir "storage\app\public"
if not exist "bootstrap\cache" mkdir "bootstrap\cache"

:: 6. Pastikan file .env ada, APP_URL lokal, dan APP_KEY terisi
if exist ".env" goto check_app_key
if not exist ".env.example" goto check_app_key
echo [INFO] Menyiapkan konfigurasi awal (.env)...
copy /y ".env.example" ".env" >nul
"%PHP_BIN%" -r "$f = file_get_contents('.env'); $f = preg_replace('/^APP_URL=.*$/m', 'APP_URL=http://127.0.0.1:8000', $f); $f = preg_replace('/^PHP_CLI_SERVER_WORKERS=.*$/m', 'PHP_CLI_SERVER_WORKERS=1', $f); file_put_contents('.env', $f);"

:check_app_key
"%PHP_BIN%" -r "$f = @file_get_contents('.env'); exit(($f !== false && preg_match('/^APP_KEY=\s*$/m', $f)) ? 0 : 1);" >nul 2>&1
if errorlevel 1 goto check_storage
echo [INFO] Membuat kunci keamanan aplikasi...
"%PHP_BIN%" artisan key:generate --force >nul

:check_storage
:: 7. Pastikan link public\storage valid (jika gagal, fallback route Laravel tetap menyajikan gambar)
if exist "public\storage\." goto check_database
rmdir /q "public\storage" >nul 2>&1
del /f /q "public\storage" >nul 2>&1
mklink /J "public\storage" "storage\app\public" >nul 2>&1

:check_database
:: 8. Cek database SQLite; jika belum ada atau masih kosong, otomatis migrate + seed
if not exist "database\database.sqlite" type nul > "database\database.sqlite"
"%PHP_BIN%" -r "try { $db = new PDO('sqlite:database/database.sqlite'); $r = $db->query(\"SELECT name FROM sqlite_master WHERE type='table' AND name='migrations'\")->fetch(); exit($r ? 0 : 1); } catch (Throwable $e) { exit(1); }" >nul 2>&1
if not errorlevel 1 goto launch_server

echo [INFO] Menyiapkan database dan data awal - pertama kali saja...
echo        Mohon tunggu sebentar...
echo.
"%PHP_BIN%" artisan migrate --seed --force
if not errorlevel 1 goto seed_ok
echo.
echo [ERROR] Gagal menyiapkan database.
pause
popd
exit /b 1

:seed_ok
echo.
echo [OK] Database dan data awal siap!
echo.

:launch_server
:: 9. Tunggu sampai server benar-benar siap di port 8000, lalu buka browser
echo [INFO] Menyalakan server lokal, browser akan terbuka otomatis...
echo.
echo --------------------------------------------------
echo  PENTING: JANGAN TUTUP jendela ini selama memakai
echo  aplikasi. Untuk berhenti, tutup jendela ini.
echo --------------------------------------------------
echo.

start "" /b "%PHP_BIN%" -r "for ($i=0; $i<100; $i++) { $c=@fsockopen('127.0.0.1',8000,$e,$s,1); if($c){fclose($c); pclose(popen('cmd /c start http://127.0.0.1:8000', 'r')); exit(0);} usleep(300000); }"
"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000
if errorlevel 1 (
    echo.
    echo [ERROR] Server berhenti atau gagal dijalankan.
    pause
)

popd
endlocal
