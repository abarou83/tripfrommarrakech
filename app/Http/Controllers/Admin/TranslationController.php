<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\Category;
use App\Models\TourTranslation;
use App\Models\CategoryTranslation;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    /**
     * Gérer les traductions d'un tour
     */
    public function editTour(Tour $tour)
    {
        $tour->load('translations');
        $availableLocales = \App\Models\Language::active()->pluck('code')->toArray();
        
        return view('admin.translations.tour', compact('tour', 'availableLocales'));
    }

    /**
     * Sauvegarder les traductions d'un tour
     */
    public function updateTour(Request $request, Tour $tour)
    {
        $activeLocales = \App\Models\Language::active()->pluck('code')->toArray();
        
        $validated = $request->validate([
            'translations.*.locale' => 'required|in:' . implode(',', $activeLocales),
            'translations.*.title' => 'required|string|max:255',
            'translations.*.description' => 'required|string',
            'translations.*.itinerary' => 'nullable|string',
            'translations.*.location' => 'nullable|string|max:255',
            'translations.*.duration' => 'nullable|string|max:255',
            'translations.*.meta_title' => 'nullable|string|max:255',
            'translations.*.meta_description' => 'nullable|string',
            'translations.*.meta_keywords' => 'nullable|string|max:255',
            'translations.*.focus_keyword' => 'nullable|string|max:100',
            'translations.*.canonical_url' => 'nullable|url|max:255',
            'translations.*.og_image' => 'nullable|url|max:255',
        ]);

        foreach ($validated['translations'] as $translation) {
            TourTranslation::updateOrCreate(
                [
                    'tour_id' => $tour->id,
                    'locale' => $translation['locale'],
                ],
                $translation
            );
        }

        return redirect()->route('admin.tours.index')
            ->with('success', 'Traductions mises à jour avec succès.');
    }

    /**
     * Gérer les traductions d'une catégorie
     */
    public function editCategory(Category $category)
    {
        $category->load('translations');
        $availableLocales = \App\Models\Language::active()->pluck('code')->toArray();
        
        return view('admin.translations.category', compact('category', 'availableLocales'));
    }

    /**
     * Sauvegarder les traductions d'une catégorie
     */
    public function updateCategory(Request $request, Category $category)
    {
        $activeLocales = \App\Models\Language::active()->pluck('code')->toArray();
        
        $validated = $request->validate([
            'translations.*.locale' => 'required|in:' . implode(',', $activeLocales),
            'translations.*.name' => 'required|string|max:255',
            'translations.*.meta_title' => 'nullable|string|max:255',
            'translations.*.meta_description' => 'nullable|string',
            'translations.*.meta_keywords' => 'nullable|string|max:255',
            'translations.*.focus_keyword' => 'nullable|string|max:100',
            'translations.*.canonical_url' => 'nullable|url|max:255',
            'translations.*.og_image' => 'nullable|url|max:255',
        ]);

        foreach ($validated['translations'] as $translation) {
            CategoryTranslation::updateOrCreate(
                [
                    'category_id' => $category->id,
                    'locale' => $translation['locale'],
                ],
                $translation
            );
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Traductions mises à jour avec succès.');
    }
}

