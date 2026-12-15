<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model {
    protected $fillable = [
        'concert_id', 'customer_name', 'customer_email', 
        'customer_phone', 'quantity', 'total_price', 'status', 'row','seat'
    ];
    
    public function concert(): BelongsTo {
        return $this->belongsTo(Concert::class);
    }
}