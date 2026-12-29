@echo off
cd /d "%~dp0"
title employee_management setup
if not exist .env copy .env.example .env
if not exist vendor (composer install || goto fail)
php artisan key:generate
php artisan optimize:clear
php artisan migrate || goto fail
php artisan serve
goto end
:fail
echo Setup failed. Read the error above and check SETUP-GUIDE-GUJARATI.txt.
pause
:end
