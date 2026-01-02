@echo off
chcp 65001 >nul
cls

echo.
echo ╔════════════════════════════════════════════════════════════╗
echo ║              TOURIFY - COMMANDES RAPIDES                  ║
echo ╚════════════════════════════════════════════════════════════╝
echo.
echo Choisissez une action:
echo.
echo  [1] 🔍 Vérifier le site (tests complets)
echo  [2] 🧹 Nettoyer tous les caches
echo  [3] 🎨 Compiler les assets (production)
echo  [4] 🔄 Compiler les assets (dev mode)
echo  [5] 🗄️  Réinitialiser la base de données
echo  [6] 📊 Voir les routes
echo  [7] 🔗 Créer le storage link
echo  [8] 📝 Voir les logs
echo  [9] 🚀 Tout optimiser (cache + assets)
echo  [0] ❌ Quitter
echo.
set /p choice="Votre choix (0-9): "

if "%choice%"=="1" goto verify
if "%choice%"=="2" goto clear_cache
if "%choice%"=="3" goto build_prod
if "%choice%"=="4" goto build_dev
if "%choice%"=="5" goto reset_db
if "%choice%"=="6" goto routes
if "%choice%"=="7" goto storage_link
if "%choice%"=="8" goto logs
if "%choice%"=="9" goto optimize_all
if "%choice%"=="0" goto end

echo Choix invalide!
pause
goto start

:verify
cls
echo.
echo 🔍 Vérification du site...
echo.
php verify-site.php
echo.
pause
goto start

:clear_cache
cls
echo.
echo 🧹 Nettoyage des caches...
echo.
php artisan optimize:clear
echo.
echo ✅ Caches nettoyés!
pause
goto start

:build_prod
cls
echo.
echo 🎨 Compilation des assets (production)...
echo.
npm run build
echo.
echo ✅ Assets compilés!
pause
goto start

:build_dev
cls
echo.
echo 🔄 Compilation des assets (dev mode)...
echo.
echo ⚠️  Appuyez sur Ctrl+C pour arrêter
echo.
npm run dev
pause
goto start

:reset_db
cls
echo.
echo ⚠️  ATTENTION: Cela va supprimer toutes les données!
echo.
set /p confirm="Êtes-vous sûr? (oui/non): "
if not "%confirm%"=="oui" goto start
echo.
echo 🗄️  Réinitialisation de la base de données...
echo.
php artisan migrate:fresh --seed
echo.
echo ✅ Base de données réinitialisée!
pause
goto start

:routes
cls
echo.
echo 📊 Liste des routes...
echo.
php artisan route:list
echo.
pause
goto start

:storage_link
cls
echo.
echo 🔗 Création du storage link...
echo.
php artisan storage:link
echo.
echo ✅ Storage link créé!
pause
goto start

:logs
cls
echo.
echo 📝 Dernières lignes des logs...
echo.
powershell -Command "Get-Content storage\logs\laravel.log -Tail 50"
echo.
pause
goto start

:optimize_all
cls
echo.
echo 🚀 Optimisation complète...
echo.
echo [1/3] Nettoyage des caches...
php artisan optimize:clear
echo.
echo [2/3] Compilation des assets...
call npm run build
echo.
echo [3/3] Vérification...
php verify-site.php
echo.
echo ✅ Optimisation terminée!
pause
goto start

:end
cls
echo.
echo 👋 Au revoir!
echo.
timeout /t 2 >nul
exit


