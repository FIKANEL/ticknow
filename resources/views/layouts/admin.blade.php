<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - TICKNOW Cinema 21</title>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --admin-primary: #0d9488;
            --admin-secondary: #0a7d72;
            --admin-dark: #134e4a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            overflow-x: hidden;
        }

        /* Sidebar */
        #sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--admin-dark) 0%, var(--admin-primary) 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: margin-left 0.3s;
        }
        .sidebar-brand {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            font-weight: 800;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            letter-spacing: 1px;
        }
        .sidebar-brand i { margin-right: 10px; }
        .sidebar-menu { padding: 1rem 0; }
        .sidebar-heading {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.4);
            padding: 0.5rem 1.5rem;
            margin-top: 0.5rem;
            font-weight: 700;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.7rem 1.5rem;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.88rem;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        .sidebar-link.active {
            background: rgba(255,255,255,0.12);
            color: #fff;
            font-weight: 700;
            border-left-color: #fff;
        }
        .sidebar-link i {
            width: 24px;
            text-align: center;
            margin-right: 12px;
            font-size: 0.9rem;
        }

        /* Main Content */
        #main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Bar */
        .top-bar {
            height: 70px;
            background: #fff;
            box-shadow: 0 1px 10px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        /* Dashboard Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            border-left: 4px solid var(--admin-primary);
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .stat-card .stat-value {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--admin-dark);
        }
        .stat-card .stat-label {
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 500;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            color: var(--admin-dark);
            padding: 1rem 1.5rem;
            border-radius: 12px 12px 0 0 !important;
        }
        
        .table th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 600;
        }

        /* Mobile */
        @media (max-width: 768px) {
            #sidebar { margin-left: -260px; }
            #sidebar.show { margin-left: 0; }
            #main-content { margin-left: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>
    {{-- SIDEBAR --}}
    <aside id="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-film"></i> TICKNOW
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-heading">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>

            <div class="sidebar-heading">Manajemen Data</div>
            <a href="{{ route('admin.movies') }}" class="sidebar-link {{ request()->routeIs('admin.movies*') ? 'active' : '' }}">
                <i class="fas fa-film"></i> Daftar Film
            </a>
            <a href="{{ route('admin.showtimes') }}" class="sidebar-link {{ request()->routeIs('admin.showtimes*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Jadwal Tayang
            </a>
            <a href="{{ route('admin.cinemas') }}" class="sidebar-link {{ request()->routeIs('admin.cinemas*') ? 'active' : '' }}">
                <i class="fas fa-building"></i> Bioskop
            </a>

            <div class="sidebar-heading">Transaksi</div>
            <a href="{{ route('admin.bookings') }}" class="sidebar-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
                <i class="fas fa-ticket-alt"></i> Pesanan Tiket
            </a>
            <a href="{{ route('admin.foods') }}" class="sidebar-link {{ request()->routeIs('admin.foods*') ? 'active' : '' }}">
                <i class="fas fa-hamburger"></i> Menu m.food
            </a>
            <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan
            </a>
            <a href="{{ route('admin.promos') }}" class="sidebar-link {{ request()->routeIs('admin.promos*') ? 'active' : '' }}">
                <i class="fas fa-gift"></i> Kelola Promo
            </a>

            <div class="sidebar-heading">Sistem</div>
            <a href="{{ route('admin.settings') }}" class="sidebar-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Pengaturan Web
            </a>
            <a href="{{ route('public.index') }}" class="sidebar-link" target="_blank">
                <i class="fas fa-external-link-alt"></i> Lihat Website
            </a>

            <div class="px-3 mt-4">
                <form action="{{ route('logout') }}" method="POST" id="logout-form-admin">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 rounded-pill fw-bold" style="font-size: 0.85rem;" onclick="event.preventDefault(); confirmLogout();">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <div id="main-content">
        <nav class="top-bar">
            <button class="btn btn-link d-md-none p-0" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="fas fa-bars fa-lg" style="color:var(--admin-primary)"></i>
            </button>
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 text-muted small d-none d-sm-inline">
                    Halo, <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
                </span>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" 
                     style="width:36px;height:36px;background:var(--admin-primary);">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4 flex-grow-1">
            @yield('content')
        </div>

        <footer class="bg-white border-top py-3 mt-auto">
            <div class="container text-center text-muted small">
                &copy; {{ date('Y') }} TICKNOW Admin Panel — Kelompok 5, D4 Manajemen Informatika UNESA
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true, position: 'top-end', showConfirmButton: false,
            timer: 3000, timerProgressBar: true,
        });

        @if(session('success'))
            Toast.fire({ icon: 'success', title: {!! json_encode(session('success')) !!} });
        @endif
        @if(session('error'))
            Toast.fire({ icon: 'error', title: {!! json_encode(session('error')) !!} });
        @endif

        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin keluar?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form-admin').submit();
                }
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
