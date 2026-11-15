<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $site_settings['app_name'] ?? 'TICKNOW Cinema' }} - @yield('title', 'Feel the Movies Beyond')</title>
    <meta name="description" content="{{ $site_settings['app_name'] ?? 'TICKNOW' }} - Sistem Informasi Manajemen Pemesanan Tiket Bioskop Cinema 21">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Fonts & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary: {{ $site_settings['primary_color'] ?? '#0d9488' }};
            --primary-dark: {{ $site_settings['primary_dark'] ?? '#0a7d72' }};
            --primary-light: {{ $site_settings['primary_light'] ?? '#14b8a6' }};
            --accent: {{ $site_settings['accent_color'] ?? '#f59e0b' }};
            --bg-main: #f0f4f8;
            --bg-card: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --gradient-primary: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
            --gradient-hero: linear-gradient(135deg, #e0f2fe 0%, #f0fdfa 50%, #ecfdf5 100%);
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 14px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 30px rgba(0,0,0,0.12);
            --radius: 12px;
            --footer-bg: {{ $site_settings['footer_bg_color'] ?? '#1e293b' }};
            --footer-text: {{ $site_settings['footer_text_color'] ?? '#94a3b8' }};
        }

        * { box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            margin: 0;
        }

        /* ===== NAVBAR ===== */
        .navbar-ticknow {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 1px 20px rgba(0,0,0,0.06);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .navbar-ticknow .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--primary) !important;
            letter-spacing: -0.5px;
        }
        .navbar-ticknow .navbar-brand span {
            color: var(--text-primary);
        }
        .navbar-ticknow .nav-link {
            color: var(--text-primary) !important;
            font-weight: 500;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .navbar-ticknow .nav-link:hover {
            background: rgba(13,148,136,0.08);
            color: var(--primary) !important;
        }
        .navbar-ticknow .btn-login {
            background: var(--gradient-primary);
            color: white !important;
            border: none;
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .navbar-ticknow .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13,148,136,0.4);
        }

        /* ===== HERO ===== */
        .hero-section {
            background: var(--gradient-hero);
            padding: 60px 0 40px;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 20px;
            letter-spacing: -1px;
        }
        .hero-section h1 em {
            font-style: italic;
            color: var(--primary);
        }
        .search-box {
            max-width: 560px;
            margin: 0 auto;
        }
        .search-box .input-group {
            background: white;
            border-radius: 50px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            border: 2px solid transparent;
            transition: all 0.3s;
        }
        .search-box .input-group:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13,148,136,0.1);
        }
        .search-box .form-control {
            border: none;
            padding: 14px 20px;
            font-size: 1rem;
        }
        .search-box .form-control:focus { box-shadow: none; }
        .search-box .input-group-text {
            background: transparent;
            border: none;
            padding: 0 20px;
            color: var(--text-secondary);
        }

        /* ===== QUICK NAV ===== */
        .quick-nav {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 30px;
        }
        .quick-nav a {
            text-decoration: none;
            text-align: center;
            color: var(--text-primary);
            transition: all 0.3s;
        }
        .quick-nav a:hover {
            transform: translateY(-3px);
        }
        .quick-nav .icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            font-size: 1.4rem;
            transition: all 0.3s;
        }
        .quick-nav a:hover .icon-circle {
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }
        .icon-bioskop { background: #fef3c7; color: #f59e0b; }
        .icon-film { background: #e0f2fe; color: #0ea5e9; }
        .icon-promo { background: #fce7f3; color: #ec4899; }
        .icon-riwayat { background: #ecfdf5; color: #10b981; }

        /* ===== MOVIE CARD ===== */
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 24px;
            color: var(--text-primary);
        }
        .movie-card {
            background: var(--bg-card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            height: 100%;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .movie-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
            color: inherit;
        }
        .movie-card .poster-wrap {
            position: relative;
            overflow: hidden;
            aspect-ratio: 2/3;
        }
        .movie-card .poster-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        .movie-card:hover .poster-wrap img {
            transform: scale(1.05);
        }
        .movie-card .poster-wrap .rating-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            color: white;
        }
        .movie-card .poster-wrap .format-badge {
            position: absolute;
            bottom: 10px;
            left: 10px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .movie-card .card-info {
            padding: 14px;
        }
        .movie-card .card-info h5 {
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 4px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .movie-card .card-info .genre {
            font-size: 0.8rem;
            color: var(--text-secondary);
        }
        .movie-card .card-info .duration {
            font-size: 0.75rem;
            color: var(--primary);
            font-weight: 600;
            margin-top: 4px;
        }

        /* ===== FOOTER ===== */
        .footer-ticknow {
            background: var(--footer-bg);
            color: var(--footer-text);
            padding: 50px 0 30px;
            margin-top: 60px;
        }
        .footer-ticknow h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .footer-ticknow a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-ticknow a:hover {
            color: var(--primary-light);
        }
        .footer-ticknow .copyright {
            border-top: 1px solid #334155;
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
            font-size: 0.85rem;
        }

        /* ===== UTILITIES ===== */
        .btn-primary-ticknow {
            background: var(--gradient-primary);
            border: none;
            color: white;
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-primary-ticknow:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13,148,136,0.4);
            color: white;
        }
        .btn-outline-ticknow {
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 50px;
            padding: 6px 20px;
            font-weight: 600;
            background: transparent;
            transition: all 0.3s;
        }
        .btn-outline-ticknow:hover {
            background: var(--primary);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 { font-size: 1.8rem; }
            .quick-nav { gap: 16px; }
            .quick-nav .icon-circle { width: 50px; height: 50px; font-size: 1.1rem; }
            .quick-nav span { font-size: 0.75rem; }
        }
    </style>

    @yield('styles')
</head>
<body>

    {{-- ===== NAVBAR ===== --}}
    <nav class="navbar navbar-expand-lg navbar-ticknow">
        <div class="container">
            <a class="navbar-brand" href="{{ route('public.index') }}">
                <i class="fas fa-film me-2"></i>{{ strtoupper(substr($site_settings['app_name'] ?? 'TICKNOW', 0, 1)) }}<span>{{ strtoupper(substr($site_settings['app_name'] ?? 'TICKNOW', 1)) }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.index') ? 'fw-bold' : '' }}" href="{{ route('public.index') }}">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.cinemas') ? 'fw-bold' : '' }}" href="{{ route('public.cinemas') }}">
                            <i class="fas fa-building me-1"></i> Bioskop
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.mfood*') ? 'fw-bold' : '' }}" href="{{ route('public.mfood.index') }}">
                            <i class="fas fa-hamburger me-1"></i> m.food
                        </a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.history') ? 'fw-bold' : '' }}" href="{{ route('public.history') }}">
                            <i class="fas fa-history me-1"></i> Riwayat
                        </a>
                    </li>
                    @endauth
                </ul>

                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                @if(Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2 text-muted"></i>Admin Panel
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('public.history') }}">
                                    <i class="fas fa-history me-2 text-muted"></i>Riwayat Pemesanan
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-login" href="{{ route('register') }}">Buat Akun</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    {{-- ===== HERO (optional) ===== --}}
    @yield('hero')

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="footer-ticknow">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-film me-2"></i>{{ $site_settings['app_name'] ?? 'TICKNOW' }}</h5>
                    <p class="small">{{ $site_settings['footer_text'] ?? 'Sistem Informasi Manajemen Pemesanan Tiket Bioskop Cinema 21. Platform terbaik untuk menikmati pengalaman menonton film.' }}</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="text-white fw-bold">Menu</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('public.index') }}" style="color:var(--footer-text)">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('public.cinemas') }}" style="color:var(--footer-text)">Bioskop</a></li>
                        <li class="mb-2"><a href="{{ route('public.mfood.index') }}" style="color:var(--footer-text)">m.food</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6 class="text-white fw-bold">Bantuan</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ $site_settings['footer_faq_link'] ?? '#' }}" style="color:var(--footer-text)">FAQ</a></li>
                        <li class="mb-2"><a href="{{ $site_settings['footer_terms_link'] ?? '#' }}" style="color:var(--footer-text)">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-white fw-bold">Ikuti Kami</h6>
                    <div class="d-flex gap-3 mb-3">
                        <a href="{{ $site_settings['social_instagram'] ?? '#' }}" style="color:var(--footer-text)"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="{{ $site_settings['social_twitter'] ?? '#' }}" style="color:var(--footer-text)"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="{{ $site_settings['social_facebook'] ?? '#' }}" style="color:var(--footer-text)"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="{{ $site_settings['social_youtube'] ?? '#' }}" style="color:var(--footer-text)"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                    <p class="small mb-0">Kelompok 5 - D4 Manajemen Informatika</p>
                    <p class="small mb-0">Universitas Negeri Surabaya © {{ date('Y') }}</p>
                </div>
            </div>
            <div class="copyright">
                <p class="mb-0">SIM TICKNOW — Tugas UAS Sistem Informasi Manajemen | Built with Laravel</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true, position: 'top-end', showConfirmButton: false,
            timer: 3000, timerProgressBar: true,
        });

        @if(session('success'))
            Toast.fire({ icon: 'success', title: 'Berhasil!', text: {!! json_encode(session('success')) !!} });
        @endif
        @if(session('error'))
            Toast.fire({ icon: 'error', title: 'Gagal!', text: {!! json_encode(session('error')) !!} });
        @endif
    </script>

    @yield('scripts')
</body>
</html>
