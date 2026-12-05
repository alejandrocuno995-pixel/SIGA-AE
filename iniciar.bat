@echo off
REM ---------------------------------------------------------------
REM  SIGA-AE - Sistema de Gestion Academica
REM  Abre el sistema en http://127.0.0.1:8000
REM ---------------------------------------------------------------
cd /d "%~dp0"

where php >nul 2>nul
if errorlevel 1 (
    echo [ERROR] PHP no esta en el PATH del sistema.
    echo Agrega C:\xampp\php a las variables de entorno y vuelve a intentarlo.
    pause
    exit /b 1
)

echo Iniciando SIGA-AE...
echo Presiona Ctrl+C para detener el servidor.
echo.

start "" http://127.0.0.1:8000
php artisan serve --host=127.0.0.1 --port=8000

pause
