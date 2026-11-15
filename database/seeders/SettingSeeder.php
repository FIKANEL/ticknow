<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'app_name', 'value' => 'TICKNOW Cinema', 'type' => 'text'],
            ['key' => 'primary_color', 'value' => '#0d9488', 'type' => 'color'],
            ['key' => 'secondary_color', 'value' => '#0f172a', 'type' => 'color'],
            ['key' => 'accent_color', 'value' => '#f59e0b', 'type' => 'color'],
            ['key' => 'contact_email', 'value' => 'info@ticknow.com', 'type' => 'text'],
            ['key' => 'footer_text', 'value' => 'TICKNOW Cinema 21 - Kelompok 5 UAS SIM', 'type' => 'text'],
            ['key' => 'footer_bg_color', 'value' => '#1e293b', 'type' => 'color'],
            ['key' => 'footer_text_color', 'value' => '#94a3b8', 'type' => 'color'],
            ['key' => 'enable_mfood', 'value' => '1', 'type' => 'boolean'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/', 'type' => 'text'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com/', 'type' => 'text'],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/', 'type' => 'text'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/', 'type' => 'text'],
            ['key' => 'footer_faq_link', 'value' => '#', 'type' => 'text'],
            ['key' => 'footer_terms_link', 'value' => '#', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'type' => $setting['type']]
            );
        }
    }
}
