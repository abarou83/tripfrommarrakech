@extends('admin.layout')

@section('title', 'Tours')

@section('content')
    <div class="mb-6 flex justify-between items-center bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div>
            <h2 class="text-lg font-semibold text-gray-900 mb-1">Liste des tours</h2>
            <p class="text-sm text-gray-500">Gérez tous vos tours touristiques</p>
        </div>
        <a href="{{ route('admin.tours.create') }}" 
           class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-bold shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau Tour
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-visible">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Titre</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Catégorie</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Lieu</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Durée</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Prix</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Statut</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($tours as $tour)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">#{{ $tour->id }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($tour->images->first())
                                    <img src="{{ Storage::url($tour->images->first()->path) }}" 
                                         alt="{{ $tour->title }}" 
                                         class="w-12 h-12 rounded-lg object-cover mr-3">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center mr-3">
                                        <i class="fas fa-image text-gray-400 text-sm"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $tour->title }}</p>
                                    <p class="text-xs text-gray-500">{{ $tour->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $typeLabels = [
                                    'daytrip' => ['label' => 'Day Trip', 'color' => 'blue'],
                                    'activity' => ['label' => 'Activity', 'color' => 'green'],
                                    'excursion' => ['label' => 'Excursion', 'color' => 'purple'],
                                    'circuit' => ['label' => 'Circuit', 'color' => 'orange'],
                                ];
                                $type = $tour->type ?? 'activity';
                                $typeInfo = $typeLabels[$type] ?? $typeLabels['activity'];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $typeInfo['color'] }}-100 text-{{ $typeInfo['color'] }}-800">
                                {{ $typeInfo['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                {{ $tour->category->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $tour->location }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $tour->duration }}</td>
                        <td class="px-6 py-4">
                            @php
                                $baseAmount = null;
                                $defaultPricing = $tour->defaultPricing();
                                if ($defaultPricing) {
                                    $baseAmount = (float)$defaultPricing->price_min;
                                } elseif (!is_null($tour->price)) {
                                    $baseAmount = (float)$tour->price;
                                } else {
                                    // If no explicit price, try min of all pricings
                                    // Get first active group pricing for normal season, or any active pricing
                                $p = $tour->pricings()
                                    ->where('pricing_mode', 'group')
                                    ->where('season', 'normal')
                                    ->where('is_active', true)
                                    ->with('groupPrices')
                                    ->first() 
                                    ?? $tour->pricings()->active()->with(['groupPrices', 'privatePrices'])->first();
                                    $baseAmount = $p ? (float)$p->price_min : 0.0;
                                }
                                $amountAdmin = \App\Helpers\CurrencyHelper::convert($baseAmount);
                                $formattedAdmin = number_format($amountAdmin, 2, ',', ' ');
                                $symbolAdmin = optional(\App\Helpers\CurrencyHelper::current())->symbol ?: '';
                            @endphp
                            <span class="text-sm font-semibold text-gray-900">{{ $formattedAdmin }} {{ $symbolAdmin }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($tour->status === 'published')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Publié
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Brouillon
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <x-admin.action-menu>
                                <a href="{{ route('admin.tour-dates.index', $tour) }}" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-50">
                                    <i class="fas fa-calendar text-blue-500"></i>
                                    Gérer les dates
                                </a>
                                <a href="{{ route('admin.tour-pricings.index', $tour) }}" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-50">
                                    <i class="fas fa-money-bill text-green-500"></i>
                                    Gérer les tarifs
                                </a>
                                <a href="{{ route('admin.tours.addons', $tour) }}" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-50">
                                    <i class="fas fa-plus-circle text-purple-500"></i>
                                    Gérer les add-ons
                                </a>
                                <a href="{{ route('admin.tour-promotions.index', $tour) }}" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-50">
                                    <i class="fas fa-tag text-orange-500"></i>
                                    Gérer les promotions
                                </a>
                                <a href="{{ route('admin.tours.edit', $tour) }}" class="flex items-center gap-2 px-4 py-2 hover:bg-gray-50">
                                    <i class="fas fa-edit text-indigo-500"></i>
                                    Modifier
                                </a>
                                <form method="POST" action="{{ route('admin.tours.destroy', $tour) }}" onsubmit="return confirm('Supprimer ce tour ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50">
                                        <i class="fas fa-trash"></i>
                                        Supprimer
                                    </button>
                                </form>
                            </x-admin.action-menu>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center">
                            <p class="text-gray-500">Aucun tour</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($tours->hasPages())
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                {{ $tours->links() }}
            </div>
        @endif
    </div>
@endsection
