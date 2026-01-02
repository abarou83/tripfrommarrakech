# 🚀 Guide d'utilisation de Vite.js dans ce projet

Vite.js est **déjà installé et configuré** dans ce projet Laravel ! Voici comment l'utiliser.

## ✅ Configuration actuelle

### 📦 Packages installés
- `vite`: ^7.0.7 (bundler principal)
- `laravel-vite-plugin`: ^2.0.0 (plugin Laravel pour Vite)
- `@tailwindcss/vite`: ^4.0.0 (support Tailwind CSS)

### 📄 Fichiers de configuration

**vite.config.js** :
```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true, // Hot Module Replacement (HMR)
        }),
    ],
});
```

**package.json** scripts :
```json
{
    "scripts": {
        "build": "vite build",
        "dev": "vite"
    }
}
```

## 🎯 Utilisation dans les vues Blade

Le layout principal (`resources/views/layouts/app.blade.php`) utilise déjà Vite :

```blade
@vite(['resources/css/app.css', 'resources/js/app.js'])
```

Cette directive Laravel génère automatiquement les balises `<script>` et `<link>` nécessaires.

## 📝 Commandes disponibles

### Développement (avec HMR - Hot Module Replacement)
```bash
npm run dev
```
- Lance le serveur de développement Vite
- Active le Hot Module Replacement (rechargement automatique)
- Surveille les changements dans `resources/css/` et `resources/js/`

### Production (compilation pour déploiement)
```bash
npm run build
```
- Compile et optimise les assets
- Génère les fichiers dans `public/build/`
- Minifie et optimise le code
- Utilisez cette commande avant de déployer en production

## 📂 Structure des assets

```
resources/
├── css/
│   └── app.css          ← Styles Tailwind CSS
└── js/
    ├── app.js           ← Point d'entrée JavaScript
    └── bootstrap.js     ← Configuration axios

public/
└── build/               ← Assets compilés (généré par `npm run build`)
    ├── assets/
    │   ├── app-[hash].css
    │   └── app-[hash].js
    └── manifest.json    ← Manifeste des assets
```

## 🔧 Ajouter de nouveaux fichiers

### Ajouter un fichier CSS
1. Créez votre fichier dans `resources/css/` (ex: `custom.css`)
2. Importez-le dans `resources/css/app.css` :
   ```css
   @import './custom.css';
   ```

### Ajouter un fichier JavaScript
1. Créez votre fichier dans `resources/js/` (ex: `tour-show.js`)
2. Importez-le dans `resources/js/app.js` :
   ```js
   import './tour-show';
   ```

### Charger des fichiers spécifiques dans une vue
Si vous voulez charger un fichier spécifique dans une vue particulière :

```blade
{{-- Dans votre vue --}}
@push('styles')
    @vite(['resources/css/custom-page.css'])
@endpush

@push('scripts')
    @vite(['resources/js/custom-page.js'])
@endpush
```

## 🎨 Exemple : Extraire le JavaScript inline

Actuellement, vous avez du JavaScript inline dans `show.blade.php`. Voici comment l'extraire avec Vite :

### 1. Créer un fichier JavaScript
```js
// resources/js/tour-show.js
import Alpine from 'alpinejs';

document.addEventListener('alpine:init', () => {
    Alpine.data('tourBooking', () => ({
        // Votre code Alpine.js ici
    }));
});
```

### 2. Importer dans app.js
```js
// resources/js/app.js
import './bootstrap';
import './tour-show'; // Ajoutez cette ligne

import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();
```

### 3. Supprimer le JavaScript inline de la vue Blade
Remplacez le `<script>` inline par juste l'utilisation du composant Alpine.

## ⚡ Avantages de Vite

1. **Fast HMR** : Rechargement ultra-rapide pendant le développement
2. **Optimisation** : Code splitting et tree-shaking automatiques
3. **ES Modules** : Support natif des modules ES6+
4. **Performance** : Compilation ultra-rapide
5. **Integration Laravel** : Plugin officiel Laravel

## 🚨 Commandes combinées

Pour lancer Laravel + Vite en même temps, utilisez le script défini dans `composer.json` :

```bash
composer run dev
```

Ou manuellement :
```bash
# Terminal 1 : Laravel
php artisan serve

# Terminal 2 : Vite
npm run dev
```

## 📚 Ressources

- [Documentation Vite](https://vitejs.dev/)
- [Laravel Vite Plugin](https://laravel.com/docs/vite)
- [Tailwind CSS avec Vite](https://tailwindcss.com/docs/guides/vite)

## ✨ Bonnes pratiques

1. **Développement** : Toujours utiliser `npm run dev` pour le HMR
2. **Production** : Toujours exécuter `npm run build` avant de déployer
3. **Git** : Ajoutez `public/build/` et `node_modules/` au `.gitignore`
4. **Optimisation** : Utilisez les imports dynamiques pour le code splitting :
   ```js
   const module = await import('./heavy-module.js');
   ```

