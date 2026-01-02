<x-app-layout>
    @push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .text-primary { color: {{ primary_color() }}; }
        .bg-primary { background-color: {{ primary_color() }}; }
        .border-primary { border-color: {{ primary_color() }}; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
    @endpush

    @php
        $currencySymbol = \App\Helpers\CurrencyHelper::current()?->symbol ?? '€';
    @endphp

    <div class="bg-[#f8fbfd] min-h-screen py-8 md:py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8">
                <h1 class="font-poppins text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                    Finaliser votre commande
                </h1>
                <p class="text-gray-600">{{ count($cartItems) }} tour(s) dans votre panier</p>
            </div>

            <form action="{{ route('cart.checkout.process') }}" method="POST" id="checkoutForm">
                @csrf
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Block 1: Client Information -->
                    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 md:p-8">
                        <h2 class="font-poppins text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <i class="fas fa-user text-primary mr-3 text-2xl"></i>
                            Informations client
                        </h2>

                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <span class="text-red-500">*</span> Nom complet
                                </label>
                                <input type="text" 
                                       name="guest_name" 
                                       value="{{ auth('client')->user()?->name ?? old('guest_name') }}"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:border-primary focus:outline-none">
                                @error('guest_name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <span class="text-red-500">*</span> Email
                                </label>
                                <input type="email" 
                                       name="guest_email" 
                                       value="{{ auth('client')->user()?->email ?? old('guest_email') }}"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:border-primary focus:outline-none">
                                @error('guest_email')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <span class="text-red-500">*</span> Téléphone
                                </label>
                                <input type="tel" 
                                       name="guest_phone" 
                                       value="{{ auth('client')->user()?->phone ?? old('guest_phone') }}"
                                       required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:border-primary focus:outline-none">
                                @error('guest_phone')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Block 2: Récapitulatif -->
                    <div class="space-y-6">
                        <!-- Récapitulatif des tours -->
                        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 md:p-8">
                            <h2 class="font-poppins text-2xl font-bold text-gray-900 mb-6 flex items-center">
                                <i class="fas fa-list text-primary mr-3 text-2xl"></i>
                                Récapitulatif
                            </h2>

                            <div class="space-y-4">
                                @foreach($cartItems as $itemId => $item)
                                    @php
                                        $tour = $item['tour'];
                                    @endphp
                                    <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0">
                                        <div class="flex items-start gap-4">
                                            @php
                                                $tourImage = $tour->primaryImage ?? $tour->images->first();
                                                $imageUrl = $tourImage ? Storage::url($tourImage->path) : null;
                                            @endphp
                                            @if($imageUrl)
                                                <img src="{{ $imageUrl }}" 
                                                     alt="{{ $tour->name }}" 
                                                     class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                                            @endif
                                            <div class="flex-1">
                                                <h3 class="font-semibold text-gray-900 mb-1">{{ $tour->name }}</h3>
                                                <p class="text-sm text-gray-600">
                                                    {{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y') }}
                                                    • {{ $item['adults'] }} adulte(s)
                                                    @if($item['children'] > 0), {{ $item['children'] }} enfant(s)@endif
                                                    @if($item['infants'] > 0), {{ $item['infants'] }} bébé(s)@endif
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <div class="font-bold text-gray-900">
                                                    {{ $currencySymbol }}{{ number_format($item['total_price'], 2, ',', ' ') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-6 pt-6 border-t-2 border-gray-300">
                                <div class="flex justify-between items-center">
                                    <span class="text-lg font-poppins font-bold text-gray-900">Total</span>
                                    <span class="text-2xl font-poppins font-bold text-primary">
                                        {{ $currencySymbol }}{{ number_format($totalAmount, 2, ',', ' ') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Bouton de soumission -->
                        <button type="submit" 
                                class="w-full px-6 py-4 rounded-lg font-bold text-white transition-all duration-300 hover:shadow-lg text-center text-lg"
                                style="background-color: {{ primary_color() }};">
                            <i class="fas fa-check-circle mr-2"></i>
                            Confirmer la commande
                        </button>

                        <a href="{{ route('cart.index') }}" 
                           class="block text-center text-gray-600 hover:text-primary transition-colors text-sm">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Retour au panier
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

