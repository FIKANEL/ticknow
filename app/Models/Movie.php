<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title', 'genre', 'duration', 'rating', 'synopsis',
        'poster', 'trailer_url', 'release_date', 'status', 'format'
    ];

    protected $casts = [
        'release_date' => 'date',
    ];

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }

    /**
     * Get poster URL - check if it's a full URL or asset path.
     */
    public function getPosterUrlAttribute()
    {
        if (!$this->poster) {
            return asset('images/no-poster.png');
        }
        if (str_starts_with($this->poster, 'http')) {
            return $this->poster;
        }
        return asset($this->poster);
    }

    /**
     * Get the rating badge color.
     */
    public function getRatingColorAttribute()
    {
        return match ($this->rating) {
            'SU' => '#4CAF50',
            'R13' => '#2196F3',
            'D17' => '#FF9800',
            'D21' => '#F44336',
            default => '#9E9E9E',
        };
    }
}
