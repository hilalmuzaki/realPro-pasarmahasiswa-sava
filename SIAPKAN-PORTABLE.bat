@echo off
setlocal
pushd "%~dp0"
title Siapkan Paket Portable - Pasar Mahasiswa

echo ==================================================
echo   MEMBUAT PAKET PORTABLE (SIAP KIRIM KE KLIEN)
echo ==================================================
echo.

:: 1. Cek PHP & NPM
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
    echo [ERROR] PHP tidak ditemukan di PATH maupun di folder php-portable\.
    pause
    popd
    exit /b 1
)

:: 2. Build frontend (jika npm ada) & aset Filament
where npm >nul 2>&1
if not errorlevel 1 (
    echo [1/5] Menjalankan npm run build...
    call npm run build
    if errorlevel 1 (
        echo [ERROR] npm run build gagal.
        pause
        popd
        exit /b 1
    )
) else (
    if exist "public\build\manifest.json" (
        echo [1/5] npm tidak ada di PATH; menggunakan build yang sudah ada di public\build\.
    ) else (
        echo [ERROR] npm tidak ditemukan dan public\build\manifest.json belum ada.
        echo Jalankan "npm run build" terlebih dahulu.
        pause
        popd
        exit /b 1
    )
)

echo [2/5] Memastikan aset Filament ter-publish...
"%PHP_BIN%" artisan filament:assets

:: 3. Siapkan folder tujuan
set "OUT_DIR=%~dp0dist-portable\pasarmahasiswa-portable"
set "ZIP_FILE=%~dp0dist-portable\pasarmahasiswa-portable.zip"

if exist "%OUT_DIR%" rmdir /s /q "%OUT_DIR%"
if exist "%ZIP_FILE%" del /f /q "%ZIP_FILE%"
mkdir "%OUT_DIR%"

echo [3/5] Menyalin file proyek ke %OUT_DIR%...
robocopy "%~dp0." "%OUT_DIR%" /E /NFL /NDL /NJH /NJS /NC /NS /NP ^
    /XD "%~dp0.git" "%~dp0node_modules" "%~dp0tests" "%~dp0dist-portable" "%~dp0php-8.3.37-Win32-vs16-x64" "%~dp0storage\logs" "%~dp0storage\framework\sessions" "%~dp0storage\framework\views" "%~dp0storage\framework\cache" ^
    /XF ".env" ".env.backup" ".env.production" "hot" "database.sqlite" ".phpunit.result.cache" "SIAPKAN-PORTABLE.bat"

:: Robocopy mengembalikan exit code 0-7 untuk sukses, >=8 untuk error
if %errorlevel% GEQ 8 (
    echo [ERROR] Gagal menyalin file proyek.
    pause
    popd
    exit /b 1
)

:: Hapus sisa symlink/junction public\storage dan public\hot jika ikut tersalin
if exist "%OUT_DIR%\public\hot" del /f /q "%OUT_DIR%\public\hot" >nul 2>&1
if exist "%OUT_DIR%\public\storage" (
    rmdir /s /q "%OUT_DIR%\public\storage" >nul 2>&1
    del /f /q "%OUT_DIR%\public\storage" >nul 2>&1
)

:: Buat struktur folder storage & bootstrap cache yang dibutuhkan Laravel
mkdir "%OUT_DIR%\storage\framework\sessions" >nul 2>&1
mkdir "%OUT_DIR%\storage\framework\views" >nul 2>&1
mkdir "%OUT_DIR%\storage\framework\cache\data" >nul 2>&1
mkdir "%OUT_DIR%\storage\logs" >nul 2>&1
mkdir "%OUT_DIR%\storage\app\public" >nul 2>&1
mkdir "%OUT_DIR%\bootstrap\cache" >nul 2>&1

:: 4. Konfigurasi .env portable (bawa WHATSAPP_NUMBER & MAIL_FROM_ADDRESS dari .env root) & pre-seed SQLite
echo [4/5] Menyiapkan .env dan database SQLite (migrate + seed)...
set "ROOT_ENV=%~dp0.env"
pushd "%OUT_DIR%"

copy /y ".env.example" ".env" >nul
"%PHP_BIN%" -r "$srcPath = getenv('ROOT_ENV'); $src = ($srcPath && file_exists($srcPath)) ? file_get_contents($srcPath) : ''; $dst = file_get_contents('.env'); foreach (['APP_NAME', 'MAIL_FROM_ADDRESS', 'WHATSAPP_NUMBER'] as $k) { if ($src !== '' && preg_match('/^' . $k . '=(.*)$/m', $src, $m)) { $v = trim($m[1]); if ($v !== '') { $dst = preg_replace('/^' . $k . '=.*$/m', $k . '=' . $v, $dst); } } } $dst = preg_replace('/^APP_URL=.*$/m', 'APP_URL=http://127.0.0.1:8000', $dst); $dst = preg_replace('/^APP_DEBUG=.*$/m', 'APP_DEBUG=false', $dst); $dst = preg_replace('/^PHP_CLI_SERVER_WORKERS=.*$/m', 'PHP_CLI_SERVER_WORKERS=1', $dst); file_put_contents('.env', $dst);"
"%PHP_BIN%" artisan key:generate --force >nul

type nul > "database\database.sqlite"
"%PHP_BIN%" artisan migrate:fresh --seed --force
if errorlevel 1 (
    echo [ERROR] Gagal menjalankan migrate:fresh --seed.
    popd
    pause
    popd
    exit /b 1
)

"%PHP_BIN%" artisan optimize:clear >nul
if exist "%~dp0bootstrap\cache\packages.php" copy /y "%~dp0bootstrap\cache\packages.php" "bootstrap\cache\" >nul
if exist "%~dp0bootstrap\cache\services.php" copy /y "%~dp0bootstrap\cache\services.php" "bootstrap\cache\" >nul
if exist "storage\logs\laravel.log" del /f /q "storage\logs\laravel.log" >nul 2>&1
popd

:: 5. Cek apakah php-portable sudah ada & bersihkan Mark-of-the-Web (Zone.Identifier)
if not exist "%OUT_DIR%\php-portable\php.exe" (
    echo.
    echo [PERHATIAN] Folder "php-portable\" belum ditemukan!
    echo Agar klien tidak perlu install PHP sama sekali, download PHP 8.2/8.3 Windows ZIP
    echo dari https://windows.php.net/download/ lalu ekstrak ke folder:
    echo   %~dp0php-portable\
    echo Setelah itu jalankan ulang SIAPKAN-PORTABLE.bat ini.
    echo.
)

echo [5/5] Membersihkan Zone.Identifier dan membuat file ZIP...
powershell -NoProfile -ExecutionPolicy Bypass -Command "$ProgressPreference = 'SilentlyContinue'; Unblock-File -LiteralPath '%OUT_DIR%\MULAI.bat' -ErrorAction SilentlyContinue; if (Test-Path '%OUT_DIR%\php-portable') { Get-ChildItem -LiteralPath '%OUT_DIR%\php-portable' -Recurse -File -ErrorAction SilentlyContinue | Unblock-File -ErrorAction SilentlyContinue }; if (Test-Path '%ZIP_FILE%') { Remove-Item -LiteralPath '%ZIP_FILE%' -Force }; Add-Type -AssemblyName System.IO.Compression.FileSystem; [System.IO.Compression.ZipFile]::CreateFromDirectory('%OUT_DIR%', '%ZIP_FILE%', [System.IO.Compression.CompressionLevel]::Fastest, $false)"

echo.
echo ==================================================
echo   SELESAI!
echo   Folder : %OUT_DIR%
echo   ZIP    : %ZIP_FILE%
echo ==================================================
echo.
if /I "%~1" NEQ "--no-pause" pause
popd
endlocal
