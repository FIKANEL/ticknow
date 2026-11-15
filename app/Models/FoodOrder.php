<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodOrder extends Model
{
    protected $fillable = ['user_id', 'cinema_id', 'total_price', 'status', 'order_code', 'pickup_code'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }

    public function items()
    {
        return $this->hasMany(FoodOrderItem::class);
    }

    public static function generateOrderCode()
    {
        return 'MF-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
    }
}
