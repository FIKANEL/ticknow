<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promos = [
            [
                'title' => 'Diskon 50% Tiket Premiere',
                'description' => 'Nikmati pengalaman nonton eksklusif di studio Premiere dengan harga setengahnya! Berlaku untuk semua film yang sedang tayang.',
                'badge_text' => 'PROMO SPESIAL',
                'badge_color' => '#f59e0b',
                'gradient_from' => '#0d9488',
                'gradient_to' => '#134e4a',
                'icon' => 'fas fa-ticket-alt',
                'start_date' => '2026-05-21',
                'end_date' => '2026-05-27',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Beli 1 Gratis 1 m.food',
                'description' => 'Setiap pembelian Combo 1 (Popcorn + Drink) melalui m.food, dapatkan gratis 1 Popcorn Salt Medium!',
                'badge_text' => 'COMBO DEAL',
                'badge_color' => '#dc2626',
                'gradient_from' => '#7c2d12',
                'gradient_to' => '#f59e0b',
                'icon' => 'fas fa-hamburger',
                'start_date' => '2026-05-21',
                'end_date' => '2026-05-31',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Nonton Rame-Rame',
                'description' => 'Beli 4 tiket sekaligus, bayar hanya 3! Berlaku di semua studio Regular.',
                'badge_text' => 'GRUP DEAL',
                'badge_color' => '#0ea5e9',
                'gradient_from' => '#1e3a5f',
                'gradient_to' => '#0ea5e9',
                'icon' => 'fas fa-users',
                'start_date' => '2026-05-21',
                'end_date' => '2026-06-30',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Member Rewards',
                'description' => 'Daftar akun gratis & kumpulkan poin setiap transaksi untuk ditukar voucher menarik!',
                'badge_text' => 'REWARDS',
                'badge_color' => '#a855f7',
                'gradient_from' => '#581c87',
                'gradient_to' => '#a855f7',
                'icon' => 'fas fa-star',
                'start_date' => '2026-05-21',
                'end_date' => '2026-12-31',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Cashback E-Wallet',
                'description' => 'Bayar dengan GoPay, OVO, atau DANA dan dapatkan cashback hingga 20%!',
                'badge_text' => 'CASHBACK',
                'badge_color' => '#10b981',
                'gradient_from' => '#065f46',
                'gradient_to' => '#10b981',
                'icon' => 'fas fa-mobile-alt',
                'start_date' => '2026-05-21',
                'end_date' => '2026-06-30',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($promos as $promo) {
            Promo::create($promo);
        }
    }
}
