<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message',
        'type', 'status', 'admin_reply',
    ];

    public function getIsReadAttribute(): bool
    {
        return $this->status !== 'new';
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeUnread($query)
    {
        return $query->where('status', 'new');
    }
}
