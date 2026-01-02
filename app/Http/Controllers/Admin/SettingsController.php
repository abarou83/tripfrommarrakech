<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $colors = SiteSetting::where('group', 'colors')->get()->keyBy('key');
        $logo = site_setting('logo_path');
        $favicon = site_setting('favicon_path');
        $logoSmall = site_setting('logo_small_path');
        
        return view('admin.settings.index', compact('colors', 'logo', 'favicon', 'logoSmall'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'primary_color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'accent_color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'success_color' => 'required|regex:/^#[0-9A-Fa-f]{6}$/',
            'logo' => 'nullable|file|mimes:jpeg,jpg,png,svg,webp|max:2048',
            'logo_small' => 'nullable|file|mimes:jpeg,jpg,png,svg,webp|max:1024',
            'favicon' => 'nullable|file|mimes:ico,png,svg|max:512',
        ]);

        foreach ($validated as $key => $value) {
            if ($key === 'logo' || $key === 'logo_small' || $key === 'favicon') continue;
            SiteSetting::set($key, $value, 'colors');
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            SiteSetting::set('logo_path', $path, 'general');
        }

        // Handle logo small upload
        if ($request->hasFile('logo_small')) {
            $path = $request->file('logo_small')->store('logos', 'public');
            SiteSetting::set('logo_small_path', $path, 'general');
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $path = $request->file('favicon')->store('favicons', 'public');
            SiteSetting::set('favicon_path', $path, 'general');
        }

        // Clear cache
        SiteSetting::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Paramètres mis à jour avec succès !');
    }
}



