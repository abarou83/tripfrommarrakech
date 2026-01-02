@echo off
echo ========================================
echo   APPLICATION DU DESIGN SIMPLE
echo ========================================
echo.

cd /d C:\xampp\htdocs\laravel\test_laravel

echo Sauvegarde de l ancien fichier...
copy resources\views\frontend\home.blade.php resources\views\frontend\home-old-backup.blade.php

echo Application du design simple...
copy resources\views\frontend\home-simple.blade.php resources\views\frontend\home.blade.php

echo Nettoyage du cache...
php artisan view:clear
php artisan cache:clear

echo.
echo ========================================
echo   DESIGN SIMPLE APPLIQUE !
echo ========================================
echo.
echo Changements:
echo   - Hero section: Bleu fonce uniquement
echo   - Boutons: Couleurs simples
echo   - Cards: Bordures grises
echo   - Moins de couleurs partout
echo.
echo Rafraichissez votre navigateur (Ctrl+F5)
echo.
pause




