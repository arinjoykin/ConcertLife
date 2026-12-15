<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Concert extends Model
{
    protected $fillable = [
        'title', 'artist', 'genre', 'pushkin_card', 'age_limit',
        'concert_date', 'venue', 'description', 'image',
        'price', 'prices', 'total_tickets', 'available_tickets'
    ];

    protected $casts = [
        'concert_date' => 'datetime',
        'prices' => 'array',
        'pushkin_card' => 'boolean',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}