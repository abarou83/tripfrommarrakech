<x-app-layout>
    @push('styles')
    <style>
        /* CSS personnalisé pour les couleurs et la typographie */
        .text-primary { color: {{ primary_color() }}; }
        .bg-primary-light { background-color: {{ primary_color() }}20; }
        .bg-primary { background-color: {{ primary_color() }}; }
        .border-primary { border-color: {{ primary_color() }}; }
        .text-light-gray { color: #6b7280; }
        
        /* Hide scrollbar for thumbnails */
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        
        /* Smooth transitions for gallery */
        .gallery-thumb {
            transition: all 0.3s ease;
        }
        
        /* Thumbnails vertical scroll on mobile */
        @media (max-width: 768px) {
            .scrollbar-hide {
                max-height: 100px;
            }
        }
        
        /* Reviews Carousel Container */
        .reviewsCarousel-container {
            position: relative;
            padding: 0;
            overflow: visible !important;
        }
        
        /* Force overflow visible on swiper but hide slides overflow */
        .reviewsCarousel-container .swiper {
            overflow: hidden !important;
        }
        
        .reviewsCarousel-container .swiper-wrapper {
            overflow: visible !important;
        }
        
        /* Ensure swiper-horizontal doesn't overlap arrows */
        .reviewsCarousel-container .swiper-horizontal {
            overflow: hidden !important;
            position: relative;
            z-index: 1;
        }
        
        /* Hide overflow of slides */
        .reviewsCarousel-container .swiper-slide {
            overflow: hidden;
        }
        
        /* Reviews Carousel Navigation Arrows - Style like image */
        .reviewsCarousel-container .swiper-button-next,
        .reviewsCarousel-container .swiper-button-prev {
            color: #4b5563;
            background: white;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            margin-top: 0;
            z-index: 30 !important;
            transition: all 0.3s ease;
            position: absolute !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
        }
        .reviewsCarousel-container .swiper-button-next:after,
        .reviewsCarousel-container .swiper-button-prev:after {
            font-size: 16px;
            font-weight: 600;
        }
        .reviewsCarousel-container .swiper-button-next:hover,
        .reviewsCarousel-container .swiper-button-prev:hover {
            background: #f9fafb;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .reviewsCarousel-container .swiper-button-next {
            right: -22px;
        }
        .reviewsCarousel-container .swiper-button-prev {
            left: -22px;
        }
        @media (max-width: 768px) {
            .reviewsCarousel-container .swiper-button-next,
            .reviewsCarousel-container .swiper-button-prev {
                width: 36px;
                height: 36px;
            }
            .reviewsCarousel-container .swiper-button-next:after,
            .reviewsCarousel-container .swiper-button-prev:after {
                font-size: 12px;
            }
            .reviewsCarousel-container .swiper-button-next {
                right: -18px;
            }
            .reviewsCarousel-container .swiper-button-prev {
                left: -18px;
            }
        }

        .google-tour-reviews-wrap .swiper-button-next,
        .google-tour-reviews-wrap .swiper-button-prev {
            color: #4b5563;
            background: white;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .google-tour-reviews-wrap .swiper-button-next:after,
        .google-tour-reviews-wrap .swiper-button-prev:after {
            font-size: 18px;
        }
        .google-tour-reviews-wrap .swiper-button-next {
            right: -22px;
        }
        .google-tour-reviews-wrap .swiper-button-prev {
            left: -22px;
        }
        
        /* Ensure section allows overflow */
        #reviews {
            overflow: visible !important;
        }
        
        /* Review Card Styles - Force border and rounded corners */
        .review-card {
            border: 1px solid #e5e7eb !important;
            border-radius: 12px !important;
            position: relative;
            z-index: 1;
        }
        
        /* Force shadow visibility - alternative method */
        .reviewsCarousel-container .swiper-slide .review-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            pointer-events: none;
            z-index: -1;
        }
        
        /* Uniform size for all review cards */
        .reviewsCarousel-container .swiper-slide {
            height: auto;
            display: flex;
        }
        
        .review-card {
            height: 180px;
            display: flex;
            flex-direction: column;
            width: 100%;
            overflow: hidden;
        }
        
        /* Gallery Lightbox Styles */
        [x-cloak] {
            display: none !important;
        }
    </style>
    @endpush

    @php
        // Récupérer uniquement les avis approuvés
        $tourGooglePlaceData = $tourGooglePlaceData ?? null;
        $tourGoogleReviewsRequested = $tourGoogleReviewsRequested ?? false;
        $tourGoogleReviewsList = is_array($tourGooglePlaceData) ? ($tourGooglePlaceData['reviews'] ?? []) : [];
        $tourGoogleSummary = is_array($tourGooglePlaceData) ? ($tourGooglePlaceData['review_summary'] ?? null) : null;

        $reviews = $tour->reviews()->approved()->with('user')->latest()->get();
        $avgRating = $reviews->count() > 0 ? $reviews->avg('rating') : 0;
        $reviewCount = $reviews->count();
        $fullStars = floor($avgRating);
        $hasHalfStar = ($avgRating - $fullStars) >= 0.5;

        $headerAvgRating = (float) $avgRating;
        $headerReviewCount = (int) $reviewCount;
        $headerFullStars = (int) $fullStars;
        $headerHasHalfStar = $hasHalfStar;
        if (is_array($tourGooglePlaceData) && ($tourGooglePlaceData['rating'] ?? null) !== null) {
            $headerAvgRating = (float) $tourGooglePlaceData['rating'];
            $headerReviewCount = (int) ($tourGooglePlaceData['user_rating_count'] ?? 0);
            $headerFullStars = (int) floor($headerAvgRating);
            $headerHasHalfStar = ($headerAvgRating - $headerFullStars) >= 0.5;
        }
        $showTourHeaderRating = ($tourGoogleReviewsRequested && is_array($tourGooglePlaceData) && ($tourGooglePlaceData['rating'] ?? null) !== null)
            || $reviewCount > 0;
        
        // Obtenir les images du tour
        $allImages = $tour->images->sortByDesc('is_primary');
        $mainImage = $tour->primaryImage ?? $allImages->first();
        $otherImages = $allImages->where('id', '!=', $mainImage?->id)->take(4);
        $tourImages = collect([$mainImage])->merge($otherImages)->filter();
        
        // Obtenir tous les tarifs actifs
        $allPricings = $tour->getActivePricings();
        
        // Obtenir le tarif pour 2 participants par défaut (ou le tarif par défaut)
        $defaultParticipants = 2;
        $pricingForDefault = $tour->getPricingForParticipants($defaultParticipants) ?? $defaultPricing;
        
        // Obtenir le prix minimum (pour l'affichage initial avec 2 participants)
        $originalPrice = null;
        if ($pricingForDefault && !$pricingForDefault->requiresConsultation()) {
            $originalPrice = (float)$pricingForDefault->price_min;
        } elseif ($defaultPricing && !$defaultPricing->requiresConsultation()) {
            $originalPrice = (float)$defaultPricing->price_min;
        } else {
            $originalPrice = $tour->price ? (float)$tour->price : 79.00;
        }
        
        $originalPriceConverted = $originalPrice ? \App\Helpers\CurrencyHelper::convert($originalPrice) : null;
        $formattedOriginalPrice = $originalPriceConverted ? \App\Helpers\CurrencyHelper::format($originalPriceConverted) : __('On request');
        
        // Calculer le prix avec promotion si active
        $finalPrice = $originalPriceConverted;
        $formattedPrice = $formattedOriginalPrice;
        $hasPromo = false;
        $savings = 0;
        $formattedSavings = '';
        
        if($activePromotion && $originalPrice) {
            $discountedPrice = (float)$activePromotion->calculateDiscountedPrice($originalPrice);
            $discountedPriceConverted = \App\Helpers\CurrencyHelper::convert($discountedPrice);
            $finalPrice = $discountedPriceConverted;
            $formattedPrice = \App\Helpers\CurrencyHelper::format($discountedPriceConverted);
            $savings = $originalPriceConverted - $discountedPriceConverted;
            $formattedSavings = \App\Helpers\CurrencyHelper::format($savings);
            $hasPromo = true;
        }
        
        // Préparer les données des tarifs pour JavaScript
        $pricingData = [];
        foreach ($allPricings as $pricing) {
            $basePrice = $pricing->price_min ? (float)$pricing->price_min : null;
            $finalPrice = null;
            $originalPriceForTier = null;
            
            if ($basePrice) {
                $originalPriceForTier = $basePrice;
                // Calculer le prix avec promotion si active
                if ($activePromotion) {
                    $finalPrice = (float)$activePromotion->calculateDiscountedPrice($basePrice);
                } else {
                    $finalPrice = $basePrice;
                }
                // Convertir le prix
                $finalPrice = \App\Helpers\CurrencyHelper::convert($finalPrice);
                $originalPriceForTier = \App\Helpers\CurrencyHelper::convert($originalPriceForTier);
            }
            
            // Calculer les prix enfants et bébés
            $childPrice = null;
            $infantPrice = null;
            if ($basePrice) {
                $childPrice = $pricing->getChildPrice();
                $infantPrice = $pricing->getInfantPrice();
                
                // Appliquer la promotion si active
                if ($activePromotion) {
                    $childPrice = (float)$activePromotion->calculateDiscountedPrice($childPrice);
                    if ($infantPrice > 0) {
                        $infantPrice = (float)$activePromotion->calculateDiscountedPrice($infantPrice);
                    }
                }
                
                // Convertir les prix
                $childPrice = \App\Helpers\CurrencyHelper::convert($childPrice);
                $infantPrice = \App\Helpers\CurrencyHelper::convert($infantPrice);
            }
            
            // Pour le pricing private, inclure les tiers de prix
            $privatePriceTiers = [];
            if ($pricing->pricing_mode === 'private') {
                // Charger les privatePrices si pas déjà chargé
                if (!$pricing->relationLoaded('privatePrices')) {
                    $pricing->load('privatePrices');
                }
                
                foreach ($pricing->privatePrices as $tier) {
                    $tierPrice = (float)$tier->price;
                    // Appliquer la promotion si active
                    if ($activePromotion) {
                        $tierPrice = (float)$activePromotion->calculateDiscountedPrice($tierPrice);
                    }
                    // Convertir le prix
                    $tierPrice = \App\Helpers\CurrencyHelper::convert($tierPrice);
                    
                    $privatePriceTiers[] = [
                        'min_people' => $tier->min_people,
                        'max_people' => $tier->max_people,
                        'price' => $tierPrice,
                    ];
                }
            }
            
            $pricingTranslation = $pricing->translate();
            $pricingData[] = [
                'id' => $pricing->id,
                'title' => $pricingTranslation ? $pricingTranslation->title : $pricing->title,
                'pricing_mode' => $pricing->pricing_mode,
                'season' => $pricing->season,
                'min_participants' => $pricing->min_participants,
                'max_participants' => $pricing->max_participants ?? 999,
                'price' => $finalPrice, // Prix adulte (ou prix minimum pour private)
                'child_price' => $childPrice,
                'infant_price' => $infantPrice,
                'child_discount_percentage' => $pricing->child_discount_percentage,
                'original_price' => $originalPriceForTier,
                'requires_consultation' => $pricing->requiresConsultation(),
                'label' => $pricing->participants_label,
                'name' => $pricing->name,
                'description' => $pricing->description,
                'private_price_tiers' => $privatePriceTiers, // Tiers de prix pour private pricing
            ];
        }
        
        // Grouper les tarifs par mode pour l'affichage
        $groupPricings = collect($pricingData)->where('pricing_mode', 'group')->values();
        $privatePricings = collect($pricingData)->where('pricing_mode', 'private')->values();
        
        // Parser l'itinéraire avec format titre|texte ou titre - texte
        $itinerary = translate_model($tour, 'itinerary');
        $itineraryItems = collect();
        if (!empty($itinerary)) {
            $lines = preg_split("/\r\n|\r|\n/", $itinerary);
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;
                
                // Format: Titre|Description ou Titre - Description
                if (strpos($line, '|') !== false) {
                    [$title, $text] = explode('|', $line, 2);
                    $itineraryItems->push([
                        'title' => trim($title),
                        'text' => trim($text)
                    ]);
                } elseif (strpos($line, ' - ') !== false) {
                    [$title, $text] = explode(' - ', $line, 2);
                    $itineraryItems->push([
                        'title' => trim($title),
                        'text' => trim($text)
                    ]);
                } else {
                    // Si pas de séparateur, utiliser la ligne comme titre uniquement
                    $itineraryItems->push([
                        'title' => $line,
                        'text' => ''
                    ]);
                }
            }
        }
    @endphp

    <div class="min-h-screen pb-20 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
            <!-- Header Section -->
            <header class="mb-10">
                <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-4 leading-tight">
                    {{ translate_model($tour, 'title') }}
                </h1>
                
                <!-- Ratings, Badges and Meta Information -->
                <div class="flex flex-wrap items-center gap-4 mb-6">
                    @if($showTourHeaderRating)
                    <div class="flex items-center gap-2">
                        <span class="text-xl" style="color: #fbbf24;">
                            @for($i = 1; $i <= $headerFullStars; $i++)
                                <i class="fas fa-star"></i>
                            @endfor
                            @if($headerHasHalfStar)
                                <i class="fas fa-star-half-alt"></i>
                            @endif
                            @for($i = $headerFullStars + ($headerHasHalfStar ? 1 : 0) + 1; $i <= 5; $i++)
                                <i class="far fa-star text-gray-300"></i>
                            @endfor
                        </span>
                        <span class="text-base font-semibold text-gray-900">
                            {{ number_format($headerAvgRating, 1) }}
                        </span>
                        <span class="text-sm text-gray-600">
                            ({{ $headerReviewCount }} {{ __('reviews') }}{{ $headerReviewCount > 1 ? 's' : '' }})
                        </span>
                    </div>
                    
                    @if($headerAvgRating >= 4.5)
                        <span class="px-3 py-1.5 rounded-full font-semibold text-xs uppercase text-white shadow-sm"
                              style="background-color: #10b981;">
                            {{ __('Recommended') }}
                        </span>
                    @endif
                    @endif
                    
                    @if($activePromotion)
                        <span class="px-3 py-1.5 rounded-full font-semibold text-xs uppercase text-white shadow-sm"
                              style="background-color: #ef4444;">
                            {{ __('Active Promotion') }}
                        </span>
                    @endif
                    
                    <!-- Meta Information aligned with ratings -->
                    <div class="flex flex-wrap items-center gap-2 text-sm sm:text-base text-gray-600">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt" style="color: {{ primary_color() }};"></i>
                            <span>{{ translate_model($tour, 'location') }}</span>
                        </div>
                        <span class="hidden sm:inline">•</span>
                        <div class="flex items-center gap-2">
                            <i class="far fa-clock" style="color: {{ primary_color() }};"></i>
                            <span>{{ translate_model($tour, 'duration') }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <div class="flex flex-col lg:flex-row gap-10">
                <div class="lg:w-2/3">
                    {{-- Gallery with Collage Layout (like photo design) --}}
                    @if($tourImages->count() > 0)
                    <div x-data="{
                        images: [
                            @foreach($tourImages as $img)
                                {
                                    path: '{{ Storage::url($img->path) }}',
                                    alt: '{{ $img->alt ?? translate_model($tour, 'title') }}'
                                }{{ !$loop->last ? ',' : '' }}
                            @endforeach
                        ],
                        allImages: [
                            @foreach($allImages as $img)
                                {
                                    path: '{{ Storage::url($img->path) }}',
                                    alt: '{{ $img->alt ?? translate_model($tour, 'title') }}'
                                }{{ !$loop->last ? ',' : '' }}
                            @endforeach
                        ],
                        galleryOpen: false,
                        currentGalleryIndex: 0,
                        selectMainImage(index) {
                            // Si on clique sur l'image principale, ne rien faire
                            if (index === 0) return;
                            
                            // Échanger l'image sélectionnée avec l'image principale
                            const selected = this.images[index];
                            const currentMain = this.images[0];
                            
                            // Si on clique sur une image de droite (index 1 ou 2), simplement échanger
                            if (index === 1 || index === 2) {
                                this.images[0] = selected;
                                this.images[index] = currentMain;
                            } else {
                                // Si on clique sur une image hors des 3 premières, remplacer la principale
                                this.images[0] = selected;
                                if (!this.images[1] || !this.images[2]) {
                                    // Remplacer une des positions vides
                                    this.images[1] = this.images[1] || currentMain;
                                    this.images[2] = this.images[2] || currentMain;
                                } else {
                                    // Remplacer la première de droite
                                    this.images[1] = currentMain;
                                }
                            }
                        },
                        openGallery(index = 0) {
                            if (this.allImages.length === 0) {
                                return;
                            }
                            this.currentGalleryIndex = index >= this.allImages.length ? 0 : index;
                            this.galleryOpen = true;
                            document.body.style.overflow = 'hidden';
                        },
                        closeGallery() {
                            this.galleryOpen = false;
                            document.body.style.overflow = '';
                        },
                        nextImage() {
                            if (this.currentGalleryIndex < this.allImages.length - 1) {
                                this.currentGalleryIndex++;
                            }
                        },
                        prevImage() {
                            if (this.currentGalleryIndex > 0) {
                                this.currentGalleryIndex--;
                            }
                        }
                    }" 
                    class="mb-8">
                        {{-- Collage Layout: Grande image à gauche, 2 petites à droite --}}
                        <div class="flex flex-col lg:flex-row gap-4">
                            {{-- Grande Image Principale (Gauche) - 2/3 de la largeur ou 100% si une seule image --}}
                            <div class="{{ $tourImages->count() > 1 ? 'lg:w-2/3' : 'w-full' }} relative group bg-white rounded-xl overflow-hidden shadow-lg cursor-pointer"
                                 @click="openGallery(0)">
                                <div class="relative w-full h-[300px] md:h-[350px] lg:h-[400px] overflow-hidden">
                                    <img 
                                        :src="images[0].path" 
                                        :alt="images[0].alt"
                                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                    />
                                    <!-- Zoom Overlay -->
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center">
                                        <div class="opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 text-gray-800 p-3 rounded-full shadow-lg">
                                            <i class="fas fa-expand text-xl"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($tourImages->count() > 1)
                            {{-- Deux Petites Images Empilées (Droite) - 1/3 de la largeur --}}
                            <div class="lg:w-1/3 flex flex-col gap-4 h-[300px] md:h-[350px] lg:h-[400px]">
                                @if($tourImages->count() > 1)
                                <!-- Première petite image (en haut) -->
                                <div class="flex-1 relative group bg-white rounded-xl overflow-hidden shadow-lg cursor-pointer"
                                     @click="selectMainImage(1)"
                                     x-show="images.length > 1">
                                    <div class="relative w-full h-full overflow-hidden">
                                        <img 
                                            :src="images[1]?.path" 
                                            :alt="images[1]?.alt"
                                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        />
                                        <!-- Hover Overlay -->
                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center">
                                            <div class="opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 text-gray-800 px-4 py-2 rounded-lg shadow-lg text-sm font-semibold">
                                                <i class="fas fa-exchange-alt mr-2"></i>{{ __('View fullscreen') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @if($tourImages->count() > 2)
                                <!-- Deuxième petite image (en bas) -->
                                <div class="flex-1 relative group bg-white rounded-xl overflow-hidden shadow-lg cursor-pointer"
                                     @click="openGallery(2)"
                                     x-show="images.length > 2">
                                    <div class="relative w-full h-full overflow-hidden">
                                        <img 
                                            :src="images[2]?.path" 
                                            :alt="images[2]?.alt"
                                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        />
                                        <!-- Overlay avec "Voir plus" -->
                                        <div class="absolute inset-0 bg-black/20 flex flex-col items-center justify-center">
                                            <div class="text-center">
                                                <div class="bg-white/95 rounded-full w-16 h-16 flex items-center justify-center mb-3 shadow-lg">
                                                    <i class="fas fa-play text-gray-800 text-xl"></i>
                                                </div>
                                                <div class="text-white font-semibold text-lg drop-shadow-lg">{{ __('View more') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @elseif($tourImages->count() === 2)
                                {{-- Si seulement 2 images, afficher "Voir plus" directement sur la 2ème image --}}
                                <div class="flex-1 relative group bg-white rounded-xl overflow-hidden shadow-lg cursor-pointer"
                                     @click="openGallery(1)">
                                    <div class="relative w-full h-full overflow-hidden">
                                        <img 
                                            :src="images[1]?.path" 
                                            :alt="images[1]?.alt"
                                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        />
                                        <div class="absolute inset-0 bg-black/20 flex flex-col items-center justify-center">
                                            <div class="text-center">
                                                <div class="bg-white/95 rounded-full w-16 h-16 flex items-center justify-center mb-3 shadow-lg">
                                                    <i class="fas fa-play text-gray-800 text-xl"></i>
                                                </div>
                                                <div class="text-white font-semibold text-lg drop-shadow-lg">{{ __('View more') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endif
                        </div>
                        
                        {{-- Miniatures supplémentaires si plus de 3 images --}}
                        {{-- Bloc "Autres images" supprimé --}}
                        
                        {{-- Gallery Lightbox Modal --}}
                        <template x-if="galleryOpen">
                            <div @keydown.escape.window="closeGallery()"
                                 @click.self="closeGallery()"
                                 class="fixed inset-0 bg-black/90 flex items-center justify-center"
                                 style="z-index: 99999 !important;"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0">
                                <div class="relative w-full h-full flex items-center justify-center p-4">
                                    {{-- Close Button --}}
                                    <button @click="closeGallery()" 
                                            class="absolute top-4 right-4 text-white hover:text-gray-300 z-10 bg-black/50 rounded-full p-3 transition-all">
                                        <i class="fas fa-times text-2xl"></i>
                                    </button>
                                    
                                    {{-- Previous Button --}}
                                    <button @click="prevImage()" 
                                            x-show="currentGalleryIndex > 0"
                                            class="absolute left-4 text-white hover:text-gray-300 z-10 bg-black/50 rounded-full p-4 transition-all">
                                        <i class="fas fa-chevron-left text-2xl"></i>
                                    </button>
                                    
                                    {{-- Next Button --}}
                                    <button @click="nextImage()" 
                                            x-show="currentGalleryIndex < allImages.length - 1"
                                            class="absolute right-4 text-white hover:text-gray-300 z-10 bg-black/50 rounded-full p-4 transition-all">
                                        <i class="fas fa-chevron-right text-2xl"></i>
                                    </button>
                                    
                                    {{-- Main Image --}}
                                    <template x-if="allImages && allImages.length > 0 && allImages[currentGalleryIndex]">
                                        <div class="max-w-7xl max-h-full flex items-center justify-center">
                                            <img x-bind:src="allImages[currentGalleryIndex].path" 
                                                 x-bind:alt="allImages[currentGalleryIndex].alt || 'Image'"
                                                 class="max-w-full max-h-[90vh] object-contain rounded-lg">
                                        </div>
                                    </template>
                                    
                                    {{-- No Images Message --}}
                                    <template x-if="!allImages || allImages.length === 0">
                                        <div class="text-white text-center">
                                            <p>{{ __('No images available') }}</p>
                                        </div>
                                    </template>
                                    
                                    {{-- Image Counter --}}
                                    <div x-show="allImages && allImages.length > 1" class="absolute bottom-4 left-1/2 transform -translate-x-1/2 text-white bg-black/50 px-4 py-2 rounded-full">
                                        <span x-text="(currentGalleryIndex || 0) + 1"></span> / <span x-text="allImages ? allImages.length : 0"></span>
                                    </div>
                                    
                                    {{-- Thumbnails Strip --}}
                                    <div x-show="allImages && allImages.length > 1" class="absolute bottom-20 left-1/2 transform -translate-x-1/2 flex gap-2 max-w-4xl overflow-x-auto px-4 pb-2">
                                        <template x-for="(img, index) in allImages" :key="index">
                                            <button @click="currentGalleryIndex = index"
                                                    :class="currentGalleryIndex === index ? 'ring-2 ring-white' : 'opacity-60 hover:opacity-100'"
                                                    class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden transition-all">
                                                <img x-bind:src="img.path" 
                                                     x-bind:alt="img.alt || 'Thumbnail'"
                                                     class="w-full h-full object-cover">
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    @endif

                    <!-- Avis Google (API Places — même fiche que la home) -->
                    @if($tourGoogleReviewsRequested)
                    <section id="reviews"
                             class="p-8 rounded-xl border border-gray-300 mb-8"
                             style="overflow: visible;">
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 pb-4 border-b-2"
                            style="border-color: {{ primary_color() }};">
                            <i class="fab fa-google mr-2 text-blue-600"></i>
                            {{ __('Google reviews') }}
                        </h2>
                        @if(! is_array($tourGooglePlaceData))
                            <p class="text-base text-gray-600 text-center py-6">{{ __('Google reviews are temporarily unavailable. Check your Place ID and API key (Places API New).') }}</p>
                        @else
                            @if(! empty($tourGoogleSummary['text']))
                            <div class="mb-6 p-5 bg-gray-50 rounded-xl border border-gray-200">
                                <p class="text-sm font-semibold text-gray-900 mb-2">{{ __('Summary based on traveler reviews') }}</p>
                                <p class="text-gray-700 text-sm leading-relaxed break-words [overflow-wrap:anywhere]">{{ $tourGoogleSummary['text'] }}</p>
                                @if(! empty($tourGoogleSummary['disclosure_text']))
                                    <p class="text-xs text-gray-500 mt-3">{{ $tourGoogleSummary['disclosure_text'] }}</p>
                                @endif
                            </div>
                            @endif

                            @if(count($tourGoogleReviewsList) > 0)
                            <div class="google-tour-reviews-wrap relative reviewsCarousel-container">
                                <div class="swiper googleReviewsTourCarousel pb-8">
                                    <div class="swiper-wrapper">
                                        @foreach($tourGoogleReviewsList as $gr)
                                            <div class="swiper-slide h-auto">
                                                <article class="p-5 bg-white h-full min-h-[220px] flex flex-col rounded-xl border border-gray-200 shadow-sm">
                                                    <div class="flex items-start gap-3 mb-3 flex-shrink-0">
                                                        @if(! empty($gr['photo_uri']))
                                                            <img src="{{ $gr['photo_uri'] }}" alt="" class="w-10 h-10 rounded-full object-cover flex-shrink-0" width="40" height="40" loading="lazy" referrerpolicy="no-referrer">
                                                        @else
                                                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center flex-shrink-0 text-gray-600 text-sm font-bold" aria-hidden="true">{{ strtoupper(mb_substr($gr['author'] ?: '?', 0, 1)) }}</div>
                                                        @endif
                                                        <div class="min-w-0 flex-1">
                                                            @if(! empty($gr['author_uri']))
                                                                <a href="{{ $gr['author_uri'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-gray-900 text-sm hover:underline truncate block">{{ $gr['author'] ?: 'Google' }}</a>
                                                            @else
                                                                <p class="font-semibold text-gray-900 text-sm truncate">{{ $gr['author'] ?: 'Google' }}</p>
                                                            @endif
                                                            @if(! empty($gr['time_label']))
                                                                <p class="text-xs text-gray-500">{{ $gr['time_label'] }}</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="flex gap-0.5 mb-2 flex-shrink-0">
                                                        @for($s = 1; $s <= 5; $s++)
                                                            <i class="fas fa-star text-sm {{ $s <= ($gr['rating'] ?? 0) ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                                                        @endfor
                                                    </div>
                                                    @if(! empty($gr['text']))
                                                        <div class="flex-1 min-h-0 min-w-0 mt-1">
                                                            <p class="text-gray-700 text-sm leading-relaxed break-words [overflow-wrap:anywhere] max-h-64 overflow-y-auto pr-1">{{ $gr['text'] }}</p>
                                                        </div>
                                                    @endif
                                                </article>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="swiper-pagination googleReviewsTour-pagination !relative !bottom-0 mt-4"></div>
                                </div>
                                <div class="swiper-button-next googleReviewsTour-next"></div>
                                <div class="swiper-button-prev googleReviewsTour-prev"></div>
                            </div>
                            @elseif(empty($tourGoogleSummary['text']))
                                <p class="text-base text-gray-600 text-center py-6">{{ __('No recent Google reviews to display yet.') }}</p>
                            @endif
                        @endif
                    </section>
                    @else
                    {{-- Avis internes si pas de Place ID / clé API configurés --}}
                    @if($reviews->count() > 0)
                    <section id="reviews"
                             x-data="{ showReviews: true }"
                             x-show="showReviews"
                             class="p-8 rounded-xl border border-gray-300 mb-8"
                             style="overflow: visible;">
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 pb-4 border-b-2"
                            style="border-color: {{ primary_color() }};">
                            <i class="fas fa-star mr-2" style="color: {{ primary_color() }};"></i>
                            {{ __('Visitor Reviews') }}
                        </h2>
                        @if($reviewCount > 0)
                            <p class="text-base text-gray-600 mb-6">
                                {{ __('Based on') }} <span class="font-semibold">{{ $reviewCount }}</span> {{ __('reviews') }}{{ $reviewCount > 1 ? 's' : '' }} {{ __('total with an average rating of') }} <span class="font-semibold">{{ number_format($avgRating, 1) }}</span> {{ __('star') }}{{ $avgRating > 1 ? 's' : '' }}.
                            </p>
                        @endif

                        <div class="reviewsCarousel-container relative">
                            <div class="reviewsCarousel swiper">
                                <div class="swiper-wrapper">
                                    @foreach($reviews->take(10) as $review)
                                        <div class="swiper-slide">
                                            <div class="review-card p-5 bg-white h-full flex flex-col" style="border: 1px solid #e5e7eb !important; border-radius: 12px !important;">
                                                <div class="flex items-start justify-between gap-3 mb-3">
                                                    <div class="flex-1 min-w-0 flex items-center gap-3">
                                                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                            </svg>
                                                        </div>
                                                        <div class="flex-1 min-w-0">
                                                            <p class="font-semibold text-gray-900 text-sm">{{ $review->user->name ?? 'Visiteur' }}</p>
                                                            <p class="text-xs text-gray-500">{{ $review->created_at->format('M Y') }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center gap-1 flex-shrink-0">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="fas fa-star text-sm" style="color: {{ $i <= $review->rating ? '#FFD700' : '#D3D3D3' }};"></i>
                                                        @endfor
                                                    </div>
                                                </div>

                                                @if($review->comment)
                                                    <p class="text-gray-700 text-sm leading-relaxed flex-1">{{ $review->comment }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="swiper-button-next reviewsCarousel-next"></div>
                            <div class="swiper-button-prev reviewsCarousel-prev"></div>
                        </div>
                    </section>
                    @else
                    <section id="reviews" class="p-8 rounded-xl border border-gray-300 mb-8">
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 pb-4 border-b-2"
                            style="border-color: {{ primary_color() }};">
                            <i class="fas fa-star mr-2" style="color: {{ primary_color() }};"></i>
                            {{ __('Visitor Reviews') }}
                        </h2>
                        <p class="text-base text-gray-600 text-center py-8">{{ __('No reviews yet. Be the first to leave a review!') }}</p>
                    </section>
                    @endif
                    @endif

                    <!-- Overview Section - Design moderne -->
                    <section id="overview" class="p-8 md:p-10 rounded-xl border border-gray-300 mb-10">
                        <div class="mb-8">
                            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                                <i class="fas fa-info-circle mr-3" style="color: {{ primary_color() }};"></i>
                                {{ __('Tour Overview') }}
                            </h2>
                            <div class="h-1 w-20 rounded-full mt-3"
                                 style="background-color: {{ primary_color() }};"></div>
                        </div>
                        <div class="prose prose-lg max-w-none text-gray-700 mb-8 text-base leading-relaxed">
                            <div class="text-lg leading-8">
                                {!! nl2br(e(translate_model($tour, 'description'))) !!}
                            </div>
                        </div>
                        
                    </section>

                    <!-- Itinerary Section -->
                    @if($itineraryItems->count() > 0)
                    <section id="itinerary" class="p-8 rounded-xl border border-gray-300 mb-8">
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 pb-4 border-b-2"
                            style="border-color: {{ primary_color() }};">
                            <i class="fas fa-route mr-2" style="color: {{ primary_color() }};"></i>
                            {{ __('Detailed Itinerary') }}
                        </h2>
                        
                        <div class="relative pl-6">
                            {{-- Ligne verticale --}}
                            <div class="absolute left-[19px] top-4 bottom-4 w-[3px] rounded-full" style="background-color: {{ primary_color() }}30;"></div>
                            
                            @foreach($itineraryItems as $index => $item)
                                <div class="relative flex items-start py-4 {{ !$loop->last ? '' : '' }}">
                                    {{-- Point numéroté --}}
                                    <div class="absolute -left-6 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm text-white z-10 shadow-sm"
                                         style="background-color: {{ primary_color() }};">
                                        {{ $index + 1 }}
                                    </div>
                                    {{-- Texte --}}
                                    <div class="ml-8 pt-1.5">
                                        <p class="text-gray-800 font-medium text-base">
                                            {{ $item['title'] }}@if(!empty($item['text'])) — <span class="text-gray-600 font-normal">{{ $item['text'] }}</span>@endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                    @endif

                    <!-- Tags/Keywords Section -->
                    <section class="p-8 rounded-xl border border-gray-300 mb-8">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-semibold text-gray-900">{{ __('Tags') }}:</span>
                            @if($tour->location)
                                <a href="{{ route('tours.location', urlencode($tour->location)) }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium transition-all duration-200 hover:shadow-md"
                                   style="background-color: {{ primary_color() }}20; color: {{ primary_color() }}; border: 1px solid {{ primary_color() }}40;">
                                    <i class="fas fa-map-marker-alt mr-1.5 text-xs"></i>
                                    {{ $tour->location }}
                                </a>
                            @endif
                            @if($tour->categories && $tour->categories->count() > 0)
                                @foreach($tour->categories as $category)
                                    <a href="{{ route('category.show', $category->url_key) }}" 
                                       class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium transition-all duration-200 hover:shadow-md"
                                       style="background-color: {{ primary_color() }}20; color: {{ primary_color() }}; border: 1px solid {{ primary_color() }}40;">
                                        <i class="fas fa-th-large mr-1.5 text-xs"></i>
                                        {{ translate_model($category, 'name') }}
                                    </a>
                                @endforeach
                            @elseif($tour->category)
                                <a href="{{ route('category.show', $tour->category->url_key) }}" 
                                   class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium transition-all duration-200 hover:shadow-md"
                                   style="background-color: {{ primary_color() }}20; color: {{ primary_color() }}; border: 1px solid {{ primary_color() }}40;">
                                    <i class="fas fa-th-large mr-1.5 text-xs"></i>
                                    {{ translate_model($tour->category, 'name') }}
                                </a>
                            @endif
                            @if($tour->keywords && count($tour->keywords) > 0)
                                @foreach($tour->keywords as $keyword)
                                    <a href="{{ route('tours.location', urlencode($keyword)) }}" 
                                       class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium transition-all duration-200 hover:shadow-md"
                                       style="background-color: {{ primary_color() }}20; color: {{ primary_color() }}; border: 1px solid {{ primary_color() }}40;">
                                        <i class="fas fa-hashtag mr-1.5 text-xs"></i>
                                        {{ $keyword }}
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    </section>

                </div>

                <!-- Sidebar Booking Form -->
                <div class="lg:w-1/3">
                    <div class="sticky top-10 z-10">
                        <!-- Simple Booking Form -->
                        <x-booking-form-simple :tour="$tour" :activePromotion="$activePromotion" />
                        
                        <!-- Policy Information Section -->
                        <div class="mt-6 p-5 rounded-xl shadow-md"
                             style="background-color: {{ primary_color() }}10; border: 1px solid {{ primary_color() }}30;">
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <i class="fas fa-shield-alt mr-3 mt-0.5 flex-shrink-0 text-lg"
                                       style="color: {{ primary_color() }};"></i>
                                    <div class="text-sm">
                                        <span class="font-bold text-gray-900">{{ __('Free cancellation') }}</span>
                                        <span class="text-gray-700"> {{ __('up to 24 hours before the experience starts') }}</span>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <i class="fas fa-check-circle mr-3 mt-0.5 flex-shrink-0 text-lg"
                                       style="color: {{ primary_color() }};"></i>
                                    <div class="text-sm">
                                        <span class="font-bold text-gray-900 underline">{{ __('Book now and pay later') }}</span>
                                        <span class="text-gray-700"> – {{ __('Secure your spot while staying flexible') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Book ahead Section -->
                        <div class="mt-4 p-5 bg-white rounded-xl shadow-md border"
                             style="border-color: {{ primary_color() }}30;">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 mr-3">
                                    <i class="fas fa-fire text-2xl"
                                       style="color: {{ primary_color() }};"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900 mb-1">{{ __('Book in advance!') }}</p>
                                    <p class="text-xs text-gray-600">{{ __('On average, this experience is booked 33 days in advance.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        // Données des tarifs
        const pricingData = @json($pricingData);
        const hasPromo = @json($hasPromo);
        const originalPriceDisplay = @json($formattedOriginalPrice);
        const savingsDisplay = @json($formattedSavings);
        
        // Fonction pour trouver le tarif selon le nombre de participants
        function findPricingForParticipants(participants) {
            // Trouver tous les tarifs qui correspondent
            const matchingPricings = pricingData.filter(p => {
                const matchesMin = p.min_participants <= participants;
                const matchesMax = p.max_participants === null || p.max_participants >= participants;
                return matchesMin && matchesMax;
            });
            
            // Si plusieurs tarifs correspondent, prendre le plus spécifique (min_participants le plus élevé)
            if (matchingPricings.length > 0) {
                return matchingPricings.sort((a, b) => b.min_participants - a.min_participants)[0];
            }
            
            return null;
        }
        
        // Fonction pour formater le prix
        function formatPrice(price) {
            if (!price || price === null) return null;
            // Le prix est déjà converti dans pricingData
            @php
                $currentCurrency = \App\Helpers\CurrencyHelper::current();
                $currencyCode = $currentCurrency?->code ?? 'EUR';
                $currencySymbol = $currentCurrency?->symbol ?? '€';
            @endphp
            const currency = '{{ $currencyCode }}';
            const symbol = '{{ $currencySymbol }}';
            const locale = @js(app()->getLocale() === 'fr' ? 'fr-FR' : (app()->getLocale() === 'es' ? 'es-ES' : 'en-US'));
            return new Intl.NumberFormat(locale, {
                style: 'decimal',
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            }).format(price) + ' ' + symbol;
        }
        
        // Fonction pour calculer le prix total selon les types de voyageurs
        function calculateTotalPrice(adults, children, infants, pricing) {
            if (!pricing) return 0;
            
            const adultPrice = pricing.price || 0;
            const childPrice = pricing.child_price !== null && pricing.child_price !== undefined ? pricing.child_price : adultPrice;
            const infantPrice = pricing.infant_price !== null && pricing.infant_price !== undefined ? pricing.infant_price : 0;
            
            return (adults * adultPrice) + (children * childPrice) + (infants * infantPrice);
        }
        
        // Fonction pour mettre à jour l'affichage du prix
        function updatePriceDisplay(participants) {
            // Récupérer les valeurs des voyageurs depuis la modal
            const adults = parseInt(document.getElementById('adults')?.value) || 1;
            const children = parseInt(document.getElementById('children')?.value) || 0;
            const infants = parseInt(document.getElementById('infants')?.value) || 0;
            const total = adults + children + infants;
            
            const pricing = findPricingForParticipants(total);
            const priceDisplay = document.getElementById('price-display-text');
            const originalPriceDisplayEl = document.getElementById('original-price-display');
            const savingsDisplayEl = document.getElementById('savings-display');
            const priceLabel = document.getElementById('price-label');
            const consultationMessage = document.getElementById('consultation-message');
            
            if (!pricing) {
                // Pas de tarif trouvé, utiliser le tarif par défaut
                return;
            }
            
            // Gérer les tarifs à consulter
            if (pricing.requires_consultation) {
                if (consultationMessage) consultationMessage.classList.remove('hidden');
                if (priceDisplay) {
                    priceDisplay.textContent = @js(__('On request'));
                    priceDisplay.classList.add('text-orange-600');
                    priceDisplay.classList.remove('text-[#333]');
                }
                if (originalPriceDisplayEl) originalPriceDisplayEl.style.display = 'none';
                if (savingsDisplayEl) savingsDisplayEl.style.display = 'none';
                if (priceLabel) priceLabel.textContent = @js(__('Price on request'));
                return;
            } else {
                if (consultationMessage) consultationMessage.classList.add('hidden');
                if (priceDisplay) {
                    priceDisplay.classList.remove('text-orange-600');
                    priceDisplay.classList.add('text-[#333]');
                }
                if (originalPriceDisplayEl) originalPriceDisplayEl.style.display = '';
                if (savingsDisplayEl) savingsDisplayEl.style.display = '';
                if (priceLabel) priceLabel.textContent = @js(__('per person'));
            }
            
            // Calculer le prix total selon les types de voyageurs
            const totalPrice = calculateTotalPrice(adults, children, infants, pricing);
            const pricePerPerson = total > 0 ? totalPrice / total : pricing.price;
            
            // Afficher le détail du prix dans la modal si applicable
            const priceBreakdown = document.getElementById('price-breakdown');
            const priceBreakdownContent = document.getElementById('price-breakdown-content');
            if (priceBreakdown && priceBreakdownContent && (children > 0 || infants > 0)) {
                let breakdownHtml = '';
                const adultLabel = @js(__('Adult(s)'));
                const childLabel = @js(__('Child(ren)'));
                const babyLabel = @js(__('Baby(ies)'));
                const freeLabel = @js(__('FREE'));
                const totalLabel = @js(__('Total'));
                if (adults > 0) {
                    breakdownHtml += `<div class="flex justify-between mb-1"><span>${adults} ${adultLabel}:</span><span>${formatPrice(adults * pricing.price)}</span></div>`;
                }
                if (children > 0) {
                    const childPrice = pricing.child_price !== null && pricing.child_price !== undefined ? pricing.child_price : pricing.price;
                    breakdownHtml += `<div class="flex justify-between mb-1 text-green-700"><span>${children} ${childLabel} ${pricing.child_discount_percentage ? '(-' + pricing.child_discount_percentage + '%)' : ''}:</span><span>${formatPrice(children * childPrice)}</span></div>`;
                }
                if (infants > 0) {
                    const infantPrice = pricing.infant_price !== null && pricing.infant_price !== undefined ? pricing.infant_price : 0;
                    breakdownHtml += `<div class="flex justify-between mb-1 text-blue-700"><span>${infants} ${babyLabel}:</span><span>${infantPrice === 0 ? freeLabel : formatPrice(infants * infantPrice)}</span></div>`;
                }
                breakdownHtml += `<div class="flex justify-between mt-2 pt-2 border-t border-gray-300 font-bold"><span>${totalLabel}:</span><span>${formatPrice(totalPrice)}</span></div>`;
                priceBreakdownContent.innerHTML = breakdownHtml;
                priceBreakdown.classList.remove('hidden');
            } else if (priceBreakdown) {
                priceBreakdown.classList.add('hidden');
            }
            
            // Afficher le prix par personne
            if (pricing.price !== null && pricing.price !== undefined) {
                const formattedPrice = formatPrice(pricePerPerson);
                if (formattedPrice && priceDisplay) {
                    priceDisplay.textContent = formattedPrice;
                    
                    // Afficher le prix original barré si promotion
                    if (hasPromo && pricing.original_price && originalPriceDisplayEl) {
                        const originalTotal = (adults * pricing.original_price) + (children * (pricing.child_price || pricing.original_price)) + (infants * (pricing.infant_price || 0));
                        const originalPerPerson = total > 0 ? originalTotal / total : pricing.original_price;
                        const formattedOriginal = formatPrice(originalPerPerson);
                        if (formattedOriginal) {
                            originalPriceDisplayEl.textContent = formattedOriginal;
                            originalPriceDisplayEl.style.display = '';
                        }
                        
                        // Calculer et afficher les économies
                        if (savingsDisplayEl && originalPerPerson && pricePerPerson) {
                            const savings = originalPerPerson - pricePerPerson;
                            const formattedSavings = formatPrice(savings);
                            if (formattedSavings) {
                                const saveLabel = @js(__('Save'));
                                savingsDisplayEl.innerHTML = '<i class="fas fa-piggy-bank mr-1"></i> ' + saveLabel + ' ' + formattedSavings;
                                savingsDisplayEl.style.display = '';
                            }
                        }
                    } else {
                        if (originalPriceDisplayEl) originalPriceDisplayEl.style.display = 'none';
                        if (savingsDisplayEl) savingsDisplayEl.style.display = 'none';
                    }
                }
            }
        }
        
        // Fonction pour mettre à jour l'affichage du texte des voyageurs
        function updateTravelersDisplay() {
            const adultsInput = document.getElementById('adults');
            const childrenInput = document.getElementById('children');
            const infantsInput = document.getElementById('infants');
            
            // Vérifier si les éléments existent (ancien formulaire) ou si on utilise le nouveau formulaire Alpine.js
            if (!adultsInput || !childrenInput || !infantsInput) {
                // Nouveau formulaire Alpine.js - ne rien faire ici
                return;
            }
            
            const adults = parseInt(adultsInput.value) || 0;
            const children = parseInt(childrenInput.value) || 0;
            const infants = parseInt(infantsInput.value) || 0;
            const total = adults + children + infants;
            
            // Mettre à jour le champ participants
            const participantsHidden = document.getElementById('participants');
            if (participantsHidden) {
                participantsHidden.value = total;
            }
            
            // Mettre à jour le prix selon le total et les types de voyageurs
            if (pricingData.length > 0) {
                updatePriceDisplay(total);
            }
        }
        
        // Fonction pour mettre à jour le texte du prix dans le format "From $XX.XX"
        function updatePriceText(price) {
            const priceDisplayText = document.getElementById('price-display-text');
            if (priceDisplayText && price) {
                priceDisplayText.textContent = price;
            }
        }
        
        // Gestion des voyageurs (Adult/Child/Infant)
        // Note: Ce code est pour l'ancien formulaire. Le nouveau formulaire utilise Alpine.js.
        document.addEventListener('DOMContentLoaded', function() {
            const adultsInput = document.getElementById('adults');
            const childrenInput = document.getElementById('children');
            const infantsInput = document.getElementById('infants');
            const participantsHidden = document.getElementById('participants');
            
            // Vérifier si les éléments existent (ancien formulaire)
            // Si le nouveau formulaire Alpine.js est utilisé, ces éléments n'existent pas
            if (!adultsInput || !childrenInput || !infantsInput) {
                // Nouveau formulaire Alpine.js - ne rien faire ici
                return;
            }
            
            // Initialiser avec 1 adulte par défaut
            if (adultsInput) {
                adultsInput.value = 1;
            }
            if (childrenInput) {
                childrenInput.value = 0;
            }
            if (infantsInput) {
                infantsInput.value = 0;
            }
            if (participantsHidden) {
                participantsHidden.value = 1;
            }
            
            // Mettre à jour l'affichage initial
            updateTravelersDisplay();
            
            // Écouter les changements des champs cachés (mis à jour par la modal)
            [adultsInput, childrenInput, infantsInput].forEach(input => {
                if (input) {
                    input.addEventListener('change', function() {
                        updateTravelersDisplay();
                    });
                }
            });
        });
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper !== 'undefined' && document.querySelector('.googleReviewsTourCarousel')) {
                const tourGoogleEl = document.querySelector('.googleReviewsTourCarousel');
                const tourGoogleN = tourGoogleEl ? tourGoogleEl.querySelectorAll('.swiper-slide').length : 0;
                new Swiper('.googleReviewsTourCarousel', {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    loop: false,
                    watchOverflow: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    pagination: { el: '.googleReviewsTour-pagination', clickable: true },
                    navigation: {
                        nextEl: '.googleReviewsTour-next',
                        prevEl: '.googleReviewsTour-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: Math.min(2, tourGoogleN) || 1,
                            spaceBetween: 20,
                            watchOverflow: true,
                        },
                        1024: {
                            slidesPerView: Math.min(2, tourGoogleN) || 1,
                            spaceBetween: 30,
                            watchOverflow: true,
                        },
                    },
                });
            }
            if (typeof Swiper !== 'undefined' && document.querySelector('.reviewsCarousel')) {
                const reviewsSwiper = new Swiper('.reviewsCarousel', {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    loop: false,
                    watchOverflow: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    navigation: {
                        nextEl: '.reviewsCarousel-next',
                        prevEl: '.reviewsCarousel-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                            loop: false,
                            watchOverflow: true,
                        },
                        1024: {
                            slidesPerView: 2,
                            spaceBetween: 30,
                            loop: false,
                            watchOverflow: true,
                        },
                    },
                });
            }
        });
    </script>
    @endpush

    <!-- Fixed Bottom Bar - Price & Check Availability -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t shadow-lg z-50 lg:hidden"
         x-data="fixedBottomBar()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3">
            <div class="flex items-center justify-between gap-4">
                <div class="text-center">
                    <span class="text-xs text-gray-500">{{ __('From') }}</span>
                    <span class="text-xl font-bold mx-2"
                          style="color: {{ primary_color() }};"
                          x-text="formattedPrice">
                    </span>
                    <span class="text-xs text-gray-500">{{ __('per person') }}</span>
                </div>
                <button type="button"
                        @click="scrollToBookingForm()"
                        class="px-6 py-2 rounded-lg font-semibold text-sm shadow-md hover:shadow-lg transition-all text-white"
                        style="background-color: {{ primary_color() }};">
                    <i class="fas fa-calendar-check mr-2"></i>
                    {{ __('Book') }}
                </button>
            </div>
        </div>
    </div>
    
    <!-- Fixed Bottom Bar pour desktop -->
    <div class="hidden lg:block fixed bottom-0 left-0 right-0 bg-white border-t shadow-lg z-50"
         x-data="fixedBottomBar()"
         x-show="showFixedBar"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-full"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100 transform translate-y-0"
         x-transition:leave-end="opacity-0 transform translate-y-full">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between gap-4">
                <div class="text-center">
                    <span class="text-xs text-gray-500">{{ __('From') }}</span>
                    <span class="text-xl font-bold mx-2"
                          style="color: {{ primary_color() }};"
                          x-text="formattedPrice">
                    </span>
                    <span class="text-xs text-gray-500">{{ __('per person') }}</span>
                </div>
                <button type="button"
                        @click="scrollToBookingForm()"
                        class="px-6 py-2.5 rounded-lg font-semibold text-base shadow-md hover:shadow-lg transition-all text-white"
                        style="background-color: {{ primary_color() }};">
                    <i class="fas fa-calendar-check mr-2"></i>
                    {{ __('Check Availability') }}
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('fixedBottomBar', () => ({
            showFixedBar: false,
            formattedPrice: '{{ $formattedPrice ?? __("On request") }}',

            init() {
                // Afficher le bloc seulement quand on est proche du footer
                const checkScroll = () => {
                    const windowHeight = window.innerHeight;
                    const documentHeight = document.documentElement.scrollHeight;
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    const scrollBottom = scrollTop + windowHeight;
                    
                    // Distance depuis le bas de la page (en pixels)
                    const distanceFromBottom = documentHeight - scrollBottom;
                    const threshold = 400; // Afficher quand on est à 400px du footer
                    
                    // Afficher si on est proche du footer
                    if (distanceFromBottom < threshold && scrollTop > 100) {
                        this.showFixedBar = true;
                        } else {
                        this.showFixedBar = false;
                        }
                };
                
                // Vérifier au scroll
                window.addEventListener('scroll', checkScroll);
                // Vérifier au chargement initial
                checkScroll();
            },
            
            scrollToBookingForm() {
                // Trouver le formulaire de réservation
                const bookingForm = document.getElementById('booking-form-container');
                if (bookingForm) {
                    // Scroller vers le formulaire avec un offset pour le header
                    const offset = 100;
                    const elementPosition = bookingForm.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - offset;
                    
                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                            });
                            
                    // Attendre que le scroll soit terminé, puis ouvrir le modal de date
                                setTimeout(() => {
                        // Trouver le champ de date dans le formulaire
                        const dateField = document.getElementById('booking-date-field');
                        if (dateField) {
                            // Trouver le bouton de date dans ce champ et cliquer dessus
                            const dateButton = dateField.querySelector('button[type="button"]');
                            if (dateButton) {
                                dateButton.click();
                            }
                        }
                    }, 600);
                }
                }
            }));
        });
    </script>
    @endpush
    
</x-app-layout>
