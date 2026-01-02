# Architecture Multi-Auth : Admin / Client

## ✅ Problème résolu

L'application utilise maintenant une architecture multi-auth complète avec des guards séparés pour éviter tout conflit entre les sessions Admin et Client.

## 📋 Configuration

### 1. Guards configurés (`config/auth.php`)

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'admin' => [          // ✅ Guard séparé pour les admins
        'driver' => 'session',
        'provider' => 'users',
    ],
    'client' => [        // ✅ Guard séparé pour les clients
        'driver' => 'session',
        'provider' => 'clients',
    ],
],
```

### 2. Providers configurés

- **Admin** : Utilise le provider `users` → Table `users` → Model `App\Models\User`
- **Client** : Utilise le provider `clients` → Table `clients` → Model `App\Models\Client`

## 🔐 Authentification

### Admin (`/admin/login`)

**Controller** : `App\Http\Controllers\Admin\Auth\LoginController`

```php
// Utilise le guard 'admin'
Auth::guard('admin')->attempt($credentials, $remember)
Auth::guard('admin')->user()
Auth::guard('admin')->logout()
```

**Routes** :
- `GET /admin/login` → Formulaire de connexion
- `POST /admin/login` → Traitement de la connexion
- `POST /admin/logout` → Déconnexion (route: `admin.logout`)

**Middleware** : `auth:admin` + `admin`

### Client (Modal de connexion sur le site)

**Controller** : `App\Http\Controllers\Auth\ClientLoginController`

```php
// Utilise le guard 'client'
Auth::guard('client')->attempt($credentials, $remember)
Auth::guard('client')->user()
Auth::guard('client')->logout()
```

**Routes** :
- `POST /client/login` → Connexion client (route: `client.login`)
- `POST /client/logout` → Déconnexion client (route: `client.logout`)

**Middleware** : `auth:client`

## 🛡️ Middlewares

### EnsureUserIsAdmin

**Fichier** : `app/Http/Middleware/EnsureUserIsAdmin.php`

```php
// Vérifie spécifiquement le guard 'admin'
if (!auth('admin')->check()) {
    return redirect()->route('admin.login');
}

$user = auth('admin')->user();
if (!$user || !$user->isAdmin()) {
    auth('admin')->logout();
    abort(403, 'Accès refusé.');
}
```

## 📍 Routes

### Routes Admin

```php
// Routes protégées par auth:admin + middleware admin
Route::middleware(['auth:admin', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // ... autres routes admin
});
```

### Routes Client

```php
// Routes protégées par auth:client
Route::middleware(['auth:client'])->group(function () {
    Route::get('/dashboard', [BookingController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // ... autres routes client
});
```

## 🎨 Vues (Blade)

### Vérification dans les vues

**Navigation (`resources/views/layouts/navigation.blade.php`)** :

```php
@php
    $isAdmin = Auth::guard('admin')->check();
    $isClient = Auth::guard('client')->check();
    $currentUser = $isAdmin ? Auth::guard('admin')->user() : ($isClient ? Auth::guard('client')->user() : null);
@endphp
```

**Layout Admin (`resources/views/admin/layout.blade.php`)** :

```php
{{ auth('admin')->user()->name }}
```

**Formulaires de réservation** :

```php
{{ auth('client')->user()->name ?? '' }}
{{ auth('client')->user()->email ?? '' }}
```

## 🔄 Sessions séparées

Laravel gère automatiquement les sessions séparées pour chaque guard grâce à :
- Des identifiants de session différents dans la base de données
- Des cookies de session différents (basés sur le guard utilisé)

**Note** : Les sessions sont stockées dans la table `sessions` avec des identifiants uniques par guard.

## ✅ Bonnes pratiques appliquées

1. **Guards séparés** : `admin` et `client` sont complètement indépendants
2. **Providers séparés** : Tables et modèles différents (`users` vs `clients`)
3. **Middlewares spécifiques** : Vérification du guard approprié
4. **Routes protégées** : Utilisation de `auth:admin` et `auth:client`
5. **Vues adaptées** : Utilisation explicite des guards dans les vues

## 🚀 Utilisation

### Pour vérifier l'authentification Admin

```php
if (auth('admin')->check()) {
    $admin = auth('admin')->user();
}
```

### Pour vérifier l'authentification Client

```php
if (auth('client')->check()) {
    $client = auth('client')->user();
}
```

### Pour se connecter en tant qu'Admin

```php
Auth::guard('admin')->attempt($credentials, $remember);
```

### Pour se connecter en tant que Client

```php
Auth::guard('client')->attempt($credentials, $remember);
```

### Pour se déconnecter

```php
// Admin
Auth::guard('admin')->logout();

// Client
Auth::guard('client')->logout();
```

## 🔒 Sécurité

- ✅ Sessions complètement séparées
- ✅ Pas de conflit entre Admin et Client
- ✅ Vérification du rôle admin dans le middleware
- ✅ Régénération de session après connexion
- ✅ Invalidation de session après déconnexion

## 📝 Notes importantes

1. **Le guard `web`** reste disponible mais n'est plus utilisé pour l'authentification admin/client
2. **Les admins** doivent avoir `role = 'admin'` dans la table `users`
3. **Les clients** sont dans la table `clients` séparée
4. **Les routes admin** nécessitent les deux middlewares : `auth:admin` ET `admin`

## 🐛 Dépannage

Si vous rencontrez des problèmes :

1. Vérifiez que le guard est bien spécifié : `auth('admin')` ou `auth('client')`
2. Vérifiez que les routes utilisent les bons middlewares
3. Vérifiez que les vues utilisent les bons guards
4. Videz le cache : `php artisan config:clear` et `php artisan cache:clear`

