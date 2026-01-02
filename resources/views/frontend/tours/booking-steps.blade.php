@props(['tour', 'groupPricings', 'privatePricings'])

@php
    $currencySymbol = \App\Helpers\CurrencyHelper::current()?->symbol ?? '€';
@endphp

{{-- Booking Steps Component --}}
<div x-show="showStep2"
     x-cloak
     id="booking-step-2-block"
     class="p-6 md:p-8">
    
    <!-- Step 1: Sélection du tarif et de l'heure -->
    <div x-show="currentStep === 1" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="space-y-6">
        
        <!-- Header -->
        <h2 class="text-xl sm:text-2xl md:text-3xl font-bold text-gray-900 mb-6 sm:mb-8 flex items-center">
            <i class="fas fa-tags mr-3 text-xl sm:text-2xl" style="color: {{ primary_color() }};"></i>
            <span>Choisissez votre formule</span>
        </h2>
        
        <!-- Liste de toutes les options de tarifs -->
        <div class="space-y-3 sm:space-y-4">
            <template x-for="pricing in [...groupPricings, ...privatePricings]" :key="pricing.id">
                <div class="bg-white rounded-xl shadow-md border-2 transition-all duration-300 relative"
                     :class="selectedPricingId == pricing.id ? 'border-primary shadow-lg' : 'border-gray-200'">
                    
                    <!-- Header avec radio et prix -->
                    <div class="p-3 sm:p-5">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3 sm:gap-4">
                            <div class="flex items-start flex-1 min-w-0">
                                <input type="radio" 
                                       name="step1_pricing_selection"
                                       :value="pricing.id"
                                       :checked="selectedPricingId == pricing.id"
                                       @change="async () => { await onPricingChange(pricing); if(selectedTime) calculateTotal(); }"
                                       class="mt-1 w-5 h-5 mr-3 sm:mr-4 flex-shrink-0"
                                       style="accent-color: {{ primary_color() }};">
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-lg sm:text-xl font-bold text-gray-900 mb-1 truncate" x-text="pricing.title || (pricing.pricing_mode === 'group' ? 'Tarif Groupe' : 'Tarif Privé')"></h4>
                                    <p class="text-sm text-gray-600" x-text="formatDate(selectedDate)"></p>
                                </div>
                            </div>
                            <div class="text-left sm:text-right ml-8 sm:ml-4 flex-shrink-0">
                                <div class="text-2xl sm:text-3xl font-bold" 
                                     style="color: {{ primary_color() }};"
                                     x-text="getPricingTotalForDisplay(pricing)">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Détails uniquement pour l'option sélectionnée -->
                    <div x-show="selectedPricingId == pricing.id" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         class="px-5 pb-5 space-y-4 border-t border-gray-200">
                        
                        <!-- Description si disponible -->
                        <div x-show="pricing.description" class="pt-4 text-sm text-gray-600 italic" x-text="pricing.description"></div>
                        
                        <!-- Sélection de l'heure de départ -->
                        <div class="pt-4">
                            <label class="block text-base font-semibold text-gray-900 mb-3">
                                <i class="fas fa-clock mr-2" style="color: {{ primary_color() }};"></i>
                                Heure de départ
                            </label>
                            <div x-show="loadingTimes" class="text-center py-4">
                                <i class="fas fa-spinner fa-spin text-gray-400"></i>
                            </div>
                            <div x-show="!loadingTimes && departureTimes.length > 0" class="flex flex-wrap gap-2">
                                <template x-for="time in departureTimes" :key="time.id">
                                    <button type="button"
                                            @click="selectedTime = time.id; calculateTotal()"
                                            :class="selectedTime == time.id ? 'text-white' : 'bg-white text-gray-700 border-gray-300 hover:border-primary'"
                                            class="px-5 py-2.5 rounded-lg font-semibold text-sm border-2 transition-all duration-200"
                                            :style="selectedTime == time.id ? 'background-color: {{ primary_color() }}; border-color: {{ primary_color() }};' : ''"
                                            :disabled="!time.is_available">
                                        <span x-text="time.time"></span>
                                    </button>
                                </template>
                            </div>
                            <div x-show="!loadingTimes && departureTimes.length === 0" class="text-sm text-gray-500 italic">
                                Aucune heure configurée
                            </div>
                        </div>
                        
                        <!-- Politique d'annulation -->
                        <div class="flex items-start">
                            <i class="fas fa-check-circle mr-2 text-green-500 mt-0.5 flex-shrink-0 text-sm"></i>
                            <div class="text-xs sm:text-sm text-gray-600">
                                <span class="font-semibold text-gray-900">Annulation gratuite</span>
                                <span class="hidden sm:inline"> avant le <span x-text="getCancellationDate()"></span> (heure locale)</span>
                                <span class="sm:hidden"> avant le <span x-text="getCancellationDate()"></span></span>
                            </div>
                        </div>
                        
                        <!-- Breakdown du prix -->
                        <div class="space-y-2 pt-2">
                            <!-- Pour mode groupe -->
                            <template x-if="pricing.pricing_mode === 'group'">
                                <div class="space-y-1.5">
                                    <div x-show="adults > 0" class="flex justify-between items-center text-xs sm:text-sm gap-2">
                                        <span class="text-gray-700 truncate">
                                            <span x-text="adults"></span> Adulte(s) × 
                                            <span x-text="formatPrice(pricing.price)"></span>
                                        </span>
                                        <span class="font-semibold text-gray-900 flex-shrink-0" x-text="formatPrice(adults * pricing.price)"></span>
                                    </div>
                                    <div x-show="children > 0" class="flex justify-between items-center text-xs sm:text-sm gap-2">
                                        <span class="text-gray-700 truncate">
                                            <span x-text="children"></span> Enfant(s) × 
                                            <span x-text="formatPrice(pricing.child_price || pricing.price)"></span>
                                            <span x-show="pricing.child_price && pricing.child_price < pricing.price" 
                                                  class="ml-1 sm:ml-2 px-1.5 sm:px-2 py-0.5 rounded text-xs font-semibold bg-green-100 text-green-700"
                                                  x-text="'-' + Math.round(((pricing.price - pricing.child_price) / pricing.price) * 100) + '%'">
                                            </span>
                                        </span>
                                        <span class="font-semibold text-green-700 flex-shrink-0" x-text="formatPrice(children * (pricing.child_price || pricing.price))"></span>
                                    </div>
                                    <div x-show="infants > 0" class="flex justify-between items-center text-xs sm:text-sm gap-2">
                                        <span class="text-gray-700 truncate">
                                            <span x-text="infants"></span> Bébé(s) × 
                                            <span x-text="(pricing.infant_price && pricing.infant_price > 0) ? formatPrice(pricing.infant_price) : 'Gratuit'"></span>
                                        </span>
                                        <span class="font-semibold text-blue-700 flex-shrink-0" x-text="(pricing.infant_price && pricing.infant_price > 0) ? formatPrice(infants * pricing.infant_price) : 'Gratuit'"></span>
                                    </div>
                                </div>
                            </template>
                            
                            <!-- Pour mode privé -->
                            <template x-if="pricing.pricing_mode === 'private'">
                                <div class="flex justify-between items-center text-xs sm:text-sm gap-2">
                                    <span class="text-gray-700 truncate">
                                        <span x-text="participants"></span> personne(s) × 
                                        <span x-text="formatPrice(participants > 0 ? getPrivatePriceForParticipants(pricing, participants) / participants : getPrivatePriceForParticipants(pricing, 1))"></span>
                                    </span>
                                    <span class="font-semibold text-gray-900 flex-shrink-0" x-text="formatPrice(getPrivatePriceForParticipants(pricing, participants))"></span>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Options supplémentaires (dans Step 1) -->
                        <div x-show="selectedPricingId == pricing.id && !loadingAddons && addons.length > 0" 
                             class="pt-5 border-t space-y-4"
                             style="border-color: {{ primary_color() }};">
                            <div>
                                <h4 class="text-base font-bold text-gray-900 mb-4">
                                    <i class="fas fa-plus-circle mr-2" style="color: {{ primary_color() }};"></i>
                                    Options supplémentaires
                                </h4>
                                <div class="space-y-2">
                                    <template x-for="addon in addons" :key="addon.id">
                                        <label class="flex flex-col sm:flex-row sm:items-center justify-between p-3 border rounded-lg transition-all gap-2 sm:gap-3"
                                               :class="addon.is_included ? 'border-gray-200 cursor-default' : (addon.is_required ? 'border-red-300 bg-red-50 cursor-pointer' : (selectedAddons[addon.id] ? 'border-gray-400 bg-gray-50 hover:bg-gray-100 cursor-pointer' : 'border-gray-200 bg-white hover:bg-gray-50 cursor-pointer'))">
                                            <div class="flex items-center flex-1 min-w-0">
                                                <input type="checkbox" 
                                                       :value="addon.id"
                                                       :checked="addon.is_required || addon.is_included || selectedAddons[addon.id]"
                                                       :disabled="addon.is_required || addon.is_included"
                                                       @change="if (!addon.is_required && !addon.is_included) { selectedAddons[addon.id] = selectedAddons[addon.id] ? undefined : 1; calculateTotal(); }"
                                                       class="w-4 h-4 rounded border-gray-300 text-gray-600 focus:ring-gray-500 mr-3 flex-shrink-0"
                                                       :class="(addon.is_required || addon.is_included) ? 'cursor-not-allowed opacity-60' : ''"
                                                       :style="addon.is_included ? 'accent-color: #10b981;' : 'accent-color: {{ primary_color() }};'">
                                                <div class="flex-1 min-w-0">
                                                    <div class="flex items-center gap-2 flex-wrap">
                                                        <div class="text-xs sm:text-sm font-medium text-gray-900 truncate" x-text="addon.name"></div>
                                                        <span x-show="addon.is_required && !addon.is_included" 
                                                              class="px-2 py-0.5 rounded text-xs font-semibold bg-red-600 text-white flex-shrink-0">
                                                            Obligatoire
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-left sm:text-right ml-7 sm:ml-3 flex-shrink-0" x-show="!addon.is_included">
                                                <div class="text-xs sm:text-sm font-semibold text-gray-900"
                                                     x-text="addon.pricing_type === 'free' ? 'Gratuit' : getAddonPriceLabel(addon)">
                                                </div>
                                            </div>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Total et bouton Réserver maintenant -->
                        <div class="pt-4 border-t-2 border-gray-300 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 sm:gap-4">
                            <div>
                                <div class="text-xs sm:text-sm font-semibold text-gray-600">TOTAL</div>
                            </div>
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div class="text-right flex-1 sm:flex-none">
                                    <div class="text-xl sm:text-2xl font-bold"
                                         style="color: {{ primary_color() }};"
                                         x-text="selectedPricingId == pricing.id && totalPrice ? formatPrice(totalPrice) : getPricingTotalForDisplay(pricing)">
                                    </div>
                                </div>
                                <button type="button"
                                        @click="addToCart()"
                                        :disabled="!selectedTime || selectedPricingId != pricing.id || !totalPrice || !areRequiredAddonsSelected()"
                                        class="flex-1 sm:flex-none px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg font-bold text-sm sm:text-base shadow-md hover:shadow-lg transition-all duration-300 disabled:bg-gray-400 disabled:cursor-not-allowed disabled:opacity-50 whitespace-nowrap"
                                        style="background-color: {{ primary_color() }}; color: white;">
                                    <span class="hidden sm:inline">Ajouter au panier</span>
                                    <span class="sm:hidden">Au panier</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Breakdown simple pour les options non sélectionnées -->
                    <div x-show="selectedPricingId != pricing.id" 
                         class="px-3 sm:px-5 pb-3 sm:pb-5 border-t border-gray-200 pt-3 sm:pt-4">
                        <div class="space-y-1.5">
                            <!-- Pour mode groupe -->
                            <template x-if="pricing.pricing_mode === 'group'">
                                <div class="space-y-1.5">
                                    <div x-show="adults > 0" class="flex justify-between items-center text-xs sm:text-sm text-gray-600 gap-2">
                                        <span class="truncate">
                                            <span x-text="adults"></span> Adulte(s) × 
                                            <span x-text="formatPrice(pricing.price)"></span>
                                        </span>
                                        <span class="font-semibold flex-shrink-0" x-text="formatPrice(adults * pricing.price)"></span>
                                    </div>
                                    <div x-show="children > 0" class="flex justify-between items-center text-xs sm:text-sm text-gray-600 gap-2">
                                        <span class="truncate">
                                            <span x-text="children"></span> Enfant(s) × 
                                            <span x-text="formatPrice(pricing.child_price || pricing.price)"></span>
                                            <span x-show="pricing.child_price && pricing.child_price < pricing.price" 
                                                  class="ml-1 sm:ml-2 px-1.5 sm:px-2 py-0.5 rounded text-xs font-semibold bg-green-100 text-green-700"
                                                  x-text="'-' + Math.round(((pricing.price - pricing.child_price) / pricing.price) * 100) + '%'">
                                            </span>
                                        </span>
                                        <span class="font-semibold text-green-700 flex-shrink-0" x-text="formatPrice(children * (pricing.child_price || pricing.price))"></span>
                                    </div>
                                    <div x-show="infants > 0" class="flex justify-between items-center text-xs sm:text-sm text-gray-600 gap-2">
                                        <span class="truncate">
                                            <span x-text="infants"></span> Bébé(s) × 
                                            <span x-text="(pricing.infant_price && pricing.infant_price > 0) ? formatPrice(pricing.infant_price) : 'Gratuit'"></span>
                                        </span>
                                        <span class="font-semibold text-blue-700 flex-shrink-0" x-text="(pricing.infant_price && pricing.infant_price > 0) ? formatPrice(infants * pricing.infant_price) : 'Gratuit'"></span>
                                    </div>
                                </div>
                            </template>
                            
                            <!-- Pour mode privé -->
                            <template x-if="pricing.pricing_mode === 'private'">
                                <div class="flex justify-between items-center text-xs sm:text-sm text-gray-600 gap-2">
                                    <span class="truncate">
                                        <span x-text="participants"></span> personne(s) × 
                                        <span x-text="formatPrice(participants > 0 ? getPrivatePriceForParticipants(pricing, participants) / participants : getPrivatePriceForParticipants(pricing, 1))"></span>
                                    </span>
                                    <span class="font-semibold flex-shrink-0" x-text="formatPrice(getPrivatePriceForParticipants(pricing, participants))"></span>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Bouton Réserver maintenant pour les options non sélectionnées -->
                        <div class="pt-3 sm:pt-4 border-t-2 border-gray-300 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2 sm:gap-4">
                            <div>
                                <div class="text-xs sm:text-sm font-semibold text-gray-600">TOTAL</div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 sm:gap-4 w-full sm:w-auto">
                                <div class="text-left sm:text-right flex-1 sm:flex-none">
                                    <div class="text-lg sm:text-xl md:text-2xl font-bold"
                                         style="color: {{ primary_color() }};"
                                         x-text="getPricingTotalForDisplay(pricing)">
                                    </div>
                                </div>
                                <button type="button"
                                        @click="proceedToBooking()"
                                        :disabled="!selectedTime || selectedPricingId != pricing.id || !totalPrice"
                                        class="flex-1 sm:flex-none w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg font-bold text-sm sm:text-base shadow-md hover:shadow-lg transition-all duration-300 disabled:bg-gray-400 disabled:cursor-not-allowed disabled:opacity-50 whitespace-nowrap"
                                        style="background-color: {{ primary_color() }}; color: white;">
                                    <span class="hidden sm:inline">Réserver maintenant</span>
                                    <span class="sm:hidden">Réserver</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        
        <!-- Message si aucun tarif -->
        <div x-show="groupPricings.length === 0 && privatePricings.length === 0" 
             class="bg-white rounded-lg p-8 text-center border border-gray-200">
            <i class="fas fa-exclamation-triangle text-gray-400 text-4xl mb-3"></i>
            <p class="text-sm text-gray-500">Aucun tarif configuré pour ce tour</p>
        </div>
    </div>

    <!-- Step 2: Récapitulatif final style image (conservé pour compatibilité mais non utilisé) -->
    <div x-show="currentStep === 3" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-y-4"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="space-y-4">
        
        <!-- Liste de toutes les options de tarifs -->
        <div class="space-y-4">
            <!-- Option sélectionnée avec tous les détails -->
            <template x-for="pricing in [...groupPricings, ...privatePricings]" :key="pricing.id">
                <div class="bg-white rounded-lg border-2 transition-all duration-300 relative"
                     :class="selectedPricingId == pricing.id ? 'border-green-500' : 'border-gray-200'">
                    
                    <!-- Header avec radio et prix -->
                    <div class="p-5">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start flex-1">
                                <input type="radio" 
                                       name="final_pricing_selection"
                                       :value="pricing.id"
                                       :checked="selectedPricingId == pricing.id"
                                       @change="async () => { await onPricingChange(pricing); if(selectedTime) calculateTotal(); }"
                                       class="mt-1 w-5 h-5 mr-4 flex-shrink-0" 
                                       style="accent-color: #10b981;">
                                <div class="flex-1">
                                    <h4 class="text-lg font-bold text-gray-900 mb-1" x-text="pricing.title || (pricing.pricing_mode === 'group' ? 'Tarif Groupe' : 'Tarif Privé')"></h4>
                                    <p class="text-sm text-gray-600" x-text="formatDate(selectedDate)"></p>
                                </div>
                            </div>
                            <div class="text-right ml-4">
                                <div class="text-2xl font-bold text-gray-900" 
                                     x-text="getPricingTotalForDisplay(pricing)">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Détails uniquement pour l'option sélectionnée -->
                    <div x-show="selectedPricingId == pricing.id" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         class="px-5 pb-5 space-y-4 border-t border-gray-200">
                        
                        <!-- Description si disponible -->
                        <div x-show="pricing.description" class="pt-4 text-sm text-gray-600 italic" x-text="pricing.description"></div>
                        
                        <!-- Heure de départ -->
                        <div class="pt-4">
                            <button type="button"
                                    class="px-4 py-2 rounded-lg font-semibold text-sm border-2 transition-all"
                                    style="border-color: #10b981; background-color: #10b981; color: white;"
                                    x-text="getSelectedTimeLabel()">
                            </button>
                        </div>
                        
                        <!-- Politique d'annulation -->
                        <div class="flex items-start">
                            <i class="fas fa-check-circle mr-2 text-green-500 mt-0.5 flex-shrink-0"></i>
                            <div class="text-sm text-gray-600">
                                <span class="font-semibold text-gray-900">Annulation gratuite</span>
                                <span> avant le <span x-text="getCancellationDate()"></span> (heure locale)</span>
                            </div>
                        </div>
                        
                        <!-- Breakdown du prix -->
                        <div class="space-y-2 pt-2">
                            <!-- Pour mode groupe -->
                            <template x-if="pricing.pricing_mode === 'group'">
                                <div class="space-y-1.5">
                                    <div x-show="adults > 0" class="flex justify-between items-center text-sm">
                                        <span class="text-gray-700">
                                            <span x-text="adults"></span> Adulte(s) × 
                                            <span x-text="formatPrice(pricing.price)"></span>
                                        </span>
                                        <span class="font-semibold text-gray-900" x-text="formatPrice(adults * pricing.price)"></span>
                                    </div>
                                    <div x-show="children > 0" class="flex justify-between items-center text-sm">
                                        <span class="text-gray-700">
                                            <span x-text="children"></span> Enfant(s) × 
                                            <span x-text="formatPrice(pricing.child_price || pricing.price)"></span>
                                            <span x-show="pricing.child_price && pricing.child_price < pricing.price" 
                                                  class="ml-2 px-2 py-0.5 rounded text-xs font-semibold bg-green-100 text-green-700"
                                                  x-text="'-' + Math.round(((pricing.price - pricing.child_price) / pricing.price) * 100) + '%'">
                                            </span>
                                        </span>
                                        <span class="font-semibold text-green-700" x-text="formatPrice(children * (pricing.child_price || pricing.price))"></span>
                                    </div>
                                    <div x-show="infants > 0" class="flex justify-between items-center text-sm">
                                        <span class="text-gray-700">
                                            <span x-text="infants"></span> Bébé(s) × 
                                            <span x-text="(pricing.infant_price && pricing.infant_price > 0) ? formatPrice(pricing.infant_price) : 'Gratuit'"></span>
                                        </span>
                                        <span class="font-semibold text-blue-700" x-text="(pricing.infant_price && pricing.infant_price > 0) ? formatPrice(infants * pricing.infant_price) : 'Gratuit'"></span>
                                    </div>
                                </div>
                            </template>
                            
                            <!-- Pour mode privé -->
                            <template x-if="pricing.pricing_mode === 'private'">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-700">
                                        <span x-text="participants"></span> personne(s) × 
                                        <span x-text="formatPrice(participants > 0 ? getPrivatePriceForParticipants(pricing, participants) / participants : getPrivatePriceForParticipants(pricing, 1))"></span>
                                    </span>
                                    <span class="font-semibold text-gray-900" x-text="formatPrice(getPrivatePriceForParticipants(pricing, participants))"></span>
                                </div>
                            </template>
                            
                            <!-- Options supplémentaires (si calculées) - Afficher tous les addons, y compris ceux inclus pour group -->
                            <template x-if="priceData && priceData.addons && priceData.addons.length > 0 && selectedPricingId == pricing.id">
                                <div class="pt-2 mt-2 border-t border-gray-200 space-y-1.5">
                                    <template x-for="addon in (priceData && priceData.addons ? priceData.addons : [])" :key="addon.addon_id">
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-gray-700" x-text="addon.addon_name"></span>
                                            <span class="font-semibold text-gray-900" 
                                                  x-show="!addon.is_included || pricing.pricing_mode !== 'group'"
                                                  x-text="addon.total_price ? formatPrice(addon.total_price) : ''">
                                            </span>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Total et bouton Book Now -->
                        <div class="pt-6 border-t-2 flex items-center justify-between"
                             style="border-color: {{ primary_color() }};">
                            <div>
                                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">TOTAL</div>
                                <div class="text-xs text-gray-600">Tous les frais inclus</div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <div class="text-2xl sm:text-3xl font-bold" 
                                         style="color: {{ primary_color() }};"
                                         x-text="selectedPricingId == pricing.id && totalPrice ? formatPrice(totalPrice) : getPricingTotalForDisplay(pricing)">
                                    </div>
                                </div>
                                <button type="button" 
                                        @click="addToCart()"
                                        :disabled="!totalPrice || !selectedTime || selectedPricingId != pricing.id"
                                        class="px-6 py-3 rounded-lg font-bold text-sm sm:text-base transition-all duration-300 disabled:bg-gray-400 disabled:cursor-not-allowed disabled:opacity-50 shadow-lg hover:shadow-xl"
                                        style="background-color: {{ primary_color() }}; color: white;">
                                    <i class="fas fa-shopping-cart mr-2"></i>
                                    Ajouter au panier
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Breakdown simple pour les options non sélectionnées -->
                    <div x-show="selectedPricingId != pricing.id" 
                         class="px-3 sm:px-5 pb-3 sm:pb-5 border-t border-gray-200 pt-3 sm:pt-4">
                        <div class="space-y-1.5">
                            <!-- Pour mode groupe -->
                            <template x-if="pricing.pricing_mode === 'group'">
                                <div class="space-y-1.5">
                                    <div x-show="adults > 0" class="flex justify-between items-center text-xs sm:text-sm text-gray-600 gap-2">
                                        <span class="truncate">
                                            <span x-text="adults"></span> Adulte(s) × 
                                            <span x-text="formatPrice(pricing.price)"></span>
                                        </span>
                                        <span class="font-semibold flex-shrink-0" x-text="formatPrice(adults * pricing.price)"></span>
                                    </div>
                                    <div x-show="children > 0" class="flex justify-between items-center text-xs sm:text-sm text-gray-600 gap-2">
                                        <span class="truncate">
                                            <span x-text="children"></span> Enfant(s) × 
                                            <span x-text="formatPrice(pricing.child_price || pricing.price)"></span>
                                            <span x-show="pricing.child_price && pricing.child_price < pricing.price" 
                                                  class="ml-1 sm:ml-2 px-1.5 sm:px-2 py-0.5 rounded text-xs font-semibold bg-green-100 text-green-700"
                                                  x-text="'-' + Math.round(((pricing.price - pricing.child_price) / pricing.price) * 100) + '%'">
                                            </span>
                                        </span>
                                        <span class="font-semibold text-green-700 flex-shrink-0" x-text="formatPrice(children * (pricing.child_price || pricing.price))"></span>
                                    </div>
                                    <div x-show="infants > 0" class="flex justify-between items-center text-xs sm:text-sm text-gray-600 gap-2">
                                        <span class="truncate">
                                            <span x-text="infants"></span> Bébé(s) × 
                                            <span x-text="(pricing.infant_price && pricing.infant_price > 0) ? formatPrice(pricing.infant_price) : 'Gratuit'"></span>
                                        </span>
                                        <span class="font-semibold text-blue-700 flex-shrink-0" x-text="(pricing.infant_price && pricing.infant_price > 0) ? formatPrice(infants * pricing.infant_price) : 'Gratuit'"></span>
                                    </div>
                                </div>
                            </template>
                            
                            <!-- Pour mode privé -->
                            <template x-if="pricing.pricing_mode === 'private'">
                                <div class="flex justify-between items-center text-xs sm:text-sm text-gray-600 gap-2">
                                    <span class="truncate">
                                        <span x-text="participants"></span> personne(s) × 
                                        <span x-text="formatPrice(participants > 0 ? getPrivatePriceForParticipants(pricing, participants) / participants : getPrivatePriceForParticipants(pricing, 1))"></span>
                                    </span>
                                    <span class="font-semibold flex-shrink-0" x-text="formatPrice(getPrivatePriceForParticipants(pricing, participants))"></span>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Bouton Réserver maintenant pour les options non sélectionnées -->
                        <div class="pt-3 sm:pt-4 border-t-2 border-gray-300 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2 sm:gap-4">
                            <div>
                                <div class="text-xs sm:text-sm font-semibold text-gray-600">TOTAL</div>
                            </div>
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3 sm:gap-4 w-full sm:w-auto">
                                <div class="text-left sm:text-right flex-1 sm:flex-none">
                                    <div class="text-lg sm:text-xl md:text-2xl font-bold"
                                         style="color: {{ primary_color() }};"
                                         x-text="getPricingTotalForDisplay(pricing)">
                                    </div>
                                </div>
                                <button type="button"
                                        @click="proceedToBooking()"
                                        :disabled="!selectedTime || selectedPricingId != pricing.id || !totalPrice"
                                        class="flex-1 sm:flex-none w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 rounded-lg font-bold text-sm sm:text-base shadow-md hover:shadow-lg transition-all duration-300 disabled:bg-gray-400 disabled:cursor-not-allowed disabled:opacity-50 whitespace-nowrap"
                                        style="background-color: {{ primary_color() }}; color: white;">
                                    <span class="hidden sm:inline">Réserver maintenant</span>
                                    <span class="sm:hidden">Réserver</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        
        <!-- Message si aucun tarif -->
        <div x-show="groupPricings.length === 0 && privatePricings.length === 0" 
             class="bg-white rounded-lg p-8 text-center border border-gray-200">
            <i class="fas fa-exclamation-triangle text-gray-400 text-4xl mb-3"></i>
            <p class="text-sm text-gray-500">Aucun tarif configuré pour ce tour</p>
        </div>
        
        <!-- Bouton retour -->
        <div class="flex justify-center pt-4">
            <button type="button" 
                    @click="currentStep = 2"
                    class="px-6 py-3 rounded-lg font-semibold text-base border-2 border-gray-300 text-gray-700 hover:bg-gray-50 transition-all duration-300 flex items-center justify-center">
                <i class="fas fa-arrow-left mr-2"></i>
                <span>Retour</span>
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Booking Step 2 Component
    document.addEventListener('alpine:init', () => {
        Alpine.data('bookingStep2', (tourId, groupPricings = [], privatePricings = []) => ({
            tourId: tourId,
            showStep2: false,
            currentStep: 1,
            pricingMode: '',
            selectedPricingId: null,
            groupPricings: groupPricings,
            privatePricings: privatePricings,
            selectedDate: '',
            selectedTime: '',
            departureTimes: [],
            loadingTimes: false,
            participants: 1,
            adults: 1,
            children: 0,
            infants: 0,
            addons: [],
            selectedAddons: {},
            loadingAddons: false,
            totalPrice: null,
            priceData: null,
            
            formatPrice(price) {
                if (!price || price === null) return 'À consulter';
                @php
                    $currentCurrency = \App\Helpers\CurrencyHelper::current();
                    $currencySymbol = $currentCurrency?->symbol ?? '€';
                @endphp
                return '{{ $currencySymbol }}' + parseFloat(price).toFixed(2);
            },

            init() {
                // Load departure times immediately
                this.loadDepartureTimes();
                
                // Écouter les demandes de données depuis le bloc fixe
                window.addEventListener('request-booking-data', () => {
                    window.bookingDataCache = {
                        selectedDate: this.selectedDate,
                        selectedTime: this.selectedTime,
                        pricingMode: this.pricingMode,
                        selectedPricingId: this.selectedPricingId,
                        participants: this.participants,
                        adults: this.adults,
                        children: this.children,
                        infants: this.infants,
                        selectedAddons: this.selectedAddons
                    };
                });
                
                // Restaurer la sélection si présente dans l'URL (après le chargement initial)
                this.$nextTick(async () => {
                    if (this.selectedPricingId) {
                        // Sauvegarder l'heure sélectionnée depuis l'URL
                        const savedSelectedTime = this.selectedTime;
                        
                        // Trouver le pricing correspondant
                        const allPricings = [...this.groupPricings, ...this.privatePricings];
                        const pricing = allPricings.find(p => p.id == this.selectedPricingId);
                        if (pricing) {
                            this.onPricingChange(pricing);
                            // Recharger les heures de départ et restaurer la sélection après
                            await this.loadDepartureTimes();
                            // Restaurer l'heure sélectionnée si elle existe
                            if (savedSelectedTime) {
                                this.selectedTime = savedSelectedTime;
                                this.calculateTotal();
                            }
                        }
                    }
                });
            },

            async onPricingChange(pricing) {
                this.pricingMode = pricing.pricing_mode;
                this.selectedPricingId = pricing.id;
                this.selectedAddons = {};
                // Charger les addons quand une formule est sélectionnée
                await this.loadAddons();
            },
            
            onPricingModeChange() {
                this.selectedPricingId = null;
                this.selectedAddons = {};
            },

            async loadDepartureTimes() {
                // Load all departure times for the tour (independent of date)
                this.loadingTimes = true;
                try {
                    const response = await fetch(`/api/v1/tours/${this.tourId}/times`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const result = await response.json();
                    
                    if (result.success && result.times) {
                        this.departureTimes = result.times;
                        // Auto-select first available time if none selected (mais ne pas écraser une sélection existante)
                        const currentSelectedTime = this.selectedTime;
                        if (!currentSelectedTime && this.departureTimes.length > 0) {
                            const firstAvailable = this.departureTimes.find(t => t.is_available);
                            if (firstAvailable) {
                                this.selectedTime = firstAvailable.id;
                            }
                        }
                    } else {
                        this.departureTimes = [];
                    }
                } catch (error) {
                    console.error('Error loading departure times:', error);
                    this.departureTimes = [];
                } finally {
                    this.loadingTimes = false;
                }
            },

            async loadAddons() {
                if (!this.pricingMode) {
                    this.addons = [];
                    return;
                }

                // Use selectedDate if available, otherwise use today's date
                const dateToUse = this.selectedDate || new Date().toISOString().split('T')[0];
                
                // Calculate total participants based on pricing mode
                const totalParticipants = this.pricingMode === 'group' 
                    ? (this.adults + this.children + this.infants)
                    : this.participants;

                this.loadingAddons = true;
                try {
                    const response = await fetch(`/api/v1/tours/${this.tourId}/pricing/${this.pricingMode}/addons?date=${dateToUse}&participants=${totalParticipants}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const result = await response.json();
                    
                    if (result.success && result.addons) {
                        this.addons = result.addons;
                        this.selectedAddons = {};
                        this.addons.forEach(addon => {
                            // S'assurer que les addons requis et inclus sont toujours sélectionnés
                            if (addon.is_required || addon.is_included) {
                                this.selectedAddons[addon.id] = 1;
                            }
                        });
                        
                        // Vérifier que tous les addons requis sont bien sélectionnés
                        const requiredAddons = this.addons.filter(a => a.is_required && !a.is_included);
                        requiredAddons.forEach(addon => {
                            if (!this.selectedAddons[addon.id]) {
                                this.selectedAddons[addon.id] = 1;
                            }
                        });
                        
                        // Toujours rester sur Step 1 (les options supplémentaires sont maintenant dans Step 1)
                        this.calculateTotal();
                    } else {
                        this.addons = [];
                    }
                } catch (error) {
                    console.error('Error loading addons:', error);
                    this.addons = [];
                } finally {
                    this.loadingAddons = false;
                }
            },

            getAddonPriceLabel(addon) {
                if (addon.pricing_type === 'per_person') {
                    return `+{{ $currencySymbol }}${parseFloat(addon.price).toFixed(2)}`;
                } else if (addon.pricing_type === 'per_group') {
                    return `+{{ $currencySymbol }}${parseFloat(addon.price).toFixed(2)}`;
                }
                return 'Gratuit';
            },
            
            // Vérifier que tous les addons requis sont sélectionnés
            areRequiredAddonsSelected() {
                const requiredAddons = this.addons.filter(a => a.is_required && !a.is_included);
                return requiredAddons.every(addon => this.selectedAddons[addon.id] && this.selectedAddons[addon.id] > 0);
            },
            

            async calculateTotal() {
                const data = {
                    tour_id: this.tourId,
                    date: this.selectedDate,
                    pricing_mode: this.pricingMode,
                    pricing_id: this.selectedPricingId,
                    adults: this.pricingMode === 'group' ? this.adults : this.participants,
                    children: this.pricingMode === 'group' ? this.children : 0,
                    infants: this.pricingMode === 'group' ? this.infants : 0,
                    selected_addons: this.selectedAddons,
                };

                // Add tour_date_id if time is selected
                if (this.selectedTime) {
                    data.tour_date_id = this.selectedTime;
                }

                try {
                    const response = await fetch('/api/v1/calculate-price', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                        },
                        body: JSON.stringify(data)
                    });

                    // Check if response is JSON
                    const contentType = response.headers.get('content-type');
                    if (!contentType || !contentType.includes('application/json')) {
                        const text = await response.text();
                        console.error('API returned non-JSON response:', text.substring(0, 200));
                        throw new Error('Server returned HTML instead of JSON. Check server logs for errors.');
                    }

                    const result = await response.json();
                    
                    if (result.success) {
                        this.priceData = result.data;
                        this.totalPrice = result.data.total_price;
                        
                        // Émettre un événement pour mettre à jour le bloc fixe en bas
                        window.dispatchEvent(new CustomEvent('total-price-updated', {
                            detail: {
                                totalPrice: this.totalPrice,
                                selectedTime: this.selectedTime,
                                currentStep: this.currentStep
                            }
                        }));
                    } else {
                        console.error('Price calculation failed:', result.message);
                        this.priceData = null;
                        this.totalPrice = null;
                    }
                } catch (error) {
                    console.error('Error calculating price:', error);
                    this.priceData = null;
                    this.totalPrice = null;
                }
            },

            formatDate(dateStr) {
                if (!dateStr) return '';
                const date = new Date(dateStr);
                return date.toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            },

            getSelectedTimeLabel() {
                if (!this.selectedTime || !this.departureTimes.length) return 'Non sélectionné';
                const time = this.departureTimes.find(t => t.id == this.selectedTime);
                return time ? time.time : 'Non sélectionné';
            },
            
            getSelectedPricingTitle() {
                if (!this.selectedPricingId) return '';
                const allPricings = [...this.groupPricings, ...this.privatePricings];
                const selected = allPricings.find(p => p.id == this.selectedPricingId);
                return selected && selected.title ? selected.title : '';
            },
            
            // Fonction pour obtenir le prix private selon le nombre de participants
            getPrivatePriceForParticipants(pricing, participants) {
                if (!pricing || pricing.pricing_mode !== 'private' || !pricing.private_price_tiers) {
                    return pricing?.price || 0;
                }
                
                // Trouver le tier qui correspond au nombre de participants
                const tier = pricing.private_price_tiers.find(t => 
                    participants >= t.min_people && participants <= t.max_people
                );
                
                return tier ? tier.price : (pricing.price || 0);
            },
            
            getPricingTotalForDisplay(pricing) {
                if (!pricing || !pricing.price) return 'À consulter';
                
                if (pricing.pricing_mode === 'group') {
                    const adultTotal = (this.adults || 0) * pricing.price;
                    const childTotal = (this.children || 0) * (pricing.child_price || pricing.price);
                    // Ne calculer le prix des bébés que si le prix existe et est > 0
                    const infantTotal = (this.infants || 0) * ((pricing.infant_price && pricing.infant_price > 0) ? pricing.infant_price : 0);
                    const total = adultTotal + childTotal + infantTotal;
                    return this.formatPrice(total);
                } else {
                    // Mode privé: utiliser le prix du tier correspondant au nombre de participants
                    const privatePrice = this.getPrivatePriceForParticipants(pricing, this.participants || 1);
                    return this.formatPrice(privatePrice);
                }
            },
            
            getCancellationDate() {
                if (!this.selectedDate) return '';
                const date = new Date(this.selectedDate);
                date.setDate(date.getDate() - 1);
                return date.toLocaleDateString('fr-FR', { 
                    day: 'numeric', 
                    month: 'long', 
                    year: 'numeric' 
                });
            },

            async addToCart() {
                if (!this.totalPrice || !this.selectedTime) return;

                const data = {
                    date: this.selectedDate,
                    pricing_mode: this.pricingMode,
                    pricing_id: this.selectedPricingId,
                    tour_date_id: this.selectedTime,
                    adults: this.pricingMode === 'group' ? this.adults : this.participants,
                    children: this.pricingMode === 'group' ? this.children : 0,
                    infants: this.pricingMode === 'group' ? this.infants : 0,
                    selected_addons: this.selectedAddons || {},
                    total_price: this.totalPrice,
                    _token: document.querySelector('meta[name="csrf-token"]')?.content || ''
                };

                try {
                    const response = await fetch(`/cart/add/${this.tourId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': data._token,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(data)
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Rediriger vers le panier avec un message de succès
                        window.location.href = '/cart?added=1';
                    } else {
                        alert('Erreur lors de l\'ajout au panier: ' + (result.message || 'Erreur inconnue'));
                    }
                } catch (error) {
                    console.error('Error adding to cart:', error);
                    alert('Erreur lors de l\'ajout au panier. Veuillez réessayer.');
                }
            },

            async proceedToBooking() {
                if (!this.totalPrice || !this.selectedTime) {
                    alert('Veuillez d\'abord sélectionner une formule et une heure de départ.');
                    return;
                }

                if (!this.selectedPricingId) {
                    alert('Veuillez d\'abord sélectionner une formule.');
                    return;
                }

                // Préparer les données pour l'ajout au panier
                const cartData = {
                    date: this.selectedDate,
                    pricing_mode: this.pricingMode,
                    pricing_id: this.selectedPricingId,
                    tour_date_id: this.selectedTime,
                    adults: this.pricingMode === 'group' ? this.adults : this.participants,
                    children: this.pricingMode === 'group' ? this.children : 0,
                    infants: this.pricingMode === 'group' ? this.infants : 0,
                    selected_addons: this.selectedAddons || {},
                    total_price: this.totalPrice,
                    _token: '{{ csrf_token() }}'
                };

                try {
                    // Ajouter au panier via AJAX
                    const response = await fetch(`/cart/add/${this.tourId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(cartData)
                    });

                    const result = await response.json();

                    if (response.ok && result.success) {
                        // Rediriger vers le panier
                        window.location.href = '/cart?added=1';
                    } else {
                        throw new Error(result.message || 'Erreur lors de l\'ajout au panier');
                    }
                } catch (error) {
                    console.error('Error adding to cart:', error);
                    alert('Erreur lors de l\'ajout au panier. Veuillez réessayer.');
                }
            }
        }));
    });
</script>
@endpush

