<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Destination extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'country_id', 'city_id', 'name', 'slug', 'image', 'gallery',
        'short_description', 'description', 'highlights', 'weather',
        'best_time', 'map_embed', 'featured', 'status',
        'meta_title', 'meta_description', 'meta_keywords', 'canonical_url',
    ];

    protected $casts = [
        'gallery' => 'array',
        'highlights' => 'array',
        'featured' => 'boolean',
        'status' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }

    public function hotels()
    {
        return $this->hasMany(Hotel::class);
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        $image = $this->image ?: ($this->gallery[0] ?? null);

        return $image ? asset('storage/' . $image) : null;
    }

    public function getFormattedPriceAttribute()
    {
        return '$' . number_format($this->price, 2);
    }
}
