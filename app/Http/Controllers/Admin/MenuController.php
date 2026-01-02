<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::withCount('allItems as all_items_count')->orderBy('position')->get();
        return view('admin.menus.index', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::with('translations')->get();
        $pages = \App\Models\Page::with('translations')->active()->ordered()->get();
        $availableLocales = \App\Models\Language::active()->pluck('code')->toArray();
        $locales = \App\Helpers\LanguageHelper::getAvailableLocales();
        return view('admin.menus.create', compact('categories', 'pages', 'availableLocales', 'locales'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $activeLocales = \App\Models\Language::active()->pluck('code')->toArray();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:menus',
            'is_active' => 'boolean',
            'position' => 'nullable|integer|min:0',
            'items' => 'nullable|array',
            'items.*.link_type' => 'required_with:items|in:internal,external,category,page',
            'items.*.translations' => 'required_with:items|array|min:1',
            'items.*.translations.*.locale' => 'required|in:' . implode(',', $activeLocales),
            'items.*.translations.*.label' => 'required|string|max:255',
            'items.*.link_url' => 'nullable|string|max:500',
            'items.*.category_id' => 'nullable|exists:categories,id',
            'items.*.page_id' => 'nullable|exists:pages,id',
            'items.*.order' => 'nullable|integer|min:0',
            'items.*.is_active' => 'boolean',
            'items.*.icon' => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();
        try {
            $menu = Menu::create([
                'name' => $validated['name'],
                'slug' => $validated['slug'] ?? null,
                'is_active' => $request->has('is_active'),
                'position' => $validated['position'] ?? 0,
            ]);

            // Create menu items
            if (isset($validated['items']) && is_array($validated['items'])) {
                foreach ($validated['items'] as $index => $itemData) {
                    // Get the first translation label as default label
                    $defaultLabel = isset($itemData['translations'][0]['label']) 
                        ? $itemData['translations'][0]['label'] 
                        : 'Item';
                    
                    $menuItem = MenuItem::create([
                        'menu_id' => $menu->id,
                        'label' => $defaultLabel,
                        'link_type' => $itemData['link_type'],
                        'link_url' => $itemData['link_url'] ?? null,
                        'category_id' => $itemData['category_id'] ?? null,
                        'page_id' => $itemData['page_id'] ?? null,
                        'order' => $itemData['order'] ?? $index,
                        'is_active' => isset($itemData['is_active']),
                        'icon' => $itemData['icon'] ?? null,
                    ]);
                    
                    // Create menu item translations
                    if (isset($itemData['translations']) && is_array($itemData['translations'])) {
                        foreach ($itemData['translations'] as $translation) {
                            \App\Models\MenuItemTranslation::create([
                                'menu_item_id' => $menuItem->id,
                                'locale' => $translation['locale'],
                                'label' => $translation['label'],
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.menus.index')
                ->with('success', 'Menu créé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Erreur lors de la création: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = Menu::with(['allItems.category'])->findOrFail($id);
        return view('admin.menus.show', compact('menu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = Menu::with(['allItems.category', 'allItems.page', 'translations', 'allItems.translations'])->findOrFail($id);
        $categories = Category::with('translations')->get();
        $pages = \App\Models\Page::with('translations')->active()->ordered()->get();
        $availableLocales = \App\Models\Language::active()->pluck('code')->toArray();
        $locales = \App\Helpers\LanguageHelper::getAvailableLocales();
        return view('admin.menus.edit', compact('menu', 'categories', 'pages', 'availableLocales', 'locales'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $activeLocales = \App\Models\Language::active()->pluck('code')->toArray();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:menus,slug,' . $id,
            'is_active' => 'boolean',
            'position' => 'nullable|integer|min:0',
            'items' => 'nullable|array',
            'items.*.id' => 'nullable|exists:menu_items,id',
            'items.*.link_type' => 'required_with:items|in:internal,external,category,page',
            'items.*.link_url' => 'nullable|string|max:500',
            'items.*.category_id' => 'nullable|exists:categories,id',
            'items.*.page_id' => 'nullable|exists:pages,id',
            'items.*.order' => 'nullable|integer|min:0',
            'items.*.is_active' => 'boolean',
            'items.*.icon' => 'nullable|string|max:100',
            'items.*.translations' => 'required_with:items|array|min:1',
            'items.*.translations.*.locale' => 'required|in:' . implode(',', $activeLocales),
            'items.*.translations.*.label' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $menu->update([
                'name' => $validated['name'],
                'slug' => $validated['slug'] ?? $menu->slug,
                'is_active' => $request->has('is_active'),
                'position' => $validated['position'] ?? $menu->position,
            ]);

            // Get existing item IDs
            $existingItemIds = $menu->allItems->pluck('id')->toArray();
            $updatedItemIds = [];

            // Update or create menu items
            if (isset($validated['items']) && is_array($validated['items'])) {
                foreach ($validated['items'] as $index => $itemData) {
                    // Get the first translation label as default label
                    $defaultLabel = isset($itemData['translations'][0]['label']) 
                        ? $itemData['translations'][0]['label'] 
                        : 'Item';
                    
                    $menuItem = null;
                    if (isset($itemData['id']) && in_array($itemData['id'], $existingItemIds)) {
                        // Update existing item
                        $menuItem = MenuItem::find($itemData['id']);
                        $menuItem->update([
                            'label' => $defaultLabel,
                            'link_type' => $itemData['link_type'],
                            'link_url' => $itemData['link_url'] ?? null,
                            'category_id' => $itemData['category_id'] ?? null,
                            'page_id' => $itemData['page_id'] ?? null,
                            'order' => $itemData['order'] ?? $index,
                            'is_active' => isset($itemData['is_active']),
                            'icon' => $itemData['icon'] ?? null,
                        ]);
                        $updatedItemIds[] = $itemData['id'];
                    } else {
                        // Create new item
                        $menuItem = MenuItem::create([
                            'menu_id' => $menu->id,
                            'label' => $defaultLabel,
                            'link_type' => $itemData['link_type'],
                            'link_url' => $itemData['link_url'] ?? null,
                            'category_id' => $itemData['category_id'] ?? null,
                            'order' => $itemData['order'] ?? $index,
                            'is_active' => isset($itemData['is_active']),
                            'icon' => $itemData['icon'] ?? null,
                        ]);
                        $updatedItemIds[] = $menuItem->id;
                    }
                    
                    // Update or create menu item translations
                    if ($menuItem && isset($itemData['translations']) && is_array($itemData['translations'])) {
                        foreach ($itemData['translations'] as $translation) {
                            \App\Models\MenuItemTranslation::updateOrCreate(
                                [
                                    'menu_item_id' => $menuItem->id,
                                    'locale' => $translation['locale'],
                                ],
                                [
                                    'label' => $translation['label'],
                                ]
                            );
                        }
                    }
                }
            }

            // Delete items that were removed
            $itemsToDelete = array_diff($existingItemIds, $updatedItemIds);
            if (!empty($itemsToDelete)) {
                MenuItem::whereIn('id', $itemsToDelete)->delete();
            }

            DB::commit();

            return redirect()->route('admin.menus.index')
                ->with('success', 'Menu mis à jour avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu supprimé avec succès.');
    }

    /**
     * Toggle menu active status
     */
    public function toggleActive(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['is_active' => !$menu->is_active]);

        return back()->with('success', 'Statut du menu mis à jour.');
    }
}
