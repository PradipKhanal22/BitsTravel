<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class City extends Model
{
    use SoftDeletes;

    protected $fillable = ['country_id', 'name', 'slug', 'image', 'description', 'status'];

    protected $casts = ['status' => 'boolean'];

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

    public function destinations()
    {
        return $this->hasMany(Destination::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
