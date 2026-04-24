<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'tour_id',
        'tour_date_id',
        'preferred_date',
        'seats',
        'adults',
        'children',
        'infants',
        'pricing_mode',
        'base_price',
        'addons_total',
        'total_amount',
        'total_price',
        'status',
        'guest_name',
        'guest_email',
        'guest_phone',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'total_price' => 'decimal:2',
        'base_price' => 'decimal:2',
        'addons_total' => 'decimal:2',
        'adults' => 'integer',
        'children' => 'integer',
        'infants' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function tourDate()
    {
        return $this->belongsTo(TourDate::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get booking addons
     */
    public function bookingAddons()
    {
        return $this->hasMany(BookingAddon::class);
    }

    /**
     * Get accommodations for this booking
     */
    public function accommodations()
    {
        return $this->hasMany(BookingAccommodation::class);
    }

    /**
     * Get total price (use total_price if available, fallback to total_amount)
     */
    public function getTotalPriceAttribute($value)
    {
        return $value ?? $this->total_amount ?? 0;
    }
}
