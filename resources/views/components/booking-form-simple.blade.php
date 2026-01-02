@props(['tour', 'activePromotion'])

@php
    $currentCurrency = \App\Helpers\CurrencyHelper::current();
    $currencySymbol = $currentCurrency?->symbol ?: '€';
    $primaryColor = primary_color();
    
    // Check if tour has any active pricings
    $hasActivePricings = $tour->pricings()
        ->where('is_active', true)
        ->where(function($query) {
            $query->whereHas('groupPrices')
                  ->orWhereHas('privatePrices');
        })
        ->exists();
    
    // Get default pricing for display
    $defaultPricing = $tour->defaultPricing();
    $basePrice = null;
    $promoPrice = null;
    
    if ($defaultPricing && !$defaultPricing->requiresConsultation()) {
        $basePrice = (float)$defaultPricing->price_min;
        if ($activePromotion) {
            $promoPrice = (float)$activePromotion->calculateDiscountedPrice($basePrice);
        }
    }
    
    $displayPrice = $promoPrice ?? $basePrice;
    $formattedPrice = $displayPrice ? \App\Helpers\CurrencyHelper::format(\App\Helpers\CurrencyHelper::convert($displayPrice)) : 'À consulter';
@endphp

@if(!$hasActivePricings)
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
        <div class="text-center py-8">
            <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Tarifs non configurés</h3>
        </div>
    </div>
@else
<div id="booking-form-container" class="bg-white rounded-xl shadow-lg border border-gray-200 p-6" 
     x-data="simpleBookingForm({{ $tour->id }})"
     style="background: linear-gradient(to bottom, #ffffff 0%, #f9fafb 100%);">
    
    <!-- Price Display -->
    <div class="mb-6 pb-6 border-b border-gray-200">
        <div class="text-center">
            @if($promoPrice && $basePrice)
                <div class="text-sm text-gray-500 mb-1">Prix promotion</div>
                <div class="text-3xl font-bold text-gray-900">
                    <span class="line-through text-gray-400 text-xl mr-2">{{ \App\Helpers\CurrencyHelper::format(\App\Helpers\CurrencyHelper::convert($basePrice)) }}</span>
                    <span style="color: {{ $primaryColor }};">{{ $formattedPrice }}</span>
                </div>
                <div class="text-sm text-gray-500 mt-1">par personne</div>
            @elseif($displayPrice)
                <div class="text-sm text-gray-500 mb-1">À partir de</div>
                <div class="text-3xl font-bold text-gray-900">{{ $formattedPrice }}</div>
                <div class="text-sm text-gray-500 mt-1">par personne</div>
            @else
                <div class="text-3xl font-bold text-gray-900">À consulter</div>
            @endif
        </div>
    </div>

    <!-- Date Field -->
    <div id="booking-date-field" class="mb-6 relative" x-data="{ showDateDropdown: false }" @click.away="showDateDropdown = false">
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fas fa-calendar-alt mr-2" style="color: {{ $primaryColor }};"></i>Date de départ *
        </label>
        <button type="button" 
                @click="showDateDropdown = !showDateDropdown; if(showDateDropdown) initCalendar();"
                class="w-full flex items-center justify-between p-4 border-2 border-gray-300 rounded-lg hover:border-gray-400 transition-all bg-white text-left">
            <div class="flex-1">
                <div class="text-sm font-semibold text-gray-900" x-text="selectedDate ? formatDate(selectedDate) : 'Sélectionner une date'"></div>
                <div class="text-xs text-gray-500 mt-1" x-show="selectedDate" x-text="getDateDayName(selectedDate)"></div>
            </div>
            <i class="fas fa-calendar-alt text-gray-400"></i>
        </button>
        <input type="hidden" 
               id="booking_date" 
               x-model="selectedDate" 
               required>

        <!-- Date Picker Dropdown -->
        <div x-show="showDateDropdown" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute w-full mt-2 bg-white rounded-lg shadow-xl border border-gray-200 p-4"
             style="transform-origin: top; z-index: 50;">
            
            <!-- Month Navigation -->
            <div class="flex items-center justify-between mb-4">
                <button type="button" 
                        @click="previousMonth()"
                        :disabled="isPastMonth()"
                        class="p-2 rounded-lg hover:bg-gray-100 transition-colors disabled:opacity-30 disabled:cursor-not-allowed"
                        :style="!isPastMonth() ? 'color: {{ $primaryColor }};' : ''">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <div class="text-base font-bold text-gray-900" x-text="getCurrentMonthYear()"></div>
                <button type="button" 
                        @click="nextMonth()"
                        class="p-2 rounded-lg hover:bg-gray-100 transition-colors"
                        style="color: {{ $primaryColor }};">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <!-- Day Names -->
            <div class="grid grid-cols-7 gap-1 mb-2">
                <template x-for="day in ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim']" :key="day">
                    <div class="text-center text-xs font-semibold text-gray-600 py-1" x-text="day"></div>
                </template>
            </div>

            <!-- Calendar Days -->
            <div class="grid grid-cols-7 gap-1">
                <template x-for="day in calendarDays" :key="day.date">
                    <button type="button"
                            @click="if(!day.disabled && !day.isOtherMonth) { selectDate(day.date); showDateDropdown = false; }"
                            :disabled="day.disabled || day.isOtherMonth"
                            class="aspect-square p-1.5 rounded-lg text-xs font-medium transition-all disabled:opacity-30 disabled:cursor-not-allowed"
                            :class="{
                                'bg-gray-100 text-gray-400 cursor-not-allowed': day.isOtherMonth,
                                'bg-gray-200 text-gray-500 cursor-not-allowed': day.disabled && !day.isOtherMonth,
                                'hover:bg-gray-100 text-gray-600 cursor-pointer': !day.isSelected && !day.disabled && !day.isOtherMonth,
                                'bg-white text-gray-900 border-2': day.isToday && !day.isSelected && !day.disabled && !day.isOtherMonth
                            }"
                            :style="day.isSelected ? 'background-color: {{ $primaryColor }}; color: white;' : ''">
                        <span x-text="day.day"></span>
                    </button>
                </template>
            </div>
        </div>
    </div>

    <!-- Participants Field (Opens Dropdown) -->
    <div class="mb-6 relative" @click.away="showParticipantsDropdown = false">
        <label class="block text-sm font-semibold text-gray-700 mb-2">
            <i class="fas fa-users mr-2" style="color: {{ $primaryColor }};"></i>Participants *
        </label>
        <button type="button" 
                @click="showParticipantsDropdown = !showParticipantsDropdown"
                class="w-full flex items-center justify-between p-4 border-2 border-gray-300 rounded-lg hover:border-gray-400 transition-all bg-white text-left">
            <div class="flex-1">
                <div class="text-sm font-semibold text-gray-900" x-text="getParticipantsSummary()"></div>
                <div class="text-xs text-gray-500 mt-1" x-text="getParticipantsDetail()"></div>
            </div>
            <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="showParticipantsDropdown ? 'rotate-180' : ''"></i>
        </button>
        <input type="hidden" 
               x-model="totalParticipants"
               :value="adults + children + infants"
               required>

        <!-- Participants Dropdown Content -->
        <div x-show="showParticipantsDropdown" 
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute w-full bottom-full mb-2 bg-white rounded-lg shadow-xl border border-gray-200 p-4"
             style="transform-origin: bottom; z-index: 40;">
            
            <!-- Adults -->
            <div class="flex items-center justify-between py-3 border-b border-gray-200">
                <div class="flex-1">
                    <div class="font-semibold text-gray-900 text-sm">Adultes</div>
                    <div class="text-xs text-gray-500">13 ans et plus</div>
                </div>
                <div class="flex items-center space-x-3">
                    <button type="button" 
                            @click="if(adults > 1) adults--;"
                            :disabled="adults <= 1"
                            class="w-9 h-9 rounded-full border-2 flex items-center justify-center transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                            :style="adults > 1 ? 'border-color: {{ $primaryColor }}; color: {{ $primaryColor }};' : 'border-color: #d1d5db; color: #9ca3af;'">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <span class="w-10 text-center font-bold text-base text-gray-900" x-text="adults"></span>
                    <button type="button" 
                            @click="adults++;"
                            class="w-9 h-9 rounded-full border-2 flex items-center justify-center transition-all"
                            style="border-color: {{ $primaryColor }}; color: {{ $primaryColor }};">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Children -->
            <div class="flex items-center justify-between py-3 border-b border-gray-200">
                <div class="flex-1">
                    <div class="font-semibold text-gray-900 text-sm">Enfants</div>
                    <div class="text-xs text-gray-500">2 à 12 ans</div>
                </div>
                <div class="flex items-center space-x-3">
                    <button type="button" 
                            @click="if(children > 0) children--;"
                            :disabled="children <= 0"
                            class="w-9 h-9 rounded-full border-2 flex items-center justify-center transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                            :style="children > 0 ? 'border-color: {{ $primaryColor }}; color: {{ $primaryColor }};' : 'border-color: #d1d5db; color: #9ca3af;'">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <span class="w-10 text-center font-bold text-base text-gray-900" x-text="children"></span>
                    <button type="button" 
                            @click="children++;"
                            class="w-9 h-9 rounded-full border-2 flex items-center justify-center transition-all"
                            style="border-color: {{ $primaryColor }}; color: {{ $primaryColor }};">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- Infants -->
            <div class="flex items-center justify-between py-3">
                <div class="flex-1">
                    <div class="font-semibold text-gray-900 text-sm">Bébés</div>
                    <div class="text-xs text-gray-500">Moins de 2 ans</div>
                </div>
                <div class="flex items-center space-x-3">
                    <button type="button" 
                            @click="if(infants > 0) infants--;"
                            :disabled="infants <= 0"
                            class="w-9 h-9 rounded-full border-2 flex items-center justify-center transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                            :style="infants > 0 ? 'border-color: {{ $primaryColor }}; color: {{ $primaryColor }};' : 'border-color: #d1d5db; color: #9ca3af;'">
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <span class="w-10 text-center font-bold text-base text-gray-900" x-text="infants"></span>
                    <button type="button" 
                            @click="infants++;"
                            class="w-9 h-9 rounded-full border-2 flex items-center justify-center transition-all"
                            style="border-color: {{ $primaryColor }}; color: {{ $primaryColor }};">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Check Availability Button -->
    <button type="button" 
            @click="validateStep1()"
            :disabled="!selectedDate || totalParticipants < 1"
            class="w-full px-6 py-4 bg-primary text-white rounded-lg hover:opacity-90 font-bold text-lg shadow-lg hover:shadow-xl transition-all disabled:bg-gray-400 disabled:cursor-not-allowed disabled:opacity-50"
            style="background-color: {{ $primaryColor }};">
        <i class="fas fa-search mr-2"></i>
        Check Availability
    </button>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('simpleBookingForm', (tourId) => ({
        tourId: tourId,
        selectedDate: '',
        adults: 1,
        children: 0,
        infants: 0,
        showParticipantsDropdown: false,
        currentMonth: new Date().getMonth(),
        currentYear: new Date().getFullYear(),
        minDate: '',

        init() {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            this.minDate = today.toISOString().split('T')[0]; // Minimum date is today
            this.selectedDate = this.minDate; // Default to today
            this.currentMonth = today.getMonth();
            this.currentYear = today.getFullYear();
        },

        get calendarDays() {
            const days = [];
            const firstDay = new Date(this.currentYear, this.currentMonth, 1);
            const lastDay = new Date(this.currentYear, this.currentMonth + 1, 0);
            const startDate = new Date(firstDay);
            startDate.setDate(startDate.getDate() - firstDay.getDay() + (firstDay.getDay() === 0 ? -6 : 1));

            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const todayStr = today.toISOString().split('T')[0];
            const todayTime = today.getTime();
            
            for (let i = 0; i < 42; i++) {
                const date = new Date(startDate);
                date.setDate(startDate.getDate() + i);
                date.setHours(0, 0, 0, 0);
                const dateStr = date.toISOString().split('T')[0];
                const dateTime = date.getTime();
                const isToday = dateStr === todayStr;
                const isSelected = dateStr === this.selectedDate;
                // Disable past dates (strictly before today) - compare both timestamp and date string for safety
                const isDisabled = dateTime < todayTime || dateStr < todayStr;
                const isOtherMonth = date.getMonth() !== this.currentMonth;

                days.push({
                    date: dateStr,
                    day: date.getDate(),
                    isToday,
                    isSelected,
                    disabled: isDisabled,
                    isOtherMonth
                });
            }
            return days;
        },

        initCalendar() {
            // Calendar already initialized in init()
        },

        isPastMonth() {
            const today = new Date();
            const currentMonth = today.getMonth();
            const currentYear = today.getFullYear();
            // Return true if current displayed month is strictly in the past (before current month)
            return (this.currentYear < currentYear) || 
                   (this.currentYear === currentYear && this.currentMonth < currentMonth);
        },

        previousMonth() {
            // Prevent going to past months
            if (this.isPastMonth()) {
                return;
            }
            if (this.currentMonth === 0) {
                this.currentMonth = 11;
                this.currentYear--;
            } else {
                this.currentMonth--;
            }
            // Ensure we don't go past current month
            if (this.isPastMonth()) {
                const today = new Date();
                this.currentMonth = today.getMonth();
                this.currentYear = today.getFullYear();
            }
        },

        nextMonth() {
            if (this.currentMonth === 11) {
                this.currentMonth = 0;
                this.currentYear++;
            } else {
                this.currentMonth++;
            }
        },

        getCurrentMonthYear() {
            const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
            return months[this.currentMonth] + ' ' + this.currentYear;
        },

        selectDate(date) {
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const todayStr = today.toISOString().split('T')[0];
            const todayTime = today.getTime();
            
            const selectedDate = new Date(date);
            selectedDate.setHours(0, 0, 0, 0);
            const selectedStr = selectedDate.toISOString().split('T')[0];
            const selectedTime = selectedDate.getTime();
            
            // Prevent selection of past dates (strictly before today) - compare both timestamp and date string
            if (selectedTime < todayTime || selectedStr < todayStr) {
                return; // Don't select past dates
            }
            
            this.selectedDate = date;
        },

        formatDate(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
            return date.getDate() + ' ' + months[date.getMonth()] + ' ' + date.getFullYear();
        },

        getDateDayName(dateStr) {
            if (!dateStr) return '';
            const date = new Date(dateStr);
            const days = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
            return days[date.getDay()];
        },

        get totalParticipants() {
            return this.adults + this.children + this.infants;
        },

        getParticipantsSummary() {
            const total = this.totalParticipants;
            if (total === 1) {
                return '1 participant';
            }
            return `${total} participants`;
        },

        getParticipantsDetail() {
            const parts = [];
            if (this.adults > 0) {
                parts.push(`${this.adults} ${this.adults === 1 ? 'adulte' : 'adultes'}`);
            }
            if (this.children > 0) {
                parts.push(`${this.children} ${this.children === 1 ? 'enfant' : 'enfants'}`);
            }
            if (this.infants > 0) {
                parts.push(`${this.infants} ${this.infants === 1 ? 'bébé' : 'bébés'}`);
            }
            return parts.length > 0 ? parts.join(', ') : 'Aucun participant';
        },

        validateStep1() {
            if (!this.selectedDate || this.totalParticipants < 1) {
                alert('Veuillez sélectionner une date et au moins un participant.');
                return;
            }

            // Double-check that selected date is not in the past
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const selectedDate = new Date(this.selectedDate);
            selectedDate.setHours(0, 0, 0, 0);
            
            if (selectedDate.getTime() < today.getTime()) {
                alert('Vous ne pouvez pas sélectionner une date passée. Veuillez choisir une date à partir d\'aujourd\'hui.');
                this.selectedDate = today.toISOString().split('T')[0];
                return;
            }

            // Redirect to select formula page with parameters
            const params = new URLSearchParams({
                    date: this.selectedDate,
                    participants: this.totalParticipants,
                    adults: this.adults,
                    children: this.children,
                    infants: this.infants
            });

            window.location.href = `/tours/${this.tourId}/select-formula?${params.toString()}`;
        }
    }));
});
</script>
@endif

