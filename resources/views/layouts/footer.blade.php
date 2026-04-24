@php
    $footerCategories = \App\Models\Category::with('translations')->orderBy('name')->take(6)->get();
    $footerPages = \App\Models\Page::active()->ordered()->with('translations')->get();
    $year = date('Y');
    $appName = site_setting('company_name', config('app.name', 'Tourify'));
    $footerLogoPath = site_setting('footer_logo_path');
    
    // Informations de la société
    $companyEmail = site_setting('company_email', 'contact@example.com');
    $companyPhone = site_setting('company_phone', '+33 1 23 45 67 89');
    $companyAddress = site_setting('company_address', 'Paris, France');
    
    // Réseaux sociaux
    $socialFacebook = site_setting('social_facebook');
    $socialInstagram = site_setting('social_instagram');
    $socialTwitter = site_setting('social_twitter');
    $socialYoutube = site_setting('social_youtube');
    $socialLinkedin = site_setting('social_linkedin');
    $socialTiktok = site_setting('social_tiktok');
@endphp

<footer class="bg-secondary text-gray-300 on-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <div class="mb-4">
                    @if($footerLogoPath)
                        <a href="{{ route('home') }}">
                            <img src="{{ Storage::url($footerLogoPath) }}" alt="{{ $appName }}" class="h-12 md:h-16 w-auto">
                        </a>
                    @else
                        <x-application-logo class="h-12 md:h-16 w-auto" />
                    @endif
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    {{ __('Explore unique experiences and create unforgettable memories.') }}
                </p>
                <div class="flex items-center space-x-3 mt-4 text-white/80">
                    @if($socialFacebook)
                        <a href="{{ $socialFacebook }}" target="_blank" class="hover:text-white" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    @endif
                    @if($socialInstagram)
                        <a href="{{ $socialInstagram }}" target="_blank" class="hover:text-white" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if($socialTwitter)
                        <a href="{{ $socialTwitter }}" target="_blank" class="hover:text-white" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                    @endif
                    @if($socialYoutube)
                        <a href="{{ $socialYoutube }}" target="_blank" class="hover:text-white" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    @endif
                    @if($socialLinkedin)
                        <a href="{{ $socialLinkedin }}" target="_blank" class="hover:text-white" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    @endif
                    @if($socialTiktok)
                        <a href="{{ $socialTiktok }}" target="_blank" class="hover:text-white" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    @endif
                </div>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('Navigation') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white">{{ __('Home') }}</a></li>
                    <li><a href="{{ route('tours.index') }}" class="hover:text-white">{{ __('All Tours') }}</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white">{{ __('My Bookings') }}</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('Categories') }}</h4>
                <ul class="space-y-2 text-sm">
                    @foreach($footerCategories as $cat)
                        <li>
                            <a href="{{ route('category.show', $cat->url_key) }}" class="hover:text-white">
                                {{ translate_model($cat, 'name') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('Contact') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start space-x-2"><i class="fas fa-map-marker-alt mt-1 text-white"></i><span>{{ $companyAddress }}</span></li>
                    <li class="flex items-start space-x-2"><i class="fas fa-envelope mt-1 text-white"></i><a href="mailto:{{ $companyEmail }}" class="hover:text-white">{{ $companyEmail }}</a></li>
                    <li class="flex items-start space-x-2"><i class="fas fa-phone mt-1 text-white"></i><a href="tel:{{ preg_replace('/[^0-9+]/', '', $companyPhone) }}" class="hover:text-white">{{ $companyPhone }}</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col md:flex-row items-center justify-between text-sm text-gray-400">
            <p>&copy; {{ $year }} {{ $appName }}. {{ __('All rights reserved.') }}</p>
            <div class="flex flex-wrap items-center justify-center gap-4 mt-3 md:mt-0">
                @foreach($footerPages as $page)
                    @php
                        $translation = $page->translate();
                    @endphp
                    @if($translation)
                        <a href="{{ route('pages.show', $page->url_key) }}" class="hover:text-white transition">
                            {{ $translation->title }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</footer>
