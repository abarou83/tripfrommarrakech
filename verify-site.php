<?php

/**
 * Script de vérification du site
 * Exécuter avec: php verify-site.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║          VÉRIFICATION DU SITE - TOURIFY                   ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
echo "\n";

$errors = 0;
$warnings = 0;
$success = 0;

// Test 1: Connexion Base de Données
echo "🔍 Test 1: Connexion Base de Données... ";
try {
    DB::connection()->getPdo();
    echo "✅ OK\n";
    $success++;
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    $errors++;
}

// Test 2: Table site_settings
echo "🔍 Test 2: Table site_settings... ";
try {
    $count = \App\Models\SiteSetting::count();
    if ($count >= 4) {
        echo "✅ OK ($count enregistrements)\n";
        $success++;
    } else {
        echo "⚠️  ATTENTION: Seulement $count enregistrements\n";
        $warnings++;
    }
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    $errors++;
}

// Test 3: Couleurs configurées
echo "🔍 Test 3: Couleurs configurées... ";
try {
    $primary = \App\Models\SiteSetting::get('primary_color');
    $secondary = \App\Models\SiteSetting::get('secondary_color');
    $accent = \App\Models\SiteSetting::get('accent_color');
    
    if ($primary && $secondary && $accent) {
        echo "✅ OK\n";
        echo "   Primary: $primary\n";
        echo "   Secondary: $secondary\n";
        echo "   Accent: $accent\n";
        $success++;
    } else {
        echo "⚠️  ATTENTION: Couleurs manquantes\n";
        $warnings++;
    }
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    $errors++;
}

// Test 4: Modèle Category avec images
echo "🔍 Test 4: Modèle Category avec relation images... ";
try {
    $category = \App\Models\Category::with('images')->first();
    if ($category && method_exists($category, 'images')) {
        echo "✅ OK\n";
        $success++;
    } else {
        echo "⚠️  ATTENTION: Pas de catégorie ou relation manquante\n";
        $warnings++;
    }
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    $errors++;
}

// Test 5: Tours disponibles
echo "🔍 Test 5: Tours disponibles... ";
try {
    $toursCount = \App\Models\Tour::count();
    if ($toursCount > 0) {
        echo "✅ OK ($toursCount tours)\n";
        $success++;
    } else {
        echo "⚠️  ATTENTION: Aucun tour dans la base\n";
        $warnings++;
    }
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    $errors++;
}

// Test 6: Catégories disponibles
echo "🔍 Test 6: Catégories disponibles... ";
try {
    $categoriesCount = \App\Models\Category::count();
    if ($categoriesCount > 0) {
        echo "✅ OK ($categoriesCount catégories)\n";
        $success++;
    } else {
        echo "⚠️  ATTENTION: Aucune catégorie dans la base\n";
        $warnings++;
    }
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    $errors++;
}

// Test 7: Fichiers assets compilés
echo "🔍 Test 7: Assets compilés (Vite)... ";
$manifestPath = public_path('build/manifest.json');
if (file_exists($manifestPath)) {
    echo "✅ OK\n";
    $success++;
} else {
    echo "⚠️  ATTENTION: Assets non compilés (exécuter 'npm run build')\n";
    $warnings++;
}

// Test 8: Helper functions
echo "🔍 Test 8: Helper functions... ";
try {
    $testColor = primary_color();
    if ($testColor) {
        echo "✅ OK (primary_color: $testColor)\n";
        $success++;
    } else {
        echo "⚠️  ATTENTION: Helper retourne null\n";
        $warnings++;
    }
} catch (\Exception $e) {
    echo "❌ ERREUR: " . $e->getMessage() . "\n";
    $errors++;
}

// Test 9: Storage link
echo "🔍 Test 9: Storage link... ";
$storageLinkPath = public_path('storage');
if (file_exists($storageLinkPath)) {
    echo "✅ OK\n";
    $success++;
} else {
    echo "⚠️  ATTENTION: Storage link manquant (exécuter 'php artisan storage:link')\n";
    $warnings++;
}

// Test 10: Vue home.blade.php
echo "🔍 Test 10: Vue home.blade.php... ";
$homePath = resource_path('views/frontend/home.blade.php');
if (file_exists($homePath)) {
    echo "✅ OK\n";
    $success++;
} else {
    echo "❌ ERREUR: Fichier manquant\n";
    $errors++;
}

// Résumé
echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║                      RÉSUMÉ                                ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "✅ Succès:        $success tests\n";
echo "⚠️  Avertissements: $warnings tests\n";
echo "❌ Erreurs:       $errors tests\n";
echo "\n";

if ($errors === 0 && $warnings === 0) {
    echo "🎉 PARFAIT ! Votre site est 100% opérationnel !\n";
    echo "\n";
    echo "🚀 Vous pouvez maintenant:\n";
    echo "   1. Visiter http://localhost/\n";
    echo "   2. Ajouter du contenu via /admin\n";
    echo "   3. Personnaliser les couleurs via /admin/settings\n";
    echo "\n";
} elseif ($errors === 0) {
    echo "✅ BIEN ! Votre site fonctionne avec quelques avertissements mineurs.\n";
    echo "\n";
} else {
    echo "❌ ATTENTION ! Des erreurs ont été détectées.\n";
    echo "   Veuillez corriger les erreurs ci-dessus.\n";
    echo "\n";
}

echo "════════════════════════════════════════════════════════════\n";
echo "\n";


