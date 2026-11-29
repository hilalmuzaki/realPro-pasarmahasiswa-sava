@echo off
setlocal
pushd "%~dp0"
title Pasar Mahasiswa - Server Lokal

echo ==================================================
echo   PASAR MAHASISWA - MENJALANKAN APLIKASI LOKAL
echo ==================================================
echo.

:: 1. Cari PHP (prioritaskan php-portable di dalam folder ini)
set "PHP_BIN="
if exist "%~dp0php-portable\php.exe" (
    set "PHP_BIN=%~dp0php-portable\php.exe"
) else (
    where php >nul 2>&1
    if not errorlevel 1 (
        set "PHP_BIN=php"
    )
)

if "%PHP_BIN%"=="" (
    echo [ERROR] PHP tidak ditemukan!
    echo Pastikan folder "php-portable" ada di sebelah file MULAI.bat ini.
    echo.
    pause
    popd
    exit /b 1
)

:: 2. Pastikan mode production/built (hapus public\hot jika ada)
if exist "public\hot" (
    del /f /q "public\hot" >nul 2>&1
)

:: 3. Pastikan folder storage & cache tersedia
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\framework\cache\data" mkdir "storage\framework\cache\data"
if not exist "storage\logs" mkdir "storage\logs"
if not exist "storage\app\public" mkdir "storage\app\public"
if not exist "bootstrap\cache" mkdir "bootstrap\cache"

:: 4. Pastikan file .env ada dan APP_KEY terisi
if not exist ".env" (
    if exist ".env.example" (
        echo [INFO] Menyiapkan konfigurasi awal (.env)...
        copy /y ".env.example" ".env" >nul
        "%PHP_BIN%" -r "$f = file_get_contents('.env'); $f = str_replace('APP_URL=http://localhost', 'APP_URL=http://127.0.0.1:8000', $f); file_put_contents('.env', $f);"
    )
)

findstr /r "^APP_KEY=$" ".env" >nul 2>&1
if not errorlevel 1 (
    echo [INFO] Membuat kunci keamanan aplikasi...
    "%PHP_BIN%" artisan key:generate --force >nul
)

:: 5. Pastikan link public\storage valid (pakai junction agar tidak butuh Admin)
if not exist "public\storage\." (
    rmdir /q "public\storage" >nul 2>&1
    del /f /q "public\storage" >nul 2>&1
    mklink /J "public\storage" "storage\app\public" >nul 2>&1
)

:: 6. Cek database SQLite; jika belum ada atau masih kosong, otomatis migrate + seed
if not exist "database\database.sqlite" (
    type nul > "database\database.sqlite"
)

"%PHP_BIN%" -r "try { $db = new PDO('sqlite:database/database.sqlite'); $r = $db->query(\"SELECT name FROM sqlite_master WHERE type='table' AND name='migrations'\")->fetch(); exit($r ? 0 : 1); } catch (Throwable $e) { exit(1); }"
if errorlevel 1 (
    echo [INFO] Menyiapkan database dan data awal (pertama kali saja)...
    echo        Mohon tunggu sebentar...
    echo.
    "%PHP_BIN%" artisan migrate --seed --force
    if errorlevel 1 (
        echo.
        echo [ERROR] Gagal menyiapkan database.
        pause
        popd
        exit /b 1
    )
    echo.
    echo [OK] Database dan data awal siap!
    echo.
)

:: 7. Buka browser otomatis & jalankan server lokal
echo [OK] Server berjalan di: http://127.0.0.1:8000
echo.
echo --------------------------------------------------
echo  PENTING: JANGAN TUTUP jendela ini selama memakai
echo  aplikasi. Untuk berhenti, tutup jendela ini.
echo --------------------------------------------------
echo.

start "" cmd /c "timeout /t 2 /nobreak >nul && start http://127.0.0.1:8000"
"%PHP_BIN%" artisan serve --host=127.0.0.1 --port=8000

popd
endlocal
