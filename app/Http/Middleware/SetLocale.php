<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifier si la langue est dans l'URL
        if ($request->has('lang')) {
            $locale = $request->get('lang');
            
            // Vérifier si la langue est active dans la base de données
            if (\App\Models\Language::isActive($locale)) {
                App::setLocale($locale);
                Session::put('locale', $locale);
            }
        }
        // Sinon, vérifier la session
        elseif (Session::has('locale')) {
            $sessionLocale = Session::get('locale');
            
            // Vérifier que la langue de session est toujours active
            if (\App\Models\Language::isActive($sessionLocale)) {
                App::setLocale($sessionLocale);
            } else {
                // Si la langue n'est plus active, utiliser la langue par défaut
                $defaultLang = \App\Models\Language::getDefault();
                if ($defaultLang) {
                    App::setLocale($defaultLang->code);
                    Session::put('locale', $defaultLang->code);
                }
            }
        }
        // Sinon, utiliser la langue par défaut
        else {
            $defaultLang = \App\Models\Language::getDefault();
            if ($defaultLang) {
                App::setLocale($defaultLang->code);
            } else {
                App::setLocale(config('app.locale'));
            }
        }

        return $next($request);
    }
}

