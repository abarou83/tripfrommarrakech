@php
    $footerCategories = \App\Models\Category::with('translations')->orderBy('name')->take(6)->get();
    $footerPages = \App\Models\Page::active()->ordered()->with('translations')->get();
    $year = date('Y');
    $appName = config('app.name', 'Tourify');
@endphp

<footer class="bg-secondary text-gray-300 on-dark">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <div>
                <div class="mb-4">
                    <x-application-logo class="h-12 md:h-16 w-auto" />
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Explorez des expériences uniques et créez des souvenirs inoubliables.
                </p>
                <div class="flex items-center space-x-3 mt-4 text-white/80">
                    <a href="#" class="hover:text-white" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="hover:text-white" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="hover:text-white" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                    <a href="#" class="hover:text-white" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Navigation</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Accueil</a></li>
                    <li><a href="{{ route('tours.index') }}" class="hover:text-white">Tous les tours</a></li>
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white">Mes réservations</a></li>
                    @endauth
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Catégories</h4>
                <ul class="space-y-2 text-sm">
                    @foreach($footerCategories as $cat)
                        <li>
                            <a href="{{ route('tours.index', ['category' => $cat->slug]) }}" class="hover:text-white">
                                {{ translate_model($cat, 'name') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="text-white font-semibold mb-4">Contact</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start space-x-2"><i class="fas fa-map-marker-alt mt-1 text-white"></i><span>Paris, France</span></li>
                    <li class="flex items-start space-x-2"><i class="fas fa-envelope mt-1 text-white"></i><span>contact@tourify.test</span></li>
                    <li class="flex items-start space-x-2"><i class="fas fa-phone mt-1 text-white"></i><span>+33 1 23 45 67 89</span></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col md:flex-row items-center justify-between text-sm text-gray-400">
            <p>© {{ $year }} {{ $appName }}. Tous droits réservés.</p>
            <div class="flex flex-wrap items-center justify-center gap-4 mt-3 md:mt-0">
                @foreach($footerPages as $page)
                    @php
                        $translation = $page->translate();
                    @endphp
                    @if($translation)
                        <a href="{{ route('pages.show', $translation->slug) }}" class="hover:text-white transition">
                            {{ $translation->title }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</footer>


