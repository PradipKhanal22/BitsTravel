<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Country extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'slug', 'iso_code', 'phone_code', 'currency', 'flag', 'status'];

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

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function destinations()
    {
        return $this->hasMany(Destination::class);
    }

    public function visaServices()
    {
        return $this->hasMany(VisaService::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
