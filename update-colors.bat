@echo off
echo ========================================
echo   MISE A JOUR DES COULEURS PAR DEFAUT
echo ========================================
echo.

cd /d C:\xampp\htdocs\laravel\test_laravel

echo Mise a jour des couleurs dans la base de donnees...
echo.

php artisan tinker --execute="DB::table('site_settings')->where('key', 'primary_color')->update(['value' => '#211951']); echo '1/4 Primary: #211951 (Bleu fonce)';"
php artisan tinker --execute="DB::table('site_settings')->where('key', 'secondary_color')->update(['value' => '#836FFF']); echo '2/4 Secondary: #836FFF (Violet clair)';"
php artisan tinker --execute="DB::table('site_settings')->where('key', 'accent_color')->update(['value' => '#15F5BA']); echo '3/4 Accent: #15F5BA (Cyan)';"
php artisan tinker --execute="DB::table('site_settings')->where('key', 'success_color')->update(['value' => '#22c55e']); echo '4/4 Success: #22c55e (Vert)';"

echo.
echo Nettoyage du cache...
php artisan cache:clear
php artisan view:clear

echo.
echo ========================================
echo   COULEURS MISES A JOUR !
echo ========================================
echo.
echo Nouvelles couleurs:
echo   Primary   : #211951 (Bleu fonce elegant)
echo   Secondary : #836FFF (Violet lumineux)
echo   Accent    : #15F5BA (Cyan moderne)
echo   Success   : #22c55e (Vert)
echo.
echo Rafraichissez votre navigateur (Ctrl+F5)
echo.
pause




