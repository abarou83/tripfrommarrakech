<x-app-layout>
    <x-top-banner :showHero="true" title="Explorez le monde" subtitle="Découvrez des aventures extraordinaires et créez des souvenirs inoubliables" />

    {{-- Why book with us - 4 feature blocks (Carousel) --}}
    @if($featureBlocks->count() > 0)
    <section class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                @if($sectionTitle)
                    <h2 class="section-title text-secondary">{{ $sectionTitle }}</h2>
                @endif
                @if($sectionDescription)
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed mt-4">{{ $sectionDescription }}</p>
                @endif
            </div>
            
            {{-- Swiper Carousel for Feature Blocks --}}
            @php
                // Utiliser la couleur depuis les paramètres de section
                $containerBgColor = $sectionSettings->container_background_color ?? '#F9FAFB';
            @endphp
            <div class="swiper featureBlocksCarousel relative rounded-2xl p-2" style="background-color: {{ $containerBgColor }};">
                <div class="swiper-wrapper">
                    @foreach($featureBlocks as $block)
                        @php
                            $iconBgColor = 'transparent';
                            if ($block->icon_background_color_enabled && !empty($block->icon_background_color)) {
                                $iconBgColor = $block->icon_background_color;
                            }
                        @endphp
                        <div class="swiper-slide">
                            <div class="text-center p-8 animate-fade-in-up">
                                <div class="icon-container mx-auto mb-6 flex items-center justify-center w-16 h-16 rounded-lg" style="background-color: {{ $iconBgColor }};">
                                    @if($block->image_path)
                                        <img src="{{ Storage::url($block->image_path) }}" 
                                             alt="{{ translate_model($block, 'title') }}" 
                                             class="h-12 w-12 object-contain">
                                    @else
                                        <i class="{{ $block->icon }} text-xl" style="color: {{ primary_color() }};"></i>
                                    @endif
                                </div>
                                <h3 class="text-2xl sm:text-2xl md:text-xl font-bold text-gray-900 mb-3">{{ translate_model($block, 'title') }}</h3>
                                <p class="text-base sm:text-base md:text-sm text-gray-600 max-w-xs mx-auto leading-relaxed">{{ translate_model($block, 'description') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- Pagination --}}
                <div class="swiper-pagination featureBlocksCarousel-pagination"></div>
            </div>
        </div>
    </section>
    @endif
    
    {{-- Popular Cities --}}
    @if(isset($popularCities) && $popularCities->count() > 0)
    <section class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 animate-fade-in-up">
                <span class="badge-primary mb-4">DISCOVER</span>
                <h2 class="section-title text-secondary">Popular Cities</h2>
            </div>
            
            {{-- Swiper Carousel --}}
            <div class="swiper citiesCarousel relative">
                <div class="swiper-wrapper">
                    @foreach($popularCities as $city)
                        @php
                            $sampleTour = \App\Models\Tour::where('status','published')
                                ->where('location', $city->location)
                                ->with(['primaryImage','images'])
                                ->first();
                            $imgPath = $sampleTour && $sampleTour->primaryImage
                                ? $sampleTour->primaryImage->path
                                : ($sampleTour && $sampleTour->images->first() ? $sampleTour->images->first()->path : null);
                        @endphp
                        <div class="swiper-slide">
                            <a href="{{ route('tours.index', ['location' => $city->location]) }}" class="group relative rounded-2xl overflow-hidden border border-gray-200 hover:border-primary hover:-translate-y-1 transition transform block card-hover">
                                <div class="relative h-56">
                                    @if($imgPath)
                                        <img src="{{ Storage::url($imgPath) }}" alt="{{ $city->location }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                            <i class="fas fa-city text-gray-300 text-4xl"></i>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                                </div>
                                <div class="absolute inset-0 flex items-end p-4">
                                    <div>
                                        <h3 class="text-white text-lg font-bold drop-shadow">{{ $city->location }}</h3>
                                        <p class="text-white/80 text-xs">{{ $city->tours_count }} tours</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                
                {{-- Navigation --}}
                <div class="swiper-button-next citiesCarousel-next"></div>
                <div class="swiper-button-prev citiesCarousel-prev"></div>
                
                {{-- Pagination --}}
                <div class="swiper-pagination citiesCarousel-pagination"></div>
            </div>
        </div>
    </section>
    @endif

    {{-- Free cancellation section (enhanced) --}}
    <section class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-green-50 rounded-xl p-4 sm:p-5 md:p-6 flex flex-col sm:flex-row items-start gap-3 sm:gap-4 md:gap-5 animate-fade-in-up border border-green-100">
                {{-- Shield Icon --}}
                <div class="flex-shrink-0 w-full sm:w-auto flex justify-center sm:justify-start">
                    <div class="w-14 h-14 sm:w-12 sm:h-12 md:w-14 md:h-14 bg-green-600 rounded-lg flex items-center justify-center">
                        <svg class="w-7 h-7 sm:w-6 sm:h-6 md:w-7 md:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                </div>
                
                {{-- Text Content --}}
                <div class="flex-1 text-center sm:text-left">
                    <h3 class="text-xl sm:text-lg md:text-xl font-bold text-green-800 mb-2 sm:mb-2">
                        FREE Cancellation 24H
                    </h3>
                    <p class="text-base sm:text-sm md:text-base text-green-700 leading-relaxed">
                        Book today, lock the price. You can cancel for free within the <strong>{{ date('d M Y', strtotime('+30 days')) }}</strong> and get a full refund.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- TOURS POPULAIRES --}}
    @if($tours->count() > 0)
    <section id="tours" class="section-padding bg-gradient-to-b from-white to-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                <span class="badge-primary mb-4">
                    TOURS POPULAIRES
                </span>
                <h2 class="section-title text-secondary mb-4">
                    Nos meilleures expériences
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                    Découvrez les tours les plus appréciés par nos voyageurs
                </p>
            </div>

            {{-- Swiper Carousel --}}
            <div class="swiper toursCarousel relative" style="padding-bottom: 0;">
                <div class="swiper-wrapper">
                @foreach($tours->take(6) as $tour)
                <div class="swiper-slide">
                <a href="{{ route('tours.show', $tour->slug) }}" class="card-hover group bg-white rounded-2xl overflow-hidden block cursor-pointer">
                    {{-- Image --}}
                    <div class="relative h-72 overflow-hidden">
                        @if($tour->images && $tour->images->where('is_primary', true)->first())
                            <img src="{{ asset('storage/' . $tour->images->where('is_primary', true)->first()->path) }}" 
                                 alt="{{ translate_model($tour, 'title') }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                <i class="fas fa-image text-gray-300 text-5xl"></i>
                            </div>
                        @endif
                        
                        {{-- Badge Promotion --}}
                        @php $activePromo = $tour->activePromotion(); @endphp
                        @if($activePromo)
                            <div class="absolute top-4 right-4 bg-red-500 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-lg z-10">
                                <i class="fas fa-tag mr-1"></i>
                                {{ $activePromo->discount_text }}
                            </div>
                        @endif

                        {{-- Overlay gradient --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-60 transition-opacity duration-300"></div>
                    </div>

                    {{-- Contenu --}}
                    <div class="p-6">
                        {{-- Titre --}}
                        <h3 class="text-xl font-bold text-secondary mb-3 group-hover:text-primary transition-colors duration-300 line-clamp-2">
                            {{ translate_model($tour, 'title') }}
                        </h3>

                        {{-- Infos --}}
                        <div class="flex items-center gap-4 text-sm text-gray-600 mb-4">
                            <span class="flex items-center">
                                <i class="fas fa-map-marker-alt mr-2 text-primary"></i>
                                {{ translate_model($tour, 'location') }}
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-clock mr-2 text-primary"></i>
                                {{ translate_model($tour, 'duration') }}
                            </span>
                        </div>

                        {{-- Prix --}}
                        @php
                            $defaultPricing = $tour->defaultPricing();
                            $minPrice = $defaultPricing ? $defaultPricing->price_min : null;
                            $finalPrice = ($minPrice !== null && $activePromo)
                                ? $activePromo->calculateDiscountedPrice($minPrice)
                                : $minPrice;
                            $convertedMin = $minPrice !== null ? \App\Helpers\CurrencyHelper::convert((float)$minPrice, $defaultPricing?->currency ?? null) : null;
                            $convertedFinal = $finalPrice !== null ? \App\Helpers\CurrencyHelper::convert((float)$finalPrice, $defaultPricing?->currency ?? null) : null;
                            $fmtMin = $convertedMin !== null ? \App\Helpers\CurrencyHelper::format($convertedMin) : null;
                            $fmtFinal = $convertedFinal !== null ? \App\Helpers\CurrencyHelper::format($convertedFinal) : null;
                        @endphp

                        <div class="flex items-center justify-between mb-5 pb-5 border-b border-gray-100">
                            <div>
                                @if($minPrice !== null)
                                    @if($activePromo)
                                        <span class="text-gray-400 line-through text-sm">{{ $fmtMin }}</span>
                                        <span class="text-3xl font-bold text-primary">{{ $fmtFinal }}</span>
                                    @else
                                        <span class="text-3xl font-bold text-primary">{{ $fmtMin }}</span>
                                    @endif
                                    <span class="text-gray-500 text-sm block mt-1">par personne</span>
                                @else
                                    <span class="text-gray-500 text-sm block mt-1">Tarif indisponible</span>
                                @endif
                            </div>
                        </div>

                        {{-- Bouton --}}
                        <div class="btn-modern block w-full text-center">
                            <i class="fas fa-arrow-right mr-2"></i>
                            Voir les détails
                        </div>
                    </div>
                </a>
                </div>
                @endforeach
                </div>
                
                {{-- Navigation --}}
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                
            </div>
            
            {{-- Pagination --}}
            <div class="swiper-pagination toursCarousel-pagination" style="position: relative; z-index: 10; margin-top: 2rem;"></div>

            {{-- Voir tous --}}
            <div class="text-center mt-16">
                <a href="{{ route('tours.index') }}" 
                   class="btn-modern inline-flex items-center">
                    Voir tous les tours
                    <i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- FAQ SECTION --}}
    @php
        $faqs = \App\Models\FAQ::active()->ordered()->with('translations')->take(6)->get();
    @endphp
    @if($faqs->count() > 0)
    <section class="section-padding bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                <span class="badge-primary mb-4">
                    QUESTIONS FRÉQUENTES
                </span>
                <h2 class="section-title text-secondary mb-4">
                    Vous avez des questions ?
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                    Trouvez les réponses aux questions les plus fréquemment posées
                </p>
            </div>

            <div class="space-y-4">
                @foreach($faqs as $faq)
                    @php
                        $translation = $faq->translate();
                    @endphp
                    @if($translation)
                    <div class="card-hover border border-gray-200 rounded-xl overflow-hidden">
                        <button class="faq-question w-full flex items-center justify-between p-6 text-left focus:outline-none" 
                                onclick="this.nextElementSibling.classList.toggle('hidden'); this.querySelector('.faq-icon').classList.toggle('rotate-180');">
                            <h3 class="text-lg font-bold text-gray-900">
                                {{ $translation->question }}
                            </h3>
                            <i class="fas fa-chevron-down faq-icon text-primary transition-transform duration-300"></i>
                        </button>
                        <div class="faq-answer hidden px-6 pb-6 text-gray-600">
                            {!! nl2br(e($translation->answer)) !!}
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Keywords/Tags Section --}}
    @if(isset($popularKeywords) && $popularKeywords->count() > 0)
    <section class="section-padding bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12 animate-fade-in-up">
                <span class="badge-primary mb-4">EXPLORE</span>
                <h2 class="text-2xl md:text-3xl font-bold text-secondary mb-4">
                    Popular Keywords & Tags
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Click on any keyword to discover related tours and activities
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-3">
                @foreach($popularKeywords as $keyword)
                    @php
                        $badgeClass = 'bg-white border-gray-200 text-gray-700 hover:bg-primary hover:text-white hover:border-primary';
                        $icon = 'fas fa-tag';
                        
                        if ($keyword['type'] === 'location') {
                            $badgeClass = 'bg-blue-50 border-blue-200 text-blue-700 hover:bg-blue-600 hover:text-white hover:border-blue-600';
                            $icon = 'fas fa-map-marker-alt';
                        } elseif ($keyword['type'] === 'category') {
                            $badgeClass = 'bg-purple-50 border-purple-200 text-purple-700 hover:bg-purple-600 hover:text-white hover:border-purple-600';
                            $icon = 'fas fa-th-large';
                        } elseif ($keyword['type'] === 'keyword') {
                            $badgeClass = 'bg-green-50 border-green-200 text-green-700 hover:bg-green-600 hover:text-white hover:border-green-600';
                            $icon = 'fas fa-hashtag';
                        }
                    @endphp
                    <a href="{{ $keyword['url'] }}" 
                       class="inline-flex items-center px-4 py-2 border rounded-full font-medium transition-all duration-200 shadow-sm hover:shadow-md group {{ $badgeClass }}">
                        <i class="{{ $icon }} mr-2 text-sm"></i>
                        <span>{{ $keyword['name'] }}</span>
                        @if(isset($keyword['count']) && $keyword['count'] > 0)
                            <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-white/50 group-hover:bg-white/80">
                                {{ $keyword['count'] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>

            {{-- View All Keywords Link --}}
            <div class="text-center mt-12">
                <a href="{{ route('tours.index') }}" 
                   class="inline-flex items-center text-primary hover:text-primary/80 font-semibold transition">
                    <span>View All Tours</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- Swiper Tours Carousel JS --}}
    <style>
        .swiper-button-next, .swiper-button-prev {
            color: var(--color-primary);
            background: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .swiper-button-next:after, .swiper-button-prev:after {
            font-size: 20px;
        }
        .swiper-pagination-bullet-active {
            background: var(--color-primary);
        }
        .toursCarousel-pagination {
            position: relative !important;
            bottom: auto !important;
            margin-top: 2rem !important;
            margin-bottom: 1rem !important;
            z-index: 10 !important;
            transform: none !important;
        }
        .toursCarousel-pagination .swiper-pagination-bullet {
            margin: 0 5px;
        }
        .swiper-slide {
            height: auto;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof Swiper !== 'undefined') {
                // Détecter si on est sur mobile
                const isMobile = window.innerWidth < 640;
                
                // Helper function to check if loop can be enabled
                function canEnableLoop(slidesCount, slidesPerView) {
                    // Swiper needs at least 2x slidesPerView for loop to work properly
                    return slidesCount >= slidesPerView * 2;
                }
                
                // Tours Carousel
                const toursCarouselEl = document.querySelector('.toursCarousel');
                const toursSlidesCount = toursCarouselEl ? toursCarouselEl.querySelectorAll('.swiper-slide').length : 0;
                const toursSwiper = new Swiper('.toursCarousel', {
                    slidesPerView: isMobile ? 1.15 : 3,
                    spaceBetween: 20,
                    loop: false,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: '.toursCarousel-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.toursCarousel .swiper-button-next',
                        prevEl: '.toursCarousel .swiper-button-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                            loop: canEnableLoop(toursSlidesCount, 2),
                        },
                        1024: {
                            slidesPerView: 3,
                            spaceBetween: 30,
                            loop: canEnableLoop(toursSlidesCount, 3),
                        },
                    },
                });
                
                // Cities Carousel
                const citiesCarouselEl = document.querySelector('.citiesCarousel');
                const citiesSlidesCount = citiesCarouselEl ? citiesCarouselEl.querySelectorAll('.swiper-slide').length : 0;
                const citiesSwiper = new Swiper('.citiesCarousel', {
                    slidesPerView: isMobile ? 1.15 : 4,
                    spaceBetween: 20,
                    loop: false,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: '.citiesCarousel-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.citiesCarousel-next',
                        prevEl: '.citiesCarousel-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                            loop: canEnableLoop(citiesSlidesCount, 2),
                        },
                        1024: {
                            slidesPerView: 4,
                            spaceBetween: 30,
                            loop: canEnableLoop(citiesSlidesCount, 4),
                        },
                    },
                });
                
                // Feature Blocks Carousel
                const featureBlocksCarouselEl = document.querySelector('.featureBlocksCarousel');
                const featureBlocksSlidesCount = featureBlocksCarouselEl ? featureBlocksCarouselEl.querySelectorAll('.swiper-slide').length : 0;
                const featureBlocksSwiper = new Swiper('.featureBlocksCarousel', {
                    slidesPerView: 1,
                    spaceBetween: 20,
                    loop: canEnableLoop(featureBlocksSlidesCount, 1),
                    autoplay: {
                        delay: 4000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: '.featureBlocksCarousel-pagination',
                        clickable: true,
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                            spaceBetween: 20,
                            loop: canEnableLoop(featureBlocksSlidesCount, 2),
                        },
                        1024: {
                            slidesPerView: 4,
                            spaceBetween: 20,
                            loop: canEnableLoop(featureBlocksSlidesCount, 4),
                        },
                    },
                });
            }
        });
    </script>
    
    {{-- Style pour afficher un aperçu du slide suivant sur mobile --}}
    <style>
        @media (max-width: 639px) {
            .toursCarousel .swiper-wrapper,
            .citiesCarousel .swiper-wrapper {
                padding-bottom: 20px;
            }
            .toursCarousel .swiper-slide:not(.swiper-slide-active),
            .citiesCarousel .swiper-slide:not(.swiper-slide-active) {
                opacity: 0.7;
            }
            .toursCarousel .swiper-slide-active,
            .citiesCarousel .swiper-slide-active {
                opacity: 1;
            }
        }
    </style>
</x-app-layout>
