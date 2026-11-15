<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $foods = [
            [
                'name' => 'Popcorn Salt Medium',
                'category' => 'snack',
                'price' => 35000,
                'description' => 'Popcorn gurih dengan bumbu garam berkualitas.',
                'image' => 'https://images.unsplash.com/photo-1505686994434-e3cc5abf1330?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'name' => 'Popcorn Caramel Large',
                'category' => 'snack',
                'price' => 55000,
                'description' => 'Popcorn manis dengan balutan karamel melimpah.',
                'image' => 'https://images.unsplash.com/photo-1578849278619-e73505e9610f?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'name' => 'Hotdog',
                'category' => 'snack',
                'price' => 45000,
                'description' => 'Sosis premium dengan roti lembut dan saus spesial.',
                'image' => 'https://images.unsplash.com/photo-1619740455993-9e612b1af08a?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'name' => 'French Fries',
                'category' => 'snack',
                'price' => 30000,
                'description' => 'Kentang goreng renyah dengan bumbu spesial.',
                'image' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'name' => 'Coca Cola Large',
                'category' => 'drink',
                'price' => 25000,
                'description' => 'Minuman bersoda dingin ukuran besar.',
                'image' => 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'name' => 'Lemon Tea',
                'category' => 'drink',
                'price' => 22000,
                'description' => 'Teh lemon segar dengan es batu.',
                'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?auto=format&fit=crop&w=500&q=80',
            ],
            [
                'name' => 'Combo 1 (Popcorn + Drink)',
                'category' => 'combo',
                'price' => 50000,
                'description' => 'Paket hemat Popcorn Salt Medium dan Coca Cola Medium.',
                'image' => 'https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?auto=format&fit=crop&w=500&q=80',
            ],
        ];

        foreach ($foods as $food) {
            Food::create($food);
        }
    }
}
