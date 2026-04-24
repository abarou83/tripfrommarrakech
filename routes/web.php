<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\TourController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\PageController as FrontendPageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\Admin\TourDateController;
use App\Http\Controllers\Admin\TourPricingController;
use App\Http\Controllers\Admin\TourPromotionController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\LanguageController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\FAQController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\FeatureBlockController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\AddonController;
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Maintenance Preview (accessible aux admins connectés)
Route::get('/maintenance-preview', function () {
    return view('maintenance');
})->name('maintenance.preview')->middleware('auth.admin');

// Frontend Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Category listing
Route::get('/categories/{slug}', [HomeController::class, 'category'])->name('category.show');

// Tour pages
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/location/{location}', [TourController::class, 'byLocation'])->name('tours.location');
Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');
Route::get('/tours/{tour}/select-formula', [TourController::class, 'selectFormula'])->name('tours.select-formula');
Route::get('/tours/{tour}/booking', [TourController::class, 'booking'])->name('tours.booking');
Route::get('/tours/{tour}/reserver', [TourController::class, 'bookingWizard'])->name('tours.booking.wizard');

// Booking (accessible à tous)
Route::post('/tours/{tour}/booking', [BookingController::class, 'store'])->name('bookings.store');

// Cart routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Frontend\CartController::class, 'index'])->name('index');
    Route::post('/add/{tour}', [\App\Http\Controllers\Frontend\CartController::class, 'add'])->name('add');
    Route::delete('/remove/{itemId}', [\App\Http\Controllers\Frontend\CartController::class, 'remove'])->name('remove');
    Route::post('/clear', [\App\Http\Controllers\Frontend\CartController::class, 'clear'])->name('clear');
    Route::put('/update/{itemId}', [\App\Http\Controllers\Frontend\CartController::class, 'update'])->name('update');
    Route::get('/count', [\App\Http\Controllers\Frontend\CartController::class, 'count'])->name('count');
    Route::get('/checkout', [\App\Http\Controllers\Frontend\CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/process', [\App\Http\Controllers\Frontend\CartController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/confirmation', [\App\Http\Controllers\Frontend\CartController::class, 'confirmation'])->name('confirmation');
});

// Client Login/Register
Route::post('/client/login', [\App\Http\Controllers\Auth\ClientLoginController::class, 'store'])->name('client.login');
Route::post('/client/register', [\App\Http\Controllers\Auth\ClientRegisterController::class, 'store'])->name('client.register');
Route::post('/client/logout', [\App\Http\Controllers\Auth\ClientLoginController::class, 'destroy'])->name('client.logout');

// Google OAuth (à implémenter avec Laravel Socialite)
Route::get('/client/google/redirect', [\App\Http\Controllers\Auth\ClientGoogleController::class, 'redirect'])->name('client.google.redirect');
Route::get('/client/google/callback', [\App\Http\Controllers\Auth\ClientGoogleController::class, 'callback'])->name('client.google.callback');

// Pages statiques
Route::get('/page/{slug}', [FrontendPageController::class, 'show'])->name('pages.show');

// UI Examples (pour développement/demo)
Route::get('/ui-examples', [\App\Http\Controllers\Frontend\UIExampleController::class, 'index'])->name('ui-examples');

// Dashboard (réservé aux clients connectés)
Route::middleware(['auth:client'])->group(function () {
    Route::get('/dashboard', [BookingController::class, 'index'])->name('dashboard');
});

// Profile routes (pour les clients)
Route::middleware('auth:client')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/password', [\App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');
});

// Admin Login (accessible uniquement si admin non connecté)
Route::middleware('guest.admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'create'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'store'])->name('login.post');
});

// Admin Logout (accessible uniquement aux admins connectés)
Route::middleware('auth.admin')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Admin\Auth\LogoutController::class, 'destroy'])->name('logout');
});

// Admin Routes - Utiliser le guard 'admin' spécifiquement
Route::middleware(['auth.admin', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Categories
    Route::resource('categories', CategoryController::class);
    
    // Tours
    Route::resource('tours', AdminTourController::class);
    Route::post('/tours/import-example', [AdminTourController::class, 'importExample'])->name('tours.import-example');
    Route::post('/tours/import-json', [AdminTourController::class, 'importJson'])->name('tours.import-json');
    Route::delete('/tours/images/{image}', [AdminTourController::class, 'deleteImage'])->name('tours.images.delete');
    Route::post('/tours/images/{image}/set-primary', [AdminTourController::class, 'setPrimaryImage'])->name('tours.images.set-primary');
    
    // Tour Dates
    Route::get('/tours/{tour}/dates', [TourDateController::class, 'index'])->name('tour-dates.index');
    Route::get('/tours/{tour}/dates/create', [TourDateController::class, 'create'])->name('tour-dates.create');
    Route::post('/tours/{tour}/dates', [TourDateController::class, 'store'])->name('tour-dates.store');
    Route::get('/tours/{tour}/dates/{tourDate}/edit', [TourDateController::class, 'edit'])->name('tour-dates.edit');
    Route::put('/tours/{tour}/dates/{tourDate}', [TourDateController::class, 'update'])->name('tour-dates.update');
    Route::delete('/tours/{tour}/dates/{tourDate}', [TourDateController::class, 'destroy'])->name('tour-dates.destroy');
    
    // Tour Pricings
    Route::get('/tours/{tour}/pricings', [TourPricingController::class, 'index'])->name('tour-pricings.index');
    Route::get('/tours/{tour}/pricings/create', [TourPricingController::class, 'create'])->name('tour-pricings.create');
    Route::post('/tours/{tour}/pricings', [TourPricingController::class, 'store'])->name('tour-pricings.store');
    Route::get('/tours/{tour}/pricings/{pricing}/edit', [TourPricingController::class, 'edit'])->name('tour-pricings.edit');
    Route::put('/tours/{tour}/pricings/{pricing}', [TourPricingController::class, 'update'])->name('tour-pricings.update');
    Route::delete('/tours/{tour}/pricings/{pricing}', [TourPricingController::class, 'destroy'])->name('tour-pricings.destroy');
    
    // Addons
    Route::resource('addons', AddonController::class);
    Route::get('/tours/{tour}/addons', [AddonController::class, 'manageTourAddons'])->name('tours.addons');
    Route::post('/tours/{tour}/addons/attach', [AddonController::class, 'attachToTour'])->name('tours.addons.attach');
    Route::delete('/tours/{tour}/addons/{addon}', [AddonController::class, 'detachFromTour'])->name('tours.addons.detach');
    
    // Tour Promotions
    Route::get('/tours/{tour}/promotions', [TourPromotionController::class, 'index'])->name('tour-promotions.index');
    Route::get('/tours/{tour}/promotions/create', [TourPromotionController::class, 'create'])->name('tour-promotions.create');
    Route::post('/tours/{tour}/promotions', [TourPromotionController::class, 'store'])->name('tour-promotions.store');
    Route::get('/tours/{tour}/promotions/{promotion}/edit', [TourPromotionController::class, 'edit'])->name('tour-promotions.edit');
    Route::put('/tours/{tour}/promotions/{promotion}', [TourPromotionController::class, 'update'])->name('tour-promotions.update');
    Route::delete('/tours/{tour}/promotions/{promotion}', [TourPromotionController::class, 'destroy'])->name('tour-promotions.destroy');
    
    // Accommodations
    Route::resource('accommodations', \App\Http\Controllers\Admin\AccommodationController::class);
    Route::get('/tour-pricings/{tourPricing}/accommodations', [\App\Http\Controllers\Admin\AccommodationController::class, 'managePricingAccommodations'])->name('tour-pricings.accommodations');
    Route::post('/tour-pricings/{tourPricing}/accommodations/attach', [\App\Http\Controllers\Admin\AccommodationController::class, 'attachToPricing'])->name('tour-pricings.accommodations.attach');
    Route::delete('/tour-pricings/{tourPricing}/accommodations/{accommodation}', [\App\Http\Controllers\Admin\AccommodationController::class, 'detachFromPricing'])->name('tour-pricings.accommodations.detach');
    Route::put('/tour-pricings/{tourPricing}/accommodations/{accommodation}', [\App\Http\Controllers\Admin\AccommodationController::class, 'updatePricingAccommodation'])->name('tour-pricings.accommodations.update');
    
    // Bookings
    Route::resource('bookings', AdminBookingController::class);
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.updateStatus');
    
    // Users
    Route::resource('users', UserController::class);
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    
    // Translations (only for categories, tours translations are now in edit/create forms)
    Route::get('/categories/{category}/translations', [TranslationController::class, 'editCategory'])->name('categories.translations');
    Route::post('/categories/{category}/translations', [TranslationController::class, 'updateCategory'])->name('categories.translations.update');
    
    // Addon Translations
    Route::get('/addons/{addon}/translations', [TranslationController::class, 'editAddon'])->name('addons.translations');
    Route::post('/addons/{addon}/translations', [TranslationController::class, 'updateAddon'])->name('addons.translations.update');
    
    // Accommodation Translations
    Route::get('/accommodations/{accommodation}/translations', [TranslationController::class, 'editAccommodation'])->name('accommodations.translations');
    Route::post('/accommodations/{accommodation}/translations', [TranslationController::class, 'updateAccommodation'])->name('accommodations.translations.update');
    
    // Tour Pricing Translations
    Route::get('/tour-pricings/{pricing}/translations', [TranslationController::class, 'editTourPricing'])->name('tour-pricings.translations');
    Route::post('/tour-pricings/{pricing}/translations', [TranslationController::class, 'updateTourPricing'])->name('tour-pricings.translations.update');
    
    // Languages Management
    Route::resource('languages', LanguageController::class);
    Route::post('/languages/{language}/toggle-active', [LanguageController::class, 'toggleActive'])->name('languages.toggle-active');
    Route::post('/languages/{language}/set-default', [LanguageController::class, 'setDefault'])->name('languages.set-default');
    
    // Site Settings (Colors)
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');

    // Banners
    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
    Route::get('/banners/create', [BannerController::class, 'create'])->name('banners.create');
    Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
    Route::get('/banners/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit');
    Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');

    // Quotes (désactivé)

    // Currencies
    Route::get('/currencies', [CurrencyController::class, 'index'])->name('currencies.index');
    Route::get('/currencies/create', [CurrencyController::class, 'create'])->name('currencies.create');
    Route::post('/currencies', [CurrencyController::class, 'store'])->name('currencies.store');
    Route::get('/currencies/{currency}/edit', [CurrencyController::class, 'edit'])->name('currencies.edit');
    Route::put('/currencies/{currency}', [CurrencyController::class, 'update'])->name('currencies.update');
    Route::delete('/currencies/{currency}', [CurrencyController::class, 'destroy'])->name('currencies.destroy');
    Route::post('/currencies/{currency}/toggle-active', [CurrencyController::class, 'toggleActive'])->name('currencies.toggle-active');
    Route::post('/currencies/{currency}/set-default', [CurrencyController::class, 'setDefault'])->name('currencies.set-default');

    // Feature Blocks
    Route::resource('feature-blocks', FeatureBlockController::class);
    
    // Reviews (Avis)
    Route::resource('reviews', ReviewController::class);
    Route::patch('/reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::patch('/reviews/{review}/reject', [ReviewController::class, 'reject'])->name('reviews.reject');
    Route::post('/feature-blocks/section-settings', [FeatureBlockController::class, 'updateSectionSettings'])->name('feature-blocks.section-settings');
    Route::post('/feature-blocks/{featureBlock}/toggle-active', [FeatureBlockController::class, 'toggleActive'])->name('feature-blocks.toggle-active');

    // FAQs
    Route::resource('faqs', FAQController::class);
    
    // Pages
    Route::resource('pages', PageController::class);
    
    // Menus
    Route::resource('menus', \App\Http\Controllers\Admin\MenuController::class);
    Route::post('/menus/{menu}/toggle-active', [\App\Http\Controllers\Admin\MenuController::class, 'toggleActive'])->name('menus.toggle-active');
});

require __DIR__.'/auth.php';
