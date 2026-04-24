<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
            'guest.admin' => \App\Http\Middleware\RedirectIfAdminAuthenticated::class,
            'auth.admin' => \App\Http\Middleware\AuthenticateAdmin::class,
        ]);
        
        // Ajouter les middlewares de groupe web (avec session)
        $middleware->appendToGroup('web', \App\Http\Middleware\SetLocale::class);
        // Assure que la session est démarrée avant SetCurrency
        $middleware->appendToGroup('web', \App\Http\Middleware\SetCurrency::class);
        // Mode maintenance - vérifier si le site est en maintenance
        $middleware->appendToGroup('web', \App\Http\Middleware\CheckMaintenanceMode::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
