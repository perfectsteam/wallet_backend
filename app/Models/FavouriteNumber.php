<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavouriteNumber extends Model
{
    protected $casts = [
        'user_id' => 'string',
        'type' => 'string',
        'name' => 'string',
        'phone' => 'string',
    ];

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'phone'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
