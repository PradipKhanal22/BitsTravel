<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Review extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id', 'reviewable_type', 'reviewable_id',
        'rating', 'comment', 'admin_reply', 'approved', 'status',
    ];

    protected $casts = [
        'rating' => 'integer',
        'approved' => 'boolean',
        'status' => 'boolean',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function reviewable()
    {
        return $this->morphTo();
    }

    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
