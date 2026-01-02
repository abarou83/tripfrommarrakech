@php
    use App\Helpers\LanguageHelper;
    $locales = LanguageHelper::getAvailableLocales();
    $currentLocale = app()->getLocale();
    $currentInfo = $locales[$currentLocale] ?? $locales['fr'];
    
    // Helper function to get flag SVG circle - Drapeaux parfaitement ronds sans bordure
    function getFlagCircleSvg($code) {
        $uniqueId = uniqid('flag-');
        $clipId = 'clip-' . $uniqueId;
        
        switch($code) {
            case 'fr':
                // Drapeau français (tricolore vertical) - Bleu, Blanc, Rouge
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="10.67" height="32" fill="#002654"/>
                        <rect x="10.67" y="0" width="10.67" height="32" fill="#FFFFFF"/>
                        <rect x="21.33" y="0" width="10.67" height="32" fill="#ED2939"/>
                    </g>
                </svg>';
                
            case 'en':
            case 'gb':
                // Drapeau UK (Union Jack) - Union Jack exact dans cercle parfait
                return '<svg width="28" height="28" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16" />
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <!-- Fond bleu -->
                        <rect width="32" height="32" fill="#012169" />
                        <!-- Diagonales blanches (derrière) -->
                        <path d="M0,0 L40,40" stroke="#FFFFFF" stroke-width="4" stroke-linecap="square" />
                        <path d="M32,0 L0,32" stroke="#FFFFFF" stroke-width="4" stroke-linecap="square" />
                        <!-- Diagonales rouges fines (derrière) -->
                        <path d="M0,0 L30,30" stroke="#C8102E" stroke-width="2" stroke-linecap="square" />
                        <path d="M32,0 L0,32" stroke="#C8102E" stroke-width="2" stroke-linecap="square" />
                        <!-- Croix blanche horizontale et verticale (réduite) -->
                        <rect x="0" y="13" width="32" height="8" fill="#FFFFFF" />
                        <rect x="12" y="0" width="8" height="32" fill="#FFFFFF" />
                        <!-- Croix rouge centrale horizontale et verticale (larges) -->
                        <rect x="0" y="14" width="32" height="6" fill="#C8102E" />
                        <rect x="13" y="0" width="6" height="32" fill="#C8102E" />
                    </g>
                </svg>';
                
            case 'ar':
                // Drapeau arabe (Palestine/Sahara) - Noir, Blanc, Rouge, Vert
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="32" height="8" fill="#000000"/>
                        <rect x="0" y="8" width="32" height="8" fill="#FFFFFF"/>
                        <rect x="0" y="16" width="32" height="8" fill="#CE1126"/>
                        <rect x="0" y="24" width="32" height="8" fill="#007A3D"/>
                    </g>
                </svg>';
                
            case 'es':
                // Drapeau espagnol - Rouge, Jaune, Rouge
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="32" height="10.67" fill="#AA151B"/>
                        <rect x="0" y="10.67" width="32" height="10.67" fill="#F1BF00"/>
                        <rect x="0" y="21.33" width="32" height="10.67" fill="#AA151B"/>
                    </g>
                </svg>';
                
            case 'de':
                // Drapeau allemand - Noir, Rouge, Jaune
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="32" height="10.67" fill="#000000"/>
                        <rect x="0" y="10.67" width="32" height="10.67" fill="#DD0000"/>
                        <rect x="0" y="21.33" width="32" height="10.67" fill="#FFCE00"/>
                    </g>
                </svg>';
                
            case 'it':
                // Drapeau italien - Vert, Blanc, Rouge
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="10.67" height="32" fill="#009246"/>
                        <rect x="10.67" y="0" width="10.67" height="32" fill="#FFFFFF"/>
                        <rect x="21.33" y="0" width="10.67" height="32" fill="#CE2B37"/>
                    </g>
                </svg>';
                
            case 'pt':
                // Drapeau portugais - Vert, Rouge avec cercle
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="13.33" height="32" fill="#006600"/>
                        <rect x="13.33" y="0" width="18.67" height="32" fill="#FF0000"/>
                        <circle cx="12" cy="16" r="5.5" fill="#FFFF00"/>
                        <circle cx="12" cy="16" r="4" fill="#006600"/>
                    </g>
                </svg>';
                
            case 'nl':
                // Drapeau néerlandais - Rouge, Blanc, Bleu
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="32" height="10.67" fill="#AE1C28"/>
                        <rect x="0" y="10.67" width="32" height="10.67" fill="#FFFFFF"/>
                        <rect x="0" y="21.33" width="32" height="10.67" fill="#21468B"/>
                    </g>
                </svg>';
                
            case 'be':
                // Drapeau belge - Noir, Jaune, Rouge
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="10.67" height="32" fill="#000000"/>
                        <rect x="10.67" y="0" width="10.67" height="32" fill="#FAE042"/>
                        <rect x="21.33" y="0" width="10.67" height="32" fill="#ED2939"/>
                    </g>
                </svg>';
                
            default:
                // Drapeau générique avec initiale du code langue
                $initial = strtoupper(substr($code, 0, 1));
                $colors = ['#0055A4', '#EF4135', '#009246', '#AA151B', '#012169', '#8B0000', '#006400'];
                $color = $colors[ord($initial) % count($colors)];
                return '<svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <clipPath id="' . $clipId . '">
                            <circle cx="16" cy="16" r="16"/>
                        </clipPath>
                    </defs>
                    <g clip-path="url(#' . $clipId . ')">
                        <rect x="0" y="0" width="32" height="32" fill="' . $color . '"/>
                        <text x="16" y="22" font-family="Arial, sans-serif" font-size="14" font-weight="bold" fill="white" text-anchor="middle" dominant-baseline="middle">' . htmlspecialchars($initial) . '</text>
                    </g>
                </svg>';
        }
    }
@endphp

<div class="relative inline-block text-left" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
    <div>
        <button type="button" 
                class="inline-flex items-center justify-center px-4 py-2.5 text-base font-semibold rounded-full text-gray-700 hover:text-primary hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-colors duration-200">
            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full overflow-hidden flex-shrink-0">
                {!! getFlagCircleSvg($currentLocale) !!}
            </span>
        </button>
    </div>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute right-0 z-10 w-56 mt-2 origin-top-right bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
         style="display: none;">
        <div class="py-1">
            @foreach($locales as $code => $info)
                <a href="{{ url()->current() }}?lang={{ $code }}" 
                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 {{ $currentLocale === $code ? 'bg-gray-50 font-semibold' : '' }}">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full overflow-hidden mr-3 flex-shrink-0">
                        {!! getFlagCircleSvg($code) !!}
                    </span>
                    <span>{{ $info['native'] }}</span>
                    @if($currentLocale === $code)
                        <svg class="w-4 h-4 ml-auto text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </a>
            @endforeach
        </div>
    </div>
</div>



