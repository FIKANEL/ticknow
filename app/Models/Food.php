<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $table = 'foods';
    protected $fillable = ['name', 'category', 'price', 'image', 'description', 'is_available'];

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('images/no-food.png');
        }
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        return asset($this->image);
    }
}
