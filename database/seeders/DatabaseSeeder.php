<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\City;
use App\Models\Cinema;
use App\Models\Studio;
use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============================
        // 1. ADMIN USER
        // ============================
        User::create([
            'name' => 'Admin TICKNOW',
            'email' => 'admin@ticknow.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Demo Customer
        User::create([
            'name' => 'Fikkan El Haq',
            'email' => 'fikkan@unesa.ac.id',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081234567890',
        ]);

        // ============================
        // 2. CITIES
        // ============================
        $cities = ['SURABAYA', 'JAKARTA', 'BANDUNG', 'SEMARANG', 'MALANG', 'YOGYAKARTA'];
        $cityModels = [];
        foreach ($cities as $city) {
            $cityModels[$city] = City::create(['name' => $city]);
        }

        // ============================
        // 3. CINEMAS
        // ============================
        $cinemas = [
            ['name' => 'TUNJUNGAN PLAZA XXI', 'city' => 'SURABAYA', 'address' => 'Tunjungan Plaza Lt. 5, Jl. Basuki Rahmat No.8-12'],
            ['name' => 'CIPUTRA WORLD XXI', 'city' => 'SURABAYA', 'address' => 'Ciputra World Lt. 5, Jl. Mayjend Sungkono No.89'],
            ['name' => 'GRAND CITY XXI', 'city' => 'SURABAYA', 'address' => 'Grand City Mall Lt. 3, Jl. Walikota Mustajab'],
            ['name' => 'GRAND INDONESIA XXI', 'city' => 'JAKARTA', 'address' => 'Grand Indonesia Shopping Town Lt. 5'],
            ['name' => 'CENTRAL PARK XXI', 'city' => 'JAKARTA', 'address' => 'Central Park Mall Lt. 3, Jl. Letjend S. Parman'],
            ['name' => 'PARIS VAN JAVA XXI', 'city' => 'BANDUNG', 'address' => 'Paris Van Java Resort Lt. 3, Jl. Sukajadi No.137-139'],
            ['name' => 'PARAGON XXI', 'city' => 'SEMARANG', 'address' => 'Paragon City Mall Lt. 3, Jl. Pemuda No.118'],
            ['name' => 'DIENG PLAZA XXI', 'city' => 'MALANG', 'address' => 'Dieng Plaza Lt. 3, Jl. Raya Langsep No.10'],
            ['name' => 'AMBARUKMO XXI', 'city' => 'YOGYAKARTA', 'address' => 'Ambarukmo Plaza Lt. 3, Jl. Laksda Adisucipto No.80'],
        ];

        $cinemaModels = [];
        foreach ($cinemas as $c) {
            $cinemaModels[$c['name']] = Cinema::create([
                'city_id' => $cityModels[$c['city']]->id,
                'name' => $c['name'],
                'address' => $c['address'],
            ]);
        }

        // ============================
        // 4. STUDIOS (for each cinema)
        // ============================
        $studioTypes = [
            ['name' => 'Regular 1', 'type' => 'regular', 'capacity' => 120, 'rows' => 10, 'cols' => 12],
            ['name' => 'Regular 2', 'type' => 'regular', 'capacity' => 96, 'rows' => 8, 'cols' => 12],
            ['name' => 'Premiere', 'type' => 'premiere', 'capacity' => 48, 'rows' => 6, 'cols' => 8],
        ];

        foreach ($cinemaModels as $cinema) {
            foreach ($studioTypes as $st) {
                Studio::create([
                    'cinema_id' => $cinema->id,
                    'name' => $st['name'],
                    'type' => $st['type'],
                    'capacity' => $st['capacity'],
                    'rows' => $st['rows'],
                    'cols' => $st['cols'],
                ]);
            }
        }

        // ============================
        // 5. MOVIES
        // ============================
        $movies = [
            [
                'title' => 'Hantu Kampus',
                'genre' => 'Horror',
                'duration' => 106,
                'rating' => 'D17',
                'synopsis' => 'Sekelompok mahasiswa terjebak di gedung tua kampus saat malam hari. Mereka menemukan bahwa hantu penunggu gedung telah bangkit dan mengincar mereka satu per satu. Akankah mereka bisa keluar hidup-hidup sebelum fajar tiba?',
                'poster' => 'images/posters/poster_hantu_kampus_1778470449075.png',
                'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'release_date' => '2026-05-01',
                'status' => 'now_showing',
                'format' => '2D',
            ],
            [
                'title' => 'Cinta di Kota Hujan',
                'genre' => 'Romance, Drama',
                'duration' => 118,
                'rating' => 'R13',
                'synopsis' => 'Di kota Bogor yang dikenal sebagai Kota Hujan, dua jiwa yang kesepian bertemu di sebuah halte bus. Pertemuan tak sengaja itu mengubah hidup mereka selamanya. Sebuah kisah cinta yang hangat di tengah gerimis.',
                'poster' => 'images/posters/poster_cinta_kota_hujan_1778470464489.png',
                'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'release_date' => '2026-04-25',
                'status' => 'now_showing',
                'format' => '2D',
            ],
            [
                'title' => 'Garuda Warrior',
                'genre' => 'Action, Adventure',
                'duration' => 135,
                'rating' => 'R13',
                'synopsis' => 'Di era kerajaan Majapahit, seorang prajurit muda mendapat panggilan Garuda untuk melawan pasukan kegelapan yang mengancam Nusantara. Dengan kekuatan mistis dan keberanian tak tergoyahkan, ia menjadi harapan terakhir peradaban.',
                'poster' => 'images/posters/poster_garuda_warrior_1778470484179.png',
                'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'release_date' => '2026-05-08',
                'status' => 'now_showing',
                'format' => 'IMAX',
            ],
            [
                'title' => 'Petualangan Nusa',
                'genre' => 'Animation, Adventure',
                'duration' => 95,
                'rating' => 'SU',
                'synopsis' => 'Nusa, anak kecil dari desa terpencil di Nusa Tenggara, menemukan peta ajaib yang menunjukkan lokasi harta karun legendaris. Bersama teman-temannya, ia menjelajahi pulau-pulau misterius penuh keajaiban dan bahaya.',
                'poster' => 'images/posters/poster_petualangan_nusa_1778470512633.png',
                'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'release_date' => '2026-05-10',
                'status' => 'now_showing',
                'format' => '2D',
            ],
            [
                'title' => 'Detektif Jalanan',
                'genre' => 'Thriller, Crime',
                'duration' => 128,
                'rating' => 'D17',
                'synopsis' => 'Seorang detektif jalanan yang bekerja di bawah radar polisi resmi harus mengungkap kasus pembunuhan berantai di Jakarta. Semakin dalam ia menyelidiki, semakin ia menyadari bahwa pelakunya lebih dekat dari yang ia duga.',
                'poster' => 'images/posters/poster_detektif_jalanan_1778470529665.png',
                'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'release_date' => '2026-04-18',
                'status' => 'now_showing',
                'format' => '2D',
            ],
            [
                'title' => 'Laut Biru Terakhir',
                'genre' => 'Drama',
                'duration' => 112,
                'rating' => 'SU',
                'synopsis' => 'Kisah seorang nelayan tua di pesisir Sulawesi yang berjuang mempertahankan tradisi melaut di tengah modernisasi. Film yang mengharukan tentang cinta, warisan budaya, dan hubungan manusia dengan lautan.',
                'poster' => 'images/posters/poster_laut_biru_1778470549041.png',
                'trailer_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'release_date' => '2026-05-15',
                'status' => 'coming_soon',
                'format' => '2D',
            ],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }

        // ============================
        // 6. SHOWTIMES (for Now Showing movies)
        // ============================
        $nowShowing = Movie::where('status', 'now_showing')->get();
        $allStudios = Studio::all();
        $today = Carbon::parse('2026-05-21');
        $times = ['10:00', '12:45', '15:30', '18:15', '21:00'];
        $prices = [
            'regular' => 35000,
            'premiere' => 75000,
            'imax' => 60000,
            'deluxe' => 50000,
        ];

        foreach ($nowShowing as $movie) {
            // Create showtimes for the next 7 days starting from today
            for ($d = 0; $d < 7; $d++) {
                $date = $today->copy()->addDays($d);
                
                // Pick 6 random studios for each movie each day
                $selectedStudios = $allStudios->random(min(6, $allStudios->count()));
                
                foreach ($selectedStudios as $studio) {
                    // Pick 2-3 random show times
                    $selectedTimes = array_slice($times, rand(0, 2), rand(2, 3));
                    
                    foreach ($selectedTimes as $time) {
                        Showtime::create([
                            'movie_id' => $movie->id,
                            'studio_id' => $studio->id,
                            'show_date' => $date->format('Y-m-d'),
                            'show_time' => $time,
                            'price' => $prices[$studio->type] ?? 35000,
                        ]);
                    }
                }
            }
        }

        // ============================
        // 7. FOODS & SETTINGS
        // ============================
        $this->call([
            FoodSeeder::class,
            SettingSeeder::class,
            PromoSeeder::class,
        ]);
    }
}
