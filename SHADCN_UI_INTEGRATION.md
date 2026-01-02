# 🎨 Intégration de composants UI inspirés de shadcn/ui

Ce projet utilise des composants Blade + Tailwind CSS + Alpine.js inspirés du design de shadcn/ui.

## 📦 Composants disponibles

### Button (`<x-ui.button>`)

Un bouton avec plusieurs variantes et tailles.

**Utilisation :**

```blade
{{-- Variante par défaut --}}
<x-ui.button>Cliquez-moi</x-ui.button>

{{-- Variantes --}}
<x-ui.button variant="destructive">Supprimer</x-ui.button>
<x-ui.button variant="outline">Annuler</x-ui.button>
<x-ui.button variant="secondary">Secondaire</x-ui.button>
<x-ui.button variant="ghost">Ghost</x-ui.button>
<x-ui.button variant="link">Lien</x-ui.button>

{{-- Tailles --}}
<x-ui.button size="sm">Petit</x-ui.button>
<x-ui.button size="lg">Grand</x-ui.button>
<x-ui.button size="icon">
    <i class="fas fa-plus"></i>
</x-ui.button>

{{-- Avec Alpine.js --}}
<x-ui.button @click="open = true">Ouvrir</x-ui.button>

{{-- Avec attributs HTML --}}
<x-ui.button type="submit" class="w-full">Envoyer</x-ui.button>
```

**Variantes disponibles :**
- `default` : Style principal (primary color)
- `destructive` : Style de danger (rouge)
- `outline` : Bordure avec fond transparent
- `secondary` : Style secondaire (gris)
- `ghost` : Style transparent au hover
- `link` : Style de lien

**Tailles disponibles :**
- `default` : Taille normale
- `sm` : Petite taille
- `lg` : Grande taille
- `icon` : Carré pour les icônes

### Card (`<x-ui.card>`)

Un conteneur de carte avec header et content.

**Utilisation :**

```blade
<x-ui.card>
    <x-ui.card-header>
        <x-ui.card-title>Titre de la carte</x-ui.card-title>
        <p class="text-sm text-gray-500">Description</p>
    </x-ui.card-header>
    <x-ui.card-content>
        Contenu de la carte
    </x-ui.card-content>
</x-ui.card>
```

## 🚀 Comment ajouter de nouveaux composants

1. Créez un nouveau fichier dans `resources/views/components/ui/`
2. Utilisez les props Blade pour les variantes
3. Utilisez Tailwind CSS pour le styling
4. Ajoutez Alpine.js pour l'interactivité si nécessaire

**Exemple - Input :**

```blade
{{-- resources/views/components/ui/input.blade.php --}}
@props(['type' => 'text', 'placeholder' => ''])

<input 
    type="{{ $type }}"
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge(['class' => 'flex h-10 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium placeholder:text-gray-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50']) }}
/>
```

## 🎨 Personnalisation des couleurs

Les couleurs sont définies dans `tailwind.config.js`. Modifiez la section `colors` pour changer le thème :

```js
colors: {
    primary: {
        DEFAULT: '#211951',
        // ... autres nuances
    },
    // ...
}
```

## 📚 Ressources

- [shadcn/ui Documentation](https://ui.shadcn.com/)
- [Tailwind CSS Documentation](https://tailwindcss.com/)
- [Alpine.js Documentation](https://alpinejs.dev/)
- [Laravel Blade Components](https://laravel.com/docs/blade#components)

## 🔄 Migration progressive

Vous pouvez migrer progressivement vos composants existants :

1. Remplacez `<x-primary-button>` par `<x-ui.button>`
2. Créez de nouveaux composants inspirés de shadcn/ui
3. Utilisez les composants existants pour l'instant
4. Migrez au fur et à mesure

## ✅ Avantages de cette approche

- ✅ Pas de refonte complète nécessaire
- ✅ Compatible avec Blade + Alpine.js existant
- ✅ Utilise Tailwind CSS déjà installé
- ✅ Design moderne et cohérent
- ✅ Composants réutilisables
- ✅ Facile à personnaliser

