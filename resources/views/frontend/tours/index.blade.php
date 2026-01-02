@section('seo_meta_tags')
    <title>{{ $fullPageTitle ?? 'Tours & Activities - ' . config('app.name', 'Tourify') }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Discover amazing tours and activities. Book your next adventure today!' }}">
    <meta name="keywords" content="{{ $location ? 'tours ' . $location . ', activities ' . $location . ', ' . $location . ' excursions' : 'tours, activities, excursions, travel, adventures' }}">
    
    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageTitle ?? 'Tours & Activities' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Discover amazing tours and activities. Book your next adventure today!' }}">
    <meta property="og:site_name" content="{{ config('app.name', 'Tourify') }}">
    
    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $pageTitle ?? 'Tours & Activities' }}">
    <meta name="twitter:description" content="{{ $metaDescription ?? 'Discover amazing tours and activities. Book your next adventure today!' }}">
    
    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}">
    
    {{-- Robots --}}
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
@endsection

<x-app-layout>
    {{-- Top Banner - Swiper Carousel with image + Title + Slug --}}
    @php
        $bannerTours = \App\Models\Tour::where('status', 'published')
            ->with(['primaryImage', 'images'])
            ->latest()
            ->take(6)
            ->get();
    @endphp
    @if($bannerTours->count() > 0)
    <section class="relative">
        <div class="swiper" id="toursTopBanner">
            <div class="swiper-wrapper">
                @foreach($bannerTours as $btour)
                    @php
                        $img = $btour->primaryImage ? $btour->primaryImage->path : optional($btour->images->first())->path;
                    @endphp
                    <div class="swiper-slide">
                        <div class="relative h-[40vh] min-h-[280px] max-h-[450px] sm:mx-auto sm:max-w-7xl sm:px-4 sm:px-6 lg:px-8 sm:rounded-2xl overflow-hidden">
                            @if($img)
                                <img src="{{ Storage::url($img) }}" alt="{{ translate_model($btour, 'title') }}"
                                     class="w-full h-full object-cover sm:rounded-b-2xl" />
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400 text-5xl"></i>
                                </div>
                            @endif
                            <div class="absolute bottom-0 left-0 right-0 p-6 md:p-10">
                                <div class="w-full sm:max-w-7xl sm:mx-auto px-4 sm:px-6 lg:px-8">
                                    <div class="inline-flex items-center px-3 py-1 rounded-full bg-white/10 border border-white/20 text-white text-xs font-semibold mb-3 backdrop-blur-sm">
                                        <i class="fas fa-hashtag mr-2"></i>{{ $btour->slug }}
                                    </div>
                                    <h2 class="text-2xl md:text-4xl font-extrabold text-white mb-3">
                                        {{ translate_model($btour, 'title') }}
                                    </h2>
                                    <div class="flex flex-wrap gap-3">
                                        <a href="{{ route('tours.show', $btour->slug) }}" class="inline-flex items-center px-5 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-opacity-90 transition shadow-lg">
                                            <i class="fas fa-eye mr-2"></i> Voir le tour
                                        </a>
                                        @if($btour->categories && $btour->categories->count() > 0)
                                            @foreach($btour->categories->take(1) as $category)
                                                <a href="{{ route('tours.index', ['category' => $category->slug]) }}" class="inline-flex items-center px-5 py-3 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition backdrop-blur-sm">
                                                    <i class="fas fa-th-large mr-2"></i> {{ translate_model($category, 'name') }}
                                                </a>
                                            @endforeach
                                        @elseif($btour->category)
                                            <a href="{{ route('tours.index', ['category' => $btour->category->slug]) }}" class="inline-flex items-center px-5 py-3 border border-white/30 text-white font-semibold rounded-lg hover:bg-white/10 transition backdrop-blur-sm">
                                                <i class="fas fa-th-large mr-2"></i> {{ translate_model($btour->category, 'name') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const bannerEl = document.getElementById('toursTopBanner');
                if (bannerEl) {
                    const slidesCount = bannerEl.querySelectorAll('.swiper-slide').length;
                    // Swiper needs at least 2 slides for loop to work with slidesPerView: 1
                    const canLoop = slidesCount >= 2;
                    
                    new Swiper('#toursTopBanner', {
                        loop: canLoop,
                        speed: 700,
                        spaceBetween: 0,
                        autoplay: { delay: 3500, disableOnInteraction: false },
                        pagination: { el: '#toursTopBanner .swiper-pagination', clickable: true },
                        navigation: { nextEl: '#toursTopBanner .swiper-button-next', prevEl: '#toursTopBanner .swiper-button-prev' },
                        slidesPerView: 1,
                        effect: 'slide',
                    });
                }
            });
        </script>
    </section>
    @endif

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Filtres de Recherche --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-filter text-primary mr-2"></i> Filtrer les Tours
                </h3>
                <form method="GET" action="{{ route('tours.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    {{-- Catégorie --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-th-large mr-1 text-gray-400"></i> Catégorie
                        </label>
                        <select name="category" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">Toutes les catégories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ translate_model($category, 'name') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lieu --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-map-marker-alt mr-1 text-gray-400"></i> Lieu
                        </label>
                        <input type="text" name="location" value="{{ request('location') }}" 
                               placeholder="Paris, Lyon, Nice..." 
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    {{-- Prix Min --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-euro-sign mr-1 text-gray-400"></i> Prix Min
                        </label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" 
                               placeholder="0 €" 
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    {{-- Prix Max --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-euro-sign mr-1 text-gray-400"></i> Prix Max
                        </label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" 
                               placeholder="1000 €" 
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    {{-- Bouton Filtrer --}}
                    <div class="flex items-end">
                        <button type="submit" class="w-full px-6 py-3 bg-primary text-white font-bold rounded-lg hover:bg-opacity-90 transition shadow-lg">
                            <i class="fas fa-search mr-2"></i> Rechercher
                        </button>
                    </div>
                </form>

                {{-- Reset Filters --}}
                @if(request()->hasAny(['category', 'location', 'min_price', 'max_price']))
                    <div class="mt-4 text-center">
                        <a href="{{ route('tours.index') }}" class="text-sm text-primary hover:underline">
                            <i class="fas fa-times mr-1"></i> Réinitialiser les filtres
                        </a>
                    </div>
                @endif
            </div>

            {{-- Résultats avec H1 SEO-friendly --}}
            <div class="mb-6">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                    {{ $pageTitle ?? 'Tours & Activities' }}
                </h1>
                <p class="text-gray-600 mb-4">
                    {{ $tours->total() }} {{ $tours->total() == 1 ? 'tour trouvé' : 'tours trouvés' }}
                </p>
            </div>

            {{-- Grid des Tours --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($tours as $tour)
                    <div class="group bg-white rounded-2xl border border-gray-100 hover:border-primary transition-all overflow-hidden hover:shadow-xl">
                        {{-- Image avec Badge Promo --}}
                        <div class="relative h-64">
                            @if($tour->primaryImage)
                                <img src="{{ Storage::url($tour->primaryImage->path) }}" 
                                     alt="{{ $tour->primaryImage->alt }}" 
                                     class="w-full h-full object-cover">
                            @elseif($tour->images->first())
                                <img src="{{ Storage::url($tour->images->first()->path) }}" 
                                     alt="{{ $tour->title }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-300 text-5xl"></i>
                                </div>
                            @endif

                            {{-- Badge Catégorie --}}
                            @if($tour->categories && $tour->categories->count() > 0)
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-primary text-xs font-bold rounded-full shadow-lg">
                                        {{ translate_model($tour->categories->first(), 'name') }}
                                    </span>
                                </div>
                            @elseif($tour->category)
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-primary text-xs font-bold rounded-full shadow-lg">
                                        {{ translate_model($tour->category, 'name') }}
                                    </span>
                                </div>
                            @endif

                            {{-- Prix avec Promo --}}
                            @php
                                $defaultPricing = $tour->defaultPricing();
                                $activePromo = $tour->activePromotion();
                            @endphp
                            
                            @if($defaultPricing)
                                <div class="absolute top-4 right-4 {{ $activePromo ? 'space-y-2' : '' }}">
                                    @if($activePromo)
                                        <div class="bg-red-500 text-white rounded-full px-3 py-1 shadow-lg text-center">
                                            <span class="text-sm font-bold">{{ $activePromo->discount_text }}</span>
                                        </div>
                                    @endif
                                    <div class="bg-white rounded-full px-4 py-2 shadow-lg">
                                        @if($activePromo)
                                            @php
                                                $originalPrice = $defaultPricing->price_min;
                                                $discountedPrice = $activePromo->calculateDiscountedPrice($originalPrice);
                                            @endphp
                                            @php
                                                $fmtOrig = \App\Helpers\CurrencyHelper::format(\App\Helpers\CurrencyHelper::convert((float)$originalPrice, $defaultPricing?->currency ?? null));
                                                $fmtDisc = \App\Helpers\CurrencyHelper::format(\App\Helpers\CurrencyHelper::convert((float)$discountedPrice, $defaultPricing?->currency ?? null));
                                            @endphp
                                            <div class="text-xs text-gray-500 line-through">{{ $fmtOrig }}</div>
                                            <span class="text-xl font-bold text-green-600">{{ $fmtDisc }}</span>
                                        @else
                                            @php
                                                $baseCode = $defaultPricing->currency ?? null;
                                                $conv = \App\Helpers\CurrencyHelper::convert((float)$defaultPricing->price_min, $baseCode);
                                                $fmt = \App\Helpers\CurrencyHelper::format($conv);
                                            @endphp
                                            <span class="text-sm text-gray-500">à partir de</span>
                                            <span class="text-xl font-bold text-primary">{{ $fmt }}</span>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="absolute top-4 right-4 bg-white rounded-full px-4 py-2 shadow-lg">
                                    @php
                                        $fmtTourPrice = \App\Helpers\CurrencyHelper::format(\App\Helpers\CurrencyHelper::convert((float)$tour->price));
                                    @endphp
                                    <span class="text-xl font-bold text-primary">{{ $fmtTourPrice }}</span>
                                </div>
                            @endif
                        </div>

                        {{-- Contenu --}}
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                                {{ translate_model($tour, 'title') }}
                            </h3>

                            <div class="space-y-2 mb-4 text-gray-600 text-sm">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ translate_model($tour, 'location') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ translate_model($tour, 'duration') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    Capacité: {{ $tour->capacity }} personnes
                                </div>
                            </div>

                            <div class="flex space-x-2">
                                <a href="{{ route('tours.show', $tour->slug) }}" 
                                   class="flex-1 text-center px-4 py-3 border-2 border-primary text-primary font-bold rounded-xl hover:opacity-80 transition">
                                    <i class="fas fa-info-circle mr-2"></i> Détails
                                </a>
                                <a href="{{ route('tours.booking.wizard', $tour) }}" 
                                   class="flex-1 text-center px-4 py-3 bg-primary text-white font-bold rounded-xl hover:bg-opacity-90 transition shadow-lg">
                                    <i class="fas fa-ticket-alt mr-2"></i> Réserver
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-20">
                        <div class="text-8xl mb-4">🔍</div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Aucun tour trouvé</h3>
                        <p class="text-gray-600 mb-6">Essayez de modifier vos critères de recherche</p>
                        <a href="{{ route('tours.index') }}" 
                           class="inline-block px-6 py-3 bg-purple-600 text-white font-bold rounded-lg hover:bg-purple-700">
                            Voir tous les tours
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if($tours->hasPages())
                <div class="mt-12">
                    {{ $tours->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
