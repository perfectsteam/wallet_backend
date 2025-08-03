<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeReason extends Model
{
    protected $fillable = [
        'reason',
        'user_type',
        'status',
    ];

    public function scopeActive($query): mixed
    {
        return $query->where('status', '=', 1);
    }

    public function scopeCustomer($query): mixed
    {
        return $query->where('user_type', '=', 'customer');
    }

    public function scopeAgent($query): mixed
    {
        return $query->where('user_type', '=', 'agent');
    }
}
