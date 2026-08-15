@echo off
if "%~1"=="" (
    "C:\laragon\bin\php\php-8.2.20-Win32-vs16-x64\php.exe" artisan serve --port=8080
) else (
    "C:\laragon\bin\php\php-8.2.20-Win32-vs16-x64\php.exe" artisan serve %*
)
