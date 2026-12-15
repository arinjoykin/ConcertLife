<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Concert extends Model
{
    protected $fillable = [
        'title', 'artist', 'genre', 'pushkin_card', 'concert_date', 'venue', 
        'description', 'price', 'total_tickets', 'available_tickets', 'age_limit'
    ];

    protected $casts = ['concert_date' => 'datetime'];
    
    public function bookings(): HasMany 
    { 
        return $this->hasMany(Booking::class); 
    }
}