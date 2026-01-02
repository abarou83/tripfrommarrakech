@extends('admin.layout')

@section('title', 'Paramètres du Site')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                <i class="fas fa-palette mr-3 text-purple-600"></i>
                Personnalisation du Site
            </h1>
            <p class="text-gray-600 mt-2">Personnalisez les couleurs de votre site</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-8">
        @csrf

        <div class="border-2 border-gray-200 rounded-xl p-6 hover:border-purple-300 transition">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                {{-- Primary Color --}}
                <div>
                    <label class="block text-base font-bold text-gray-900 mb-2">
                        <i class="fas fa-circle mr-2" style="color: {{ $colors['primary_color']->value ?? '#9333ea' }}"></i>
                        Couleur Principale
                    </label>
                    <p class="text-xs text-gray-600 mb-3">Utilisée pour les boutons, liens et éléments principaux</p>
                    
                    <div class="flex items-center space-x-3">
                        <input type="color" 
                               name="primary_color" 
                               id="primary_color"
                               value="{{ $colors['primary_color']->value ?? '#9333ea' }}"
                               class="w-16 h-16 rounded-lg cursor-pointer border-2 border-gray-300 flex-shrink-0"
                               onchange="updatePreview('primary')">
                        <div class="flex-1">
                            <input type="text" 
                                   id="primary_color_text"
                                   value="{{ $colors['primary_color']->value ?? '#9333ea' }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono text-sm"
                                   readonly>
                            <p class="text-xs text-gray-500 mt-1">Code hexadécimal</p>
                        </div>
                    </div>
                    
                    {{-- Preview --}}
                    <div class="mt-3 p-3 rounded-lg" id="primary_preview" style="background-color: {{ $colors['primary_color']->value ?? '#9333ea' }}">
                        <p class="text-white font-semibold text-center text-sm">Aperçu</p>
                    </div>
                </div>

                {{-- Secondary Color --}}
                <div>
                    <label class="block text-base font-bold text-gray-900 mb-2">
                        <i class="fas fa-circle mr-2" style="color: {{ $colors['secondary_color']->value ?? '#ec4899' }}"></i>
                        Couleur Secondaire
                    </label>
                    <p class="text-xs text-gray-600 mb-3">Complémentaire à la couleur principale</p>
                    
                    <div class="flex items-center space-x-3">
                        <input type="color" 
                               name="secondary_color" 
                               id="secondary_color"
                               value="{{ $colors['secondary_color']->value ?? '#ec4899' }}"
                               class="w-16 h-16 rounded-lg cursor-pointer border-2 border-gray-300 flex-shrink-0"
                               onchange="updatePreview('secondary')">
                        <div class="flex-1">
                            <input type="text" 
                                   id="secondary_color_text"
                                   value="{{ $colors['secondary_color']->value ?? '#ec4899' }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono text-sm"
                                   readonly>
                            <p class="text-xs text-gray-500 mt-1">Code hexadécimal</p>
                        </div>
                    </div>
                    
                    <div class="mt-3 p-3 rounded-lg" id="secondary_preview" style="background-color: {{ $colors['secondary_color']->value ?? '#ec4899' }}">
                        <p class="text-white font-semibold text-center text-sm">Aperçu</p>
                    </div>
                </div>

                {{-- Accent Color --}}
                <div>
                    <label class="block text-base font-bold text-gray-900 mb-2">
                        <i class="fas fa-circle mr-2" style="color: {{ $colors['accent_color']->value ?? '#f97316' }}"></i>
                        Couleur d'Accent
                    </label>
                    <p class="text-xs text-gray-600 mb-3">Pour les éléments qui doivent ressortir</p>
                    
                    <div class="flex items-center space-x-3">
                        <input type="color" 
                               name="accent_color" 
                               id="accent_color"
                               value="{{ $colors['accent_color']->value ?? '#f97316' }}"
                               class="w-16 h-16 rounded-lg cursor-pointer border-2 border-gray-300 flex-shrink-0"
                               onchange="updatePreview('accent')">
                        <div class="flex-1">
                            <input type="text" 
                                   id="accent_color_text"
                                   value="{{ $colors['accent_color']->value ?? '#f97316' }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono text-sm"
                                   readonly>
                            <p class="text-xs text-gray-500 mt-1">Code hexadécimal</p>
                        </div>
                    </div>
                    
                    <div class="mt-3 p-3 rounded-lg" id="accent_preview" style="background-color: {{ $colors['accent_color']->value ?? '#f97316' }}">
                        <p class="text-white font-semibold text-center text-sm">Aperçu</p>
                    </div>
                </div>

                {{-- Success Color --}}
                <div>
                    <label class="block text-base font-bold text-gray-900 mb-2">
                        <i class="fas fa-circle mr-2" style="color: {{ $colors['success_color']->value ?? '#22c55e' }}"></i>
                        Couleur de Succès
                    </label>
                    <p class="text-xs text-gray-600 mb-3">Pour les confirmations et messages positifs</p>
                    
                    <div class="flex items-center space-x-3">
                        <input type="color" 
                               name="success_color" 
                               id="success_color"
                               value="{{ $colors['success_color']->value ?? '#22c55e' }}"
                               class="w-16 h-16 rounded-lg cursor-pointer border-2 border-gray-300 flex-shrink-0"
                               onchange="updatePreview('success')">
                        <div class="flex-1">
                            <input type="text" 
                                   id="success_color_text"
                                   value="{{ $colors['success_color']->value ?? '#22c55e' }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono text-sm"
                                   readonly>
                            <p class="text-xs text-gray-500 mt-1">Code hexadécimal</p>
                        </div>
                    </div>
                    
                    <div class="mt-3 p-3 rounded-lg" id="success_preview" style="background-color: {{ $colors['success_color']->value ?? '#22c55e' }}">
                        <p class="text-white font-semibold text-center text-sm">Aperçu</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Presets --}}
        <div class="mt-12 border-t-2 border-gray-200 pt-8">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-paint-roller mr-2 text-purple-600"></i>
                Schémas Pré-définis
            </h3>
            <p class="text-gray-600 mb-6">Appliquez rapidement un schéma de couleurs prédéfini</p>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <button type="button" onclick="applyPreset('default')" class="p-4 border-2 border-gray-300 rounded-lg hover:border-purple-500 transition">
                    <div class="flex space-x-1 mb-2">
                        <div class="w-6 h-6 rounded" style="background-color: #211951"></div>
                        <div class="w-6 h-6 rounded" style="background-color: #836FFF"></div>
                        <div class="w-6 h-6 rounded" style="background-color: #15F5BA"></div>
                    </div>
                    <p class="text-sm font-semibold">Défaut</p>
                </button>

                <button type="button" onclick="applyPreset('purple')" class="p-4 border-2 border-gray-300 rounded-lg hover:border-purple-500 transition">
                    <div class="flex space-x-1 mb-2">
                        <div class="w-6 h-6 rounded bg-purple-600"></div>
                        <div class="w-6 h-6 rounded bg-pink-500"></div>
                        <div class="w-6 h-6 rounded bg-orange-500"></div>
                    </div>
                    <p class="text-sm font-semibold">Violet</p>
                </button>
                
                <button type="button" onclick="applyPreset('blue')" class="p-4 border-2 border-gray-300 rounded-lg hover:border-blue-500 transition">
                    <div class="flex space-x-1 mb-2">
                        <div class="w-6 h-6 rounded bg-blue-600"></div>
                        <div class="w-6 h-6 rounded bg-cyan-500"></div>
                        <div class="w-6 h-6 rounded bg-indigo-500"></div>
                    </div>
                    <p class="text-sm font-semibold">Bleu Océan</p>
                </button>
                
                <button type="button" onclick="applyPreset('green')" class="p-4 border-2 border-gray-300 rounded-lg hover:border-green-500 transition">
                    <div class="flex space-x-1 mb-2">
                        <div class="w-6 h-6 rounded bg-green-600"></div>
                        <div class="w-6 h-6 rounded bg-emerald-500"></div>
                        <div class="w-6 h-6 rounded bg-teal-500"></div>
                    </div>
                    <p class="text-sm font-semibold">Vert Nature</p>
                </button>
                
                <button type="button" onclick="applyPreset('red')" class="p-4 border-2 border-gray-300 rounded-lg hover:border-red-500 transition">
                    <div class="flex space-x-1 mb-2">
                        <div class="w-6 h-6 rounded bg-red-600"></div>
                        <div class="w-6 h-6 rounded bg-rose-500"></div>
                        <div class="w-6 h-6 rounded bg-pink-500"></div>
                    </div>
                    <p class="text-sm font-semibold">Rouge Passion</p>
                </button>
            </div>
        </div>

        {{-- Logo Management --}}
        <div class="mt-12 border-t-2 border-gray-200 pt-8">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-image mr-2 text-purple-600"></i>
                Logo du Site
            </h3>
            <p class="text-gray-600 mb-6">Téléchargez un logo, un logo petit et un favicon personnalisés pour votre site</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Logo Block --}}
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-image mr-2 text-indigo-600"></i>
                        Logo
                    </h4>
                    @if($logo)
                        <div class="mb-4">
                            @php
                                $isSvg = strtolower(pathinfo($logo, PATHINFO_EXTENSION)) === 'svg';
                            @endphp
                            @if($isSvg)
                                <img src="{{ Storage::url($logo) }}" alt="Logo actuel" class="h-20 mx-auto" style="max-width: 200px;">
                            @else
                                <img src="{{ Storage::url($logo) }}" alt="Logo actuel" class="h-20 mx-auto">
                            @endif
                            <p class="text-sm text-gray-500 mt-2">Logo actuel</p>
                        </div>
                    @endif
                    
                    <label for="logo" class="cursor-pointer inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                        <i class="fas fa-upload mr-2"></i>
                        {{ $logo ? 'Remplacer le logo' : 'Choisir un logo' }}
                    </label>
                    <input type="file" name="logo" id="logo" accept="image/*,.svg" class="hidden" onchange="previewLogo(this)">
                    <p class="text-xs text-gray-500 mt-2">Formats: JPG, PNG, SVG, WEBP. Taille max: 2MB</p>
                </div>

                {{-- Favicon Block --}}
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-star mr-2 text-yellow-500"></i>
                        Favicon
                    </h4>
                    @if($favicon)
                        <div class="mb-4">
                            <img src="{{ Storage::url($favicon) }}" alt="Favicon actuel" class="h-16 w-16 mx-auto">
                            <p class="text-sm text-gray-500 mt-2">Favicon actuel</p>
                        </div>
                    @else
                        <div class="mb-4">
                            <div class="h-16 w-16 mx-auto bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-star text-gray-400 text-2xl"></i>
                            </div>
                            <p class="text-sm text-gray-500 mt-2">Aucun favicon</p>
                        </div>
                    @endif
                    
                    <label for="favicon" class="cursor-pointer inline-flex items-center px-6 py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition">
                        <i class="fas fa-upload mr-2"></i>
                        {{ $favicon ? 'Remplacer le favicon' : 'Choisir un favicon' }}
                    </label>
                    <input type="file" name="favicon" id="favicon" accept="image/*,.ico" class="hidden" onchange="previewFavicon(this)">
                    <p class="text-xs text-gray-500 mt-2">Formats: ICO, PNG, SVG. Taille recommandée: 32x32px. Taille max: 512KB</p>
                </div>

                {{-- Logo Petit Block --}}
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">
                        <i class="fas fa-compress mr-2 text-green-500"></i>
                        Logo Petit
                    </h4>
                    @php
                        $logoSmall = site_setting('logo_small_path');
                    @endphp
                    @if($logoSmall)
                        <div class="mb-4">
                            @php
                                $isSvgSmall = strtolower(pathinfo($logoSmall, PATHINFO_EXTENSION)) === 'svg';
                            @endphp
                            @if($isSvgSmall)
                                <img src="{{ Storage::url($logoSmall) }}" alt="Logo petit actuel" class="h-12 w-12 mx-auto" style="max-width: 100px;">
                            @else
                                <img src="{{ Storage::url($logoSmall) }}" alt="Logo petit actuel" class="h-12 w-12 mx-auto">
                            @endif
                            <p class="text-sm text-gray-500 mt-2">Logo petit actuel</p>
                        </div>
                    @else
                        <div class="mb-4">
                            <div class="h-12 w-12 mx-auto bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-compress text-gray-400 text-xl"></i>
                            </div>
                            <p class="text-sm text-gray-500 mt-2">Aucun logo petit</p>
                        </div>
                    @endif
                    
                    <label for="logo_small" class="cursor-pointer inline-flex items-center px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition">
                        <i class="fas fa-upload mr-2"></i>
                        {{ $logoSmall ? 'Remplacer le logo petit' : 'Choisir un logo petit' }}
                    </label>
                    <input type="file" name="logo_small" id="logo_small" accept="image/*,.svg" class="hidden" onchange="previewLogoSmall(this)">
                    <p class="text-xs text-gray-500 mt-2">Formats: JPG, PNG, SVG, WEBP. Taille recommandée: 40x40px. Taille max: 1MB</p>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="mt-8 flex items-center justify-end space-x-4">
            <button type="button" onclick="resetColors()" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-semibold">
                <i class="fas fa-undo mr-2"></i>
                Réinitialiser
            </button>
            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-purple-600 to-pink-500 text-white rounded-lg hover:from-purple-700 hover:to-pink-600 font-bold shadow-lg">
                <i class="fas fa-save mr-2"></i>
                Enregistrer les Paramètres
            </button>
        </div>
    </form>
</div>

<script>
    const presets = {
        default: {
            primary: '#211951',
            secondary: '#836FFF',
            accent: '#15F5BA',
            success: '#22c55e'
        },
        purple: {
            primary: '#9333ea',
            secondary: '#ec4899',
            accent: '#f97316',
            success: '#22c55e'
        },
        blue: {
            primary: '#2563eb',
            secondary: '#06b6d4',
            accent: '#6366f1',
            success: '#10b981'
        },
        green: {
            primary: '#059669',
            secondary: '#14b8a6',
            accent: '#0d9488',
            success: '#22c55e'
        },
        red: {
            primary: '#dc2626',
            secondary: '#f43f5e',
            accent: '#ec4899',
            success: '#22c55e'
        }
    };

    function updatePreview(type) {
        const colorInput = document.getElementById(type + '_color');
        const textInput = document.getElementById(type + '_color_text');
        const preview = document.getElementById(type + '_preview');
        
        textInput.value = colorInput.value;
        preview.style.backgroundColor = colorInput.value;
    }

    function applyPreset(preset) {
        const colors = presets[preset];
        
        document.getElementById('primary_color').value = colors.primary;
        document.getElementById('secondary_color').value = colors.secondary;
        document.getElementById('accent_color').value = colors.accent;
        document.getElementById('success_color').value = colors.success;
        
        updatePreview('primary');
        updatePreview('secondary');
        updatePreview('accent');
        updatePreview('success');
    }

    function resetColors() {
        applyPreset('purple');
    }

    function previewLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.querySelector('.logo-preview');
                if (!preview) {
                    const div = document.createElement('div');
                    div.className = 'logo-preview mb-4';
                    div.innerHTML = '<img src="' + e.target.result + '" alt="Aperçu" class="h-20 mx-auto"><p class="text-sm text-gray-500 mt-2">Aperçu</p>';
                    input.parentNode.insertBefore(div, input.nextSibling);
                } else {
                    preview.querySelector('img').src = e.target.result;
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewFavicon(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.querySelector('.favicon-preview');
                if (!preview) {
                    const div = document.createElement('div');
                    div.className = 'favicon-preview mb-4';
                    div.innerHTML = '<img src="' + e.target.result + '" alt="Aperçu favicon" class="h-16 w-16 mx-auto"><p class="text-sm text-gray-500 mt-2">Aperçu</p>';
                    input.parentNode.insertBefore(div, input.nextSibling);
                } else {
                    preview.querySelector('img').src = e.target.result;
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewLogoSmall(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.querySelector('.logo-small-preview');
                if (!preview) {
                    const div = document.createElement('div');
                    div.className = 'logo-small-preview mb-4';
                    div.innerHTML = '<img src="' + e.target.result + '" alt="Aperçu logo petit" class="h-12 w-12 mx-auto"><p class="text-sm text-gray-500 mt-2">Aperçu</p>';
                    input.parentNode.insertBefore(div, input.nextSibling);
                } else {
                    preview.querySelector('img').src = e.target.result;
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection

