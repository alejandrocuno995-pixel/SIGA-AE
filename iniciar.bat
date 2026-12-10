@echo off
setlocal
cd /d "%~dp0"
set "SIGA_PHP="
if exist "C:\xampp82\php\php.exe" set "SIGA_PHP=C:\xampp82\php\php.exe"
if not defined SIGA_PHP if exist "C:\xampp\php\php.exe" set "SIGA_PHP=C:\xampp\php\php.exe"
if not defined SIGA_PHP for %%P in (php.exe) do set "SIGA_PHP=%%~$PATH:P"
if not defined SIGA_PHP (
    echo No se encuentra PHP 8.2 o superior.
    pause
    exit /b 1
)
"%SIGA_PHP%" configurar.php
if errorlevel 1 (
    pause
    exit /b 1
)
echo SIGA-AE: http://127.0.0.1:8000
"%SIGA_PHP%" artisan serve --host=127.0.0.1 --port=8000
pause
