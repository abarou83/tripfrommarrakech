<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use App\Models\Booking;
use App\Models\TourDate;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index()
    {
        $clientId = auth('client')->id();
        $bookings = Booking::where('client_id', $clientId)
            ->with(['tour', 'tourDate', 'payment'])
            ->latest()
            ->paginate(10);
        
        return view('frontend.bookings.index', compact('bookings'));
    }

    public function store(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'tour_date_id' => 'nullable|exists:tour_dates,id',
            'preferred_date' => 'nullable|date', // Allow past dates
            'date' => 'nullable|date', // Allow past dates
            'pricing_id' => 'nullable|exists:tour_pricings,id',
            'seats' => 'nullable|integer|min:1', // Remplacé par adults+children+infants
            'adults' => 'required|integer|min:1|max:15',
            'children' => 'nullable|integer|min:0|max:15',
            'infants' => 'nullable|integer|min:0|max:15',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255',
            'guest_phone' => 'required|string|max:20',
        ]);
        
        // Use 'date' if provided, otherwise use 'preferred_date'
        if ($request->has('date') && $request->date) {
            $validated['preferred_date'] = $request->date;
        } elseif (!$validated['preferred_date']) {
            return back()->withErrors(['date' => 'La date est requise.']);
        }
        
        // Calculer le total des sièges
        $validated['children'] = $validated['children'] ?? 0;
        $validated['infants'] = $validated['infants'] ?? 0;
        $totalSeats = $validated['adults'] + $validated['children'] + $validated['infants'];
        
        // Validation: maximum 15 voyageurs au total
        if ($totalSeats > 15) {
            return back()->withErrors(['adults' => 'Le total des voyageurs ne peut pas dépasser 15.']);
        }
        
        // Validation: au moins 1 adulte
        if ($validated['adults'] < 1) {
            return back()->withErrors(['adults' => 'Au moins 1 adulte est requis.']);
        }
        
        // Utiliser le total calculé pour seats (rétrocompatibilité)
        $validated['seats'] = $totalSeats;

        $tourDate = !empty($validated['tour_date_id']) ? TourDate::findOrFail($validated['tour_date_id']) : null;
        
        // Check capacity si tour_date_id est fourni
        if ($tourDate) {
            $bookedSeats = Booking::where('tour_date_id', $tourDate->id)
                ->where('status', '!=', 'canceled')
                ->sum('seats');
            
            $availableSeats = $tourDate->capacity - $bookedSeats;
            
            if ($totalSeats > $availableSeats) {
                return back()->withErrors(['adults' => 'Pas assez de places disponibles.']);
            }
        }

        DB::beginTransaction();
        
        try {
            // Calculer le prix total en fonction du tarif sélectionné et des types de voyageurs
            if (!empty($validated['pricing_id'])) {
                $pricing = \App\Models\TourPricing::findOrFail($validated['pricing_id']);
                
                // Calculer le prix pour chaque catégorie
                $adultPrice = $pricing->price_min ?? 0;
                $childPrice = $pricing->getChildPrice();
                $infantPrice = $pricing->getInfantPrice();
                
                // Appliquer la promotion si disponible (seulement sur le prix adulte de base)
                $activePromo = $tour->activePromotion();
                if ($activePromo && $adultPrice > 0) {
                    $adultPrice = (float)$activePromo->calculateDiscountedPrice($adultPrice);
                    // Appliquer la même réduction relative aux enfants si applicable
                    if ($pricing->child_discount_percentage && $pricing->child_discount_percentage > 0) {
                        $childPrice = $adultPrice - (($adultPrice * $pricing->child_discount_percentage) / 100);
                    } else {
                        $childPrice = $adultPrice;
                    }
                }
                
                // Calculer le total : (adultes × prix adulte) + (enfants × prix enfant) + (bébés × prix bébé)
                $totalAmount = ($validated['adults'] * $adultPrice) 
                             + ($validated['children'] * $childPrice) 
                             + ($validated['infants'] * $infantPrice);
            } else {
                // Fallback : utiliser le prix du tour pour tous
                $adultPrice = $tour->price ?? 0;
                $childPrice = $adultPrice; // Pas de réduction par défaut
                $infantPrice = 0; // Gratuit par défaut
                
                $activePromo = $tour->activePromotion();
                if ($activePromo && $adultPrice > 0) {
                    $adultPrice = (float)$activePromo->calculateDiscountedPrice($adultPrice);
                    $childPrice = $adultPrice;
                }
                
                $totalAmount = ($validated['adults'] * $adultPrice) 
                             + ($validated['children'] * $childPrice) 
                             + ($validated['infants'] * $infantPrice);
            }
            
                        $booking = Booking::create([
                            'user_id' => null, // Les clients n'utilisent plus user_id
                            'client_id' => auth('client')->check() ? auth('client')->id() : null,
                            'tour_id' => $tour->id,
                            'tour_date_id' => $tourDate ? $tourDate->id : null,
                            'preferred_date' => $validated['preferred_date'],
                            'seats' => $totalSeats,
                            'adults' => $validated['adults'],
                            'children' => $validated['children'],
                            'infants' => $validated['infants'],
                            'total_amount' => $totalAmount,
                            'status' => 'pending',
                            'guest_name' => $validated['guest_name'],
                            'guest_email' => $validated['guest_email'],
                            'guest_phone' => $validated['guest_phone'],
                        ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $totalAmount,
                'status' => 'pending',
                'method' => 'email',
            ]);

            DB::commit();

            // Send emails
            // Mail::to($validated['guest_email'])->send(new BookingConfirmation($booking));
            // Mail::to(config('mail.admin_email'))->send(new NewBookingNotification($booking));

            return redirect()->route('home')
                ->with('success', 'Votre réservation a été créée avec succès ! Nous vous avons envoyé un email de confirmation à ' . $validated['guest_email']);
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log l'erreur avec les détails pour le débogage
            Log::error('Booking creation error', [
                'tour_id' => $tour->id,
                'client_id' => auth('client')->id(),
                'guest_email' => $validated['guest_email'] ?? null,
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
            ]);
            
            return back()->withErrors(['error' => 'Une erreur est survenue lors de la réservation. Veuillez réessayer ou contacter le support.']);
        }
    }
}
