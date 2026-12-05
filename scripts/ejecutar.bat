@echo off
cd /d "%~dp0.."
set "PHP=%PHP_BINARY%"
if "%PHP%"=="" set "PHP=C:\Users\Silag\bin\php\php.exe"
if not exist "%PHP%" set "PHP=php"
"%PHP%" artisan optimize
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
