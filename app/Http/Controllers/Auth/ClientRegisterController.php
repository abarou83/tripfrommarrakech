<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Http\RedirectResponse;

class ClientRegisterController extends Controller
{
    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:clients'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $client = Client::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
        ]);

        event(new Registered($client));

        Auth::guard('client')->login($client);

        // Rediriger vers le checkout si c'était l'intention
        if ($request->has('redirect_to_checkout') && $request->redirect_to_checkout === '1') {
            return redirect()->route('cart.checkout')
                ->with('success', 'Compte créé avec succès ! Vous pouvez maintenant finaliser votre commande.');
        }

        return redirect()->route('dashboard')
            ->with('success', 'Compte créé avec succès !');
    }
}

