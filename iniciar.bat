@echo off
setlocal
cd /d "%~dp0"
set "SIGA_PHP="
if exist "C:\xampp82\php\php.exe" set "SIGA_PHP=C:\xampp82\php\php.exe"
if not defined SIGA_PHP if exist "C:\xampp\php\php.exe" set "SIGA_PHP=C:\xampp\php\php.exe"
if not defined SIGA_PHP for %%P in (php.exe) do set "SIGA_PHP=%%~$PATH:P"
if not defined SIGA_PHP (
    echo No se encontro PHP. Instala PHP 8.2 o superior y agregalo al PATH.
    pause
    exit /b 1
)
if not exist "vendor\autoload.php" (
    echo Faltan las dependencias. Ejecuta composer install desde esta carpeta.
    pause
    exit /b 1
)
if not exist ".env" (
    echo Falta .env. Sigue la instalacion del README antes de iniciar.
    pause
    exit /b 1
)
echo SIGA-AE: http://127.0.0.1:8000
echo Si usas MySQL, inicia MySQL desde XAMPP antes de continuar.
echo Presiona Ctrl+C para detener el servidor.
"%SIGA_PHP%" artisan serve --host=127.0.0.1 --port=8000
pause
