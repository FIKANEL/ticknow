<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    protected $fillable = ['cinema_id', 'name', 'type', 'capacity', 'rows', 'cols'];

    public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }

    public function showtimes()
    {
        return $this->hasMany(Showtime::class);
    }

    /**
     * Generate seat labels for this studio (e.g. A1-A10, B1-B10, etc.)
     */
    public function getSeatLabels(): array
    {
        $seats = [];
        for ($r = 0; $r < $this->rows; $r++) {
            $rowLabel = chr(65 + $r); // A, B, C, ...
            for ($c = 1; $c <= $this->cols; $c++) {
                $seats[] = $rowLabel . $c;
            }
        }
        return $seats;
    }
}
