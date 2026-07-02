<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flight extends Model
{
    protected $fillable = [
        'airline', 'flight_number', 'departure_city', 'arrival_city',
        'departure_airport', 'arrival_airport', 'departure_time', 'arrival_time',
        'duration_minutes', 'baggage', 'price', 'sale_price',
        'class_type', 'seats_available', 'featured', 'status',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'featured' => 'boolean',
        'status' => 'boolean',
    ];

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function getDurationFormattedAttribute()
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;
        return "{$hours}h {$minutes}m";
    }

    public function getEffectivePriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }
}
