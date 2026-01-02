@echo off
echo ========================================
echo   INSTALLATION SYSTEME DE COULEURS
echo ========================================
echo.

cd /d C:\xampp\htdocs\laravel\test_laravel

echo [1/5] Migration de la base de donnees...
php artisan migrate --force
echo.

echo [2/5] Nettoyage du cache...
php artisan cache:clear
echo.

echo [3/5] Nettoyage des vues...
php artisan view:clear
echo.

echo [4/5] Dump autoload...
composer dump-autoload
echo.

echo [5/5] Nettoyage config...
php artisan config:clear
echo.

echo ========================================
echo   INSTALLATION TERMINEE !
echo ========================================
echo.
echo Acces admin: http://localhost/admin/settings
echo.
pause




