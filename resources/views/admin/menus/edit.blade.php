@extends('admin.layout')

@section('title', 'Modifier un Menu')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.menus.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-800 font-semibold">
            <i class="fas fa-arrow-left mr-2"></i> Retour aux menus
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-8 max-w-6xl">
        <div class="mb-8 pb-6 border-b border-gray-200">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Modifier le Menu</h1>
            <p class="text-gray-600">Modifiez les informations et les items de votre menu de navigation</p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                <div class="flex items-start">
                    <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-3"></i>
                    <div class="flex-1">
                        <h4 class="text-sm font-semibold text-red-800 mb-2">Erreurs de validation</h4>
                        <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.menus.update', $menu) }}" id="menu-form">
            @csrf
            @method('PUT')
            
            <!-- Section 1: Informations de Base -->
            <div class="mb-8 bg-gray-50 rounded-lg p-6 border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-bold mr-3">1</span>
                    Informations de Base
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Position <span class="text-gray-400 font-normal">(Ordre d'affichage)</span>
                        </label>
                        <input type="number" name="position" value="{{ old('position', $menu->position) }}" 
                               class="w-full border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary"
                               min="0" placeholder="0">
                        <p class="text-xs text-gray-500 mt-1">Les menus avec une position plus basse apparaissent en premier</p>
                        @error('position')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-end">
                        <label class="flex items-center p-4 bg-white rounded-lg border border-gray-200 w-full cursor-pointer hover:bg-gray-50 transition">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $menu->is_active) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-primary focus:ring-primary w-5 h-5">
                            <div class="ml-3">
                                <span class="text-sm font-semibold text-gray-700 block">Menu Actif</span>
                                <span class="text-xs text-gray-500">Afficher ce menu dans la navigation</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Section 2: Nom du Menu -->
            <div class="mb-8 bg-gray-50 rounded-lg p-6 border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-bold mr-3">2</span>
                    Nom du Menu
                </h2>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nom du Menu <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name', $menu->name) }}"
                           class="w-full border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary" 
                           required
                           placeholder="Ex: Menu Principal">
                    <p class="text-xs text-gray-500 mt-1">Ce nom est utilisé uniquement dans l'administration</p>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Section 3: Items du Menu (Multilingues) -->
            <div class="mb-8 bg-gray-50 rounded-lg border border-gray-200 p-6">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center">
                        <span class="w-8 h-8 rounded-full bg-primary text-white flex items-center justify-center text-sm font-bold mr-3">3</span>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900">Items du Menu</h2>
                            <p class="text-sm text-gray-500 mt-1">Gérez les liens de navigation (multilingues)</p>
                        </div>
                    </div>
                    <button type="button" onclick="addMenuItem()" 
                            class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold shadow-md hover:shadow-lg transition-all">
                        <i class="fas fa-plus mr-2"></i> Ajouter un Item
                    </button>
                </div>

                <div id="menu-items-container" class="space-y-4">
                    @foreach($menu->allItems->sortBy('order') as $index => $item)
                        <div class="menu-item bg-white border-2 border-gray-200 rounded-lg hover:border-primary/50 transition-all" data-index="{{ $index }}" x-data="{ isOpen: false }">
                            <div class="flex justify-between items-center p-4 border-b border-gray-200">
                                <div class="flex items-center space-x-3 flex-1">
                                    <div class="drag-handle cursor-move text-gray-400 hover:text-gray-600 transition-colors" title="Glisser pour réorganiser">
                                        <i class="fas fa-grip-vertical"></i>
                                    </div>
                                    <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-primary/10 text-primary font-bold order-badge">
                                        {{ $item->order ?? ($index + 1) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900">Item #{{ $index + 1 }}</h4>
                                        @if($item->getDisplayLabel())
                                            <p class="text-xs text-gray-500 flex items-center mt-1">
                                                <i class="fas fa-language mr-1"></i> {{ $item->getDisplayLabel() }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="flex-1 cursor-pointer" @click="isOpen = !isOpen">
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button type="button" 
                                            class="text-gray-400 hover:text-gray-600 transition-colors"
                                            @click.stop="isOpen = !isOpen">
                                        <i class="fas" :class="isOpen ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                    </button>
                                    <button type="button" onclick="removeMenuItem({{ $index }})" 
                                            class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-colors"
                                            @click.stop>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div x-show="isOpen" x-transition class="p-6">
                                <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item->id }}">
                                
                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Type de Lien <span class="text-red-500">*</span>
                                    </label>
                                    <select name="items[{{ $index }}][link_type]" 
                                            class="w-full border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary link-type-select" 
                                            onchange="updateLinkFields({{ $index }})" required>
                                        <option value="internal" {{ $item->link_type === 'internal' ? 'selected' : '' }}>Lien Interne</option>
                                        <option value="external" {{ $item->link_type === 'external' ? 'selected' : '' }}>Lien Externe</option>
                                        <option value="category" {{ $item->link_type === 'category' ? 'selected' : '' }}>Catégorie</option>
                                        <option value="page" {{ $item->link_type === 'page' ? 'selected' : '' }}>Page</option>
                                    </select>
                                </div>
                                
                                <div x-data="{ activeItemTab{{ $index }}: '{{ $availableLocales[0] ?? 'fr' }}' }" class="border border-gray-200 rounded-lg bg-white">
                                    <div class="border-b border-gray-200 p-3 bg-gray-50 rounded-t-lg">
                                        <label class="block text-xs font-semibold text-gray-600 mb-2">Label Multilingue <span class="text-red-500">*</span></label>
                                        <div class="flex space-x-1">
                                            @foreach($availableLocales as $localeIndex => $locale)
                                                @php
                                                    $localeInfo = $locales[$locale] ?? ['name' => $locale, 'flag' => '🌍', 'native' => $locale];
                                                    $itemTranslation = $item->translations->where('locale', $locale)->first();
                                                @endphp
                                                <button 
                                                    type="button"
                                                    @click="activeItemTab{{ $index }} = '{{ $locale }}'"
                                                    :class="activeItemTab{{ $index }} === '{{ $locale }}' ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-100'"
                                                    class="px-3 py-1.5 rounded-md text-xs font-semibold transition-colors border border-gray-200">
                                                    <span class="fi fi-{{ \App\Helpers\LanguageHelper::getCountryCode($locale) }} fis mr-1" style="font-size: 1rem;"></span>
                                                    <span>{{ strtoupper($locale) }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="p-3">
                                        @foreach($availableLocales as $localeIndex => $locale)
                                            @php
                                                $itemTranslation = $item->translations->where('locale', $locale)->first();
                                            @endphp
                                            <div x-show="activeItemTab{{ $index }} === '{{ $locale }}'" x-transition>
                                                <input type="hidden" name="items[{{ $index }}][translations][{{ $localeIndex }}][locale]" value="{{ $locale }}">
                                                <input type="text" 
                                                       name="items[{{ $index }}][translations][{{ $localeIndex }}][label]" 
                                                       value="{{ old("items.$index.translations.$localeIndex.label", $itemTranslation->label ?? '') }}"
                                                       class="w-full border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary focus:border-primary item-translation-input" 
                                                       data-item-index="{{ $index }}"
                                                       data-locale="{{ $locale }}"
                                                       placeholder="Label en {{ $locale }}">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="link-fields mb-4" id="link-fields-{{ $index }}">
                                <div class="internal-external-fields" style="display: {{ $item->link_type === 'category' || $item->link_type === 'page' ? 'none' : 'block' }};">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        URL <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="items[{{ $index }}][link_url]" 
                                           value="{{ old("items.$index.link_url", $item->link_url) }}" 
                                           class="w-full border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary"
                                           placeholder="/tours ou https://example.com">
                                </div>
                                
                                <div class="category-field" style="display: {{ $item->link_type === 'category' ? 'block' : 'none' }};">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Catégorie <span class="text-red-500">*</span>
                                    </label>
                                    <select name="items[{{ $index }}][category_id]" 
                                            class="w-full border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary">
                                        <option value="">Sélectionner une catégorie</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ $item->category_id == $category->id ? 'selected' : '' }}>
                                                {{ translate_model($category, 'name') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="page-field" style="display: {{ $item->link_type === 'page' ? 'block' : 'none' }};">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Page <span class="text-red-500">*</span>
                                    </label>
                                    <select name="items[{{ $index }}][page_id]" 
                                            class="w-full border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary">
                                        <option value="">Sélectionner une page</option>
                                        @foreach($pages as $page)
                                            <option value="{{ $page->id }}" {{ $item->page_id == $page->id ? 'selected' : '' }}>
                                                {{ translate_model($page, 'title') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Ordre d'affichage
                                    </label>
                                    <input type="number" name="items[{{ $index }}][order]" 
                                           value="{{ old("items.$index.order", $item->order ?? $index) }}" 
                                           class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary focus:border-primary" 
                                           min="0">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Icône (Font Awesome)
                                    </label>
                                    <input type="text" name="items[{{ $index }}][icon]" 
                                           value="{{ old("items.$index.icon", $item->icon) }}" 
                                           class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary focus:border-primary"
                                           placeholder="fas fa-home">
                                    <p class="text-xs text-gray-500 mt-1">Ex: fas fa-home, fas fa-map</p>
                                </div>
                                
                                <div class="flex items-end">
                                    <label class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200 w-full cursor-pointer hover:bg-gray-100 transition">
                                        <input type="checkbox" name="items[{{ $index }}][is_active]" value="1" 
                                               {{ old("items.$index.is_active", $item->is_active) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-primary focus:ring-primary w-5 h-5">
                                        <span class="ml-3 text-sm font-semibold text-gray-700">Item Actif</span>
                                    </label>
                                </div>
                            </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($menu->allItems->count() === 0)
                    <div id="no-items-message" class="text-center py-12 bg-white rounded-lg border-2 border-dashed border-gray-300">
                        <i class="fas fa-list text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600 font-medium mb-2">Aucun item ajouté</p>
                        <p class="text-sm text-gray-500">Cliquez sur "Ajouter un Item" pour commencer</p>
                    </div>
                @endif
                
                <p class="text-xs text-gray-500 mt-2 text-center">
                    <i class="fas fa-info-circle mr-1"></i> Glissez-déposez les items pour réorganiser leur ordre
                </p>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <a href="{{ route('admin.menus.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold transition">
                    <i class="fas fa-times mr-2"></i> Annuler
                </a>
                <button type="submit" 
                        class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 font-bold shadow-lg hover:shadow-xl transition-all">
                    <i class="fas fa-save mr-2"></i> Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>

    <!-- SortableJS for drag and drop -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    
    <script>
        let itemIndex = {{ $menu->allItems->count() }};
        const availableLocales = @json($availableLocales);
        const locales = @json($locales);
        const categories = @json($categories->map(function($cat) {
            return ['id' => $cat->id, 'name' => translate_model($cat, 'name')];
        })->values()->all());
        const pages = @json($pages->map(function($page) {
            return ['id' => $page->id, 'name' => translate_model($page, 'title')];
        })->values()->all());
        
        // Initialize SortableJS
        let sortableInstance = null;
        
        function initSortable() {
            const container = document.getElementById('menu-items-container');
            if (container && typeof Sortable !== 'undefined') {
                sortableInstance = new Sortable(container, {
                    handle: '.drag-handle',
                    animation: 150,
                    ghostClass: 'opacity-50',
                    onEnd: function(evt) {
                        updateItemOrders();
                    }
                });
            }
        }
        
        function updateItemOrders() {
            const container = document.getElementById('menu-items-container');
            const items = container.querySelectorAll('.menu-item');
            items.forEach((item, index) => {
                const orderInput = item.querySelector('input[name*="[order]"]');
                if (orderInput) {
                    orderInput.value = index;
                }
                // Update the order badge
                const orderBadge = item.querySelector('.order-badge');
                if (orderBadge) {
                    orderBadge.textContent = index + 1;
                }
            });
        }

        function generateItemTranslationsHTML(index) {
            if (!availableLocales || !Array.isArray(availableLocales) || availableLocales.length === 0) {
                return '';
            }
            
            const defaultLocale = availableLocales[0] || 'fr';
            let html = '<div x-data="{ activeItemTab' + index + ': \'' + defaultLocale + '\' }" class="border border-gray-200 rounded-lg bg-white mt-4">';
            html += '<div class="border-b border-gray-200 p-3 bg-gray-50 rounded-t-lg">';
            html += '<label class="block text-xs font-semibold text-gray-600 mb-2">Label Multilingue <span class="text-red-500">*</span></label>';
            html += '<div class="flex space-x-1">';
            
            // Helper function to convert language code to country code
            function getCountryCode(langCode) {
                const mapping = {
                    'fr': 'fr', 'en': 'gb', 'es': 'es', 'de': 'de', 'it': 'it',
                    'pt': 'pt', 'nl': 'nl', 'ar': 'sa', 'be': 'be', 'pl': 'pl',
                    'ru': 'ru', 'zh': 'cn', 'ja': 'jp', 'ko': 'kr', 'tr': 'tr',
                    'hi': 'in', 'th': 'th', 'vi': 'vn'
                };
                return mapping[langCode.toLowerCase()] || langCode.toLowerCase();
            }
            
            availableLocales.forEach((locale) => {
                const localeInfo = (locales && locales[locale]) ? locales[locale] : {flag: '🌍', native: locale};
                const countryCode = getCountryCode(locale);
                html += '<button type="button" @click="activeItemTab' + index + ' = \'' + locale + '\'" ';
                html += ':class="activeItemTab' + index + ' === \'' + locale + '\' ? \'bg-primary text-white\' : \'bg-white text-gray-600 hover:bg-gray-100\'" ';
                html += 'class="px-3 py-1.5 rounded-md text-xs font-semibold transition-colors border border-gray-200">';
                html += '<span class="fi fi-' + countryCode + ' fis mr-1" style="font-size: 1rem;"></span>';
                html += '<span>' + locale.toUpperCase() + '</span></button>';
            });
            
            html += '</div></div><div class="p-3">';
            
            availableLocales.forEach((locale, localeIndex) => {
                html += '<div x-show="activeItemTab' + index + ' === \'' + locale + '\'" x-transition>';
                html += '<input type="hidden" name="items[' + index + '][translations][' + localeIndex + '][locale]" value="' + locale + '">';
                html += '<input type="text" name="items[' + index + '][translations][' + localeIndex + '][label]" ';
                html += 'class="w-full border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary focus:border-primary item-translation-input" ';
                html += 'data-item-index="' + index + '" data-locale="' + locale + '" ';
                html += 'placeholder="Label en ' + locale + '">';
                html += '</div>';
            });
            
            html += '</div></div>';
            return html;
        }

        function addMenuItem(itemData = null) {
            const container = document.getElementById('menu-items-container');
            const noItemsMsg = document.getElementById('no-items-message');
            if (!container) return;
            
            if (noItemsMsg) noItemsMsg.style.display = 'none';
            
            const index = itemIndex++;
            
            let categoriesOptions = '<option value="">Sélectionner une catégorie</option>';
            if (categories && Array.isArray(categories)) {
                categories.forEach(cat => {
                    categoriesOptions += '<option value="' + cat.id + '" ' + (itemData?.category_id == cat.id ? 'selected' : '') + '>' + cat.name + '</option>';
                });
            }
            
            let pagesOptions = '<option value="">Sélectionner une page</option>';
            if (pages && Array.isArray(pages)) {
                pages.forEach(page => {
                    pagesOptions += '<option value="' + page.id + '" ' + (itemData?.page_id == page.id ? 'selected' : '') + '>' + page.name + '</option>';
                });
            }
            
            const itemHtml = `
                <div class="menu-item bg-white border-2 border-gray-200 rounded-lg hover:border-primary/50 transition-all" data-index="${index}" x-data="{ isOpen: true }">
                    <div class="flex justify-between items-center p-4 border-b border-gray-200">
                        <div class="flex items-center space-x-3 flex-1">
                            <div class="drag-handle cursor-move text-gray-400 hover:text-gray-600 transition-colors" title="Glisser pour réorganiser">
                                <i class="fas fa-grip-vertical"></i>
                            </div>
                            <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-primary/10 text-primary font-bold order-badge">
                                ${itemData?.order ?? index + 1}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Item #${index + 1}</h4>
                                <p class="text-xs text-gray-500 flex items-center mt-1">
                                    <i class="fas fa-language mr-1"></i> Multilingue
                                </p>
                            </div>
                            <div class="flex-1 cursor-pointer" @click="isOpen = !isOpen">
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button type="button" 
                                    class="text-gray-400 hover:text-gray-600 transition-colors"
                                    @click.stop="isOpen = !isOpen">
                                <i class="fas" :class="isOpen ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </button>
                            <button type="button" onclick="removeMenuItem(${index})" 
                                    class="text-red-600 hover:text-red-800 hover:bg-red-50 p-2 rounded-lg transition-colors"
                                    @click.stop>
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div x-show="isOpen" x-collapse class="p-6">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Type de Lien <span class="text-red-500">*</span>
                            </label>
                            <select name="items[${index}][link_type]" 
                                    class="w-full border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary link-type-select" 
                                    onchange="updateLinkFields(${index})" required>
                                <option value="internal" ${itemData?.link_type === 'internal' ? 'selected' : ''}>Lien Interne</option>
                                <option value="external" ${itemData?.link_type === 'external' ? 'selected' : ''}>Lien Externe</option>
                                <option value="category" ${itemData?.link_type === 'category' ? 'selected' : ''}>Catégorie</option>
                                <option value="page" ${itemData?.link_type === 'page' ? 'selected' : ''}>Page</option>
                            </select>
                        </div>
                        
                        <div>
                            ${generateItemTranslationsHTML(index)}
                        </div>
                    </div>

                    <div class="link-fields mb-4" id="link-fields-${index}">
                        <div class="internal-external-fields" style="display: ${itemData?.link_type === 'category' || itemData?.link_type === 'page' ? 'none' : 'block'};">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                URL <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="items[${index}][link_url]" 
                                   value="${itemData?.link_url || ''}" 
                                   class="w-full border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary"
                                   placeholder="/tours ou https://example.com">
                        </div>
                        
                        <div class="category-field" style="display: ${itemData?.link_type === 'category' ? 'block' : 'none'};">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Catégorie <span class="text-red-500">*</span>
                            </label>
                            <select name="items[${index}][category_id]" 
                                    class="w-full border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary">
                                ${categoriesOptions}
                            </select>
                        </div>
                        
                        <div class="page-field" style="display: ${itemData?.link_type === 'page' ? 'block' : 'none'};">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Page <span class="text-red-500">*</span>
                            </label>
                            <select name="items[${index}][page_id]" 
                                    class="w-full border-gray-300 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-primary focus:border-primary">
                                ${pagesOptions}
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t border-gray-200">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Ordre d'affichage
                            </label>
                            <input type="number" name="items[${index}][order]" 
                                   value="${itemData?.order ?? index}" 
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary focus:border-primary" 
                                   min="0">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Icône (Font Awesome)
                            </label>
                            <input type="text" name="items[${index}][icon]" 
                                   value="${itemData?.icon || ''}" 
                                   class="w-full border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-primary focus:border-primary"
                                   placeholder="fas fa-home">
                            <p class="text-xs text-gray-500 mt-1">Ex: fas fa-home, fas fa-map</p>
                        </div>
                        
                        <div class="flex items-end">
                            <label class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200 w-full cursor-pointer hover:bg-gray-100 transition">
                                <input type="checkbox" name="items[${index}][is_active]" value="1" 
                                       ${itemData?.is_active !== false ? 'checked' : ''}
                                       class="rounded border-gray-300 text-primary focus:ring-primary w-5 h-5">
                                <span class="ml-3 text-sm font-semibold text-gray-700">Item Actif</span>
                            </label>
                        </div>
                    </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', itemHtml);
            
            // Réinitialiser Alpine.js
            if (window.Alpine) {
                const newItem = container.querySelector(`.menu-item[data-index="${index}"]`);
                if (newItem) {
                    Alpine.initTree(newItem);
                }
            }
            
            // Réinitialiser SortableJS
            if (sortableInstance) {
                sortableInstance.destroy();
            }
            initSortable();
            updateItemOrders();
        }

        function removeMenuItem(index) {
            const item = document.querySelector(`.menu-item[data-index="${index}"]`);
            if (item && confirm('Êtes-vous sûr de vouloir supprimer cet item ?')) {
                item.remove();
                
                // Afficher le message si plus d'items
                const container = document.getElementById('menu-items-container');
                const noItemsMsg = document.getElementById('no-items-message');
                if (container && noItemsMsg && container.children.length === 0) {
                    noItemsMsg.style.display = 'block';
                }
                
                // Mettre à jour les ordres
                updateItemOrders();
            }
        }
        
        // Initialize SortableJS on page load
        document.addEventListener('DOMContentLoaded', function() {
            initSortable();
        });

        function updateLinkFields(index) {
            const select = document.querySelector(`.menu-item[data-index="${index}"] .link-type-select`);
            const item = document.querySelector(`.menu-item[data-index="${index}"]`);
            const internalFields = item.querySelector('.internal-external-fields');
            const categoryField = item.querySelector('.category-field');
            const pageField = item.querySelector('.page-field');
            
            // Hide all fields first
            internalFields.style.display = 'none';
            categoryField.style.display = 'none';
            pageField.style.display = 'none';
            
            // Remove required from all
            const urlInput = item.querySelector('input[name*="[link_url]"]');
            const categorySelect = item.querySelector('select[name*="[category_id]"]');
            const pageSelect = item.querySelector('select[name*="[page_id]"]');
            
            if (urlInput) urlInput.removeAttribute('required');
            if (categorySelect) categorySelect.removeAttribute('required');
            if (pageSelect) pageSelect.removeAttribute('required');
            
            // Show and set required based on link type
            if (select.value === 'category') {
                categoryField.style.display = 'block';
                if (categorySelect) categorySelect.setAttribute('required', 'required');
            } else if (select.value === 'page') {
                pageField.style.display = 'block';
                if (pageSelect) pageSelect.setAttribute('required', 'required');
            } else {
                internalFields.style.display = 'block';
                if (urlInput) urlInput.setAttribute('required', 'required');
            }
        }

        // Validation du formulaire
        document.getElementById('menu-form').addEventListener('submit', function(e) {
            let isValid = true;
            const errors = [];

            // Vérifier le nom du menu
            const menuNameInput = document.querySelector('input[name="name"]');
            if (!menuNameInput || !menuNameInput.value.trim()) {
                isValid = false;
                errors.push('Le nom du menu est requis.');
            }

            // Vérifier les items
            const container = document.getElementById('menu-items-container');
            if (!container || container.children.length === 0) {
                isValid = false;
                errors.push('Veuillez ajouter au moins un item au menu.');
            } else {
                // Vérifier les traductions de chaque item
                const itemTranslationInputs = document.querySelectorAll('.item-translation-input');
                itemTranslationInputs.forEach(input => {
                    if (!input.value.trim()) {
                        isValid = false;
                        const itemIndex = input.getAttribute('data-item-index');
                        const locale = input.getAttribute('data-locale');
                        errors.push(`Le label de l'item #${parseInt(itemIndex) + 1} en ${locale.toUpperCase()} est requis.`);
                    }
                });

                // Vérifier les champs requis de chaque item
                container.querySelectorAll('.menu-item').forEach((item, itemIndex) => {
                    const linkType = item.querySelector('.link-type-select').value;
                    const linkUrl = item.querySelector('input[name*="[link_url]"]');
                    const categoryId = item.querySelector('select[name*="[category_id]"]');
                    
                    if (linkType === 'category') {
                        if (!categoryId || !categoryId.value) {
                            isValid = false;
                            errors.push(`L'item #${itemIndex + 1} : Veuillez sélectionner une catégorie.`);
                        }
                    } else {
                        if (!linkUrl || !linkUrl.value.trim()) {
                            isValid = false;
                            errors.push(`L'item #${itemIndex + 1} : L'URL est requise.`);
                        }
                    }
                });
            }

            if (!isValid) {
                e.preventDefault();
                let errorMessage = 'Veuillez corriger les erreurs suivantes :\n\n';
                errors.forEach((error, index) => {
                    errorMessage += `${index + 1}. ${error}\n`;
                });
                alert(errorMessage);
                return false;
            }
        });
    </script>
@endsection
