<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'user_id', 'showtime_id', 'total_price', 'status',
        'booking_code', 'seats_json', 'seat_count', 'payment_method'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function showtime()
    {
        return $this->belongsTo(Showtime::class);
    }

    /**
     * Get seats as array.
     */
    public function getSeatsAttribute(): array
    {
        return json_decode($this->seats_json, true) ?? [];
    }

    /**
     * Generate a unique booking code.
     */
    public static function generateBookingCode(): string
    {
        do {
            $code = 'TICKNOW-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        } while (self::where('booking_code', $code)->exists());
        
        return $code;
    }
}
