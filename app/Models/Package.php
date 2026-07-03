<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Package extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'image', 'gallery', 'destination_id',
        'duration_days', 'duration_nights', 'hotel', 'meals', 'transportation',
        'description', 'itinerary', 'includes', 'excludes',
        'price', 'sale_price', 'featured', 'status', 'sort_order',
        'meta_title', 'meta_description', 'meta_keywords', 'canonical_url',
    ];

    protected $casts = [
        'gallery' => 'array',
        'itinerary' => 'array',
        'includes' => 'array',
        'excludes' => 'array',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'featured' => 'boolean',
        'status' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function bookings()
    {
        return $this->morphMany(Booking::class, 'bookable');
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function wishlists()
    {
        return $this->morphMany(Wishlist::class, 'wishlistable');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function getEffectivePriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    public function getDurationAttribute()
    {
        $parts = [];
        if ($this->duration_days) $parts[] = $this->duration_days . ' Days';
        if ($this->duration_nights) $parts[] = $this->duration_nights . ' Nights';
        return implode(' / ', $parts) ?: '1 Day';
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}
