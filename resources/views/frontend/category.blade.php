<x-app-layout>
    <!-- Category Hero -->
    <div class="bg-gradient-to-r from-teal-500 via-cyan-500 to-blue-500 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">{{ $category->name }}</h1>
            <p class="text-xl text-white/90 max-w-2xl mx-auto">
                {{ $category->meta_description ?? 'Découvrez nos tours dans cette catégorie' }}
            </p>
        </div>
    </div>

    <!-- Tours Grid -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($tours as $tour)
                    <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="relative h-64 overflow-hidden">
                            @if($tour->images->first())
                                <img src="{{ Storage::url($tour->images->first()->path) }}" 
                                     alt="{{ $tour->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-cyan-400 to-blue-600 flex items-center justify-center">
                                    <span class="text-white text-6xl">🌍</span>
                                </div>
                            @endif
                            <div class="absolute top-4 right-4">
                                @php $fmtCat = \App\Helpers\CurrencyHelper::format(\App\Helpers\CurrencyHelper::convert((float)($tour->price ?? 0))); @endphp
                                <span class="bg-white text-cyan-600 px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                    {{ $fmtCat }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-cyan-600 transition">
                                {{ $tour->title }}
                            </h3>
                            
                            <div class="space-y-2 mb-4 text-gray-600">
                                <p class="flex items-center text-sm">
                                    <svg class="w-4 h-4 mr-2 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $tour->location }}
                                </p>
                                <p class="flex items-center text-sm">
                                    <svg class="w-4 h-4 mr-2 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $tour->duration }}
                                </p>
                            </div>
                            
                            <a href="{{ route('tours.show', $tour->url_key) }}" 
                               class="block w-full text-center px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-semibold rounded-lg hover:from-cyan-600 hover:to-blue-700 transition shadow-md hover:shadow-lg transform hover:scale-105">
                                Voir les détails
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-gray-500 text-lg mb-4">Aucun tour disponible dans cette catégorie</p>
                        <a href="{{ route('home') }}" 
                           class="inline-block px-6 py-3 bg-gradient-to-r from-teal-500 to-cyan-600 text-white font-semibold rounded-lg hover:from-teal-600 hover:to-cyan-700 transition">
                            Retour à l'accueil
                        </a>
                    </div>
                @endforelse
            </div>

            @if($tours->hasPages())
                <div class="mt-12">
                    {{ $tours->links() }}
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
