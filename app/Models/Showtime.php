<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    protected $fillable = ['movie_id', 'studio_id', 'show_date', 'show_time', 'price'];

    protected $casts = [
        'show_date' => 'date',
    ];

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function studio()
    {
        return $this->belongsTo(Studio::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get all booked seats for this showtime.
     */
    public function getBookedSeatsAttribute(): array
    {
        $booked = [];
        foreach ($this->bookings()->whereIn('status', ['confirmed', 'pending'])->get() as $booking) {
            $seats = json_decode($booking->seats_json, true);
            if (is_array($seats)) {
                $booked = array_merge($booked, $seats);
            }
        }
        return $booked;
    }

    /**
     * Get available seats count.
     */
    public function getAvailableSeatsAttribute(): int
    {
        $totalSeats = $this->studio->capacity;
        return $totalSeats - count($this->booked_seats);
    }
}
