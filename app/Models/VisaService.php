<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VisaService extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'country_id', 'visa_type', 'image', 'description',
        'requirements', 'processing_time', 'fees', 'status',
    ];

    protected $casts = [
        'requirements' => 'array',
        'fees' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
