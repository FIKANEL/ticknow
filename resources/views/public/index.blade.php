@extends('layouts.public')
@section('title', 'Beranda')

@section('hero')
<section class="hero-section">
    <div class="container">
        <h1>Feel the movies <em>beyond</em></h1>
        <div class="search-box">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" placeholder="Cari film atau bioskop..." id="searchInput">
            </div>
        </div>
        <div class="quick-nav">
            <a href="{{ route('public.cinemas') }}">
                <div class="icon-circle icon-bioskop"><i class="fas fa-building"></i></div>
                <span class="small fw-semibold">Bioskop</span>
            </a>
            <a href="#nowShowing">
                <div class="icon-circle icon-film"><i class="fas fa-film"></i></div>
                <span class="small fw-semibold">Film</span>
            </a>
            <a href="#promoSection">
                <div class="icon-circle icon-promo"><i class="fas fa-gift"></i></div>
                <span class="small fw-semibold">Promo</span>
            </a>
            @auth
            <a href="{{ route('public.history') }}">
                <div class="icon-circle icon-riwayat"><i class="fas fa-history"></i></div>
                <span class="small fw-semibold">Riwayat</span>
            </a>
            @endauth
        </div>
    </div>
</section>
@endsection

@section('content')

{{-- NOW SHOWING --}}
<section id="nowShowing" class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0">🎬 Sedang Tayang</h2>
    </div>

    <div class="row g-3" id="movieGrid">
        @foreach($nowShowing as $movie)
        <div class="col-6 col-md-4 col-lg-3 col-xl-2 movie-item" data-title="{{ strtolower($movie->title) }}">
            <a href="{{ route('public.movie.detail', $movie->id) }}" class="movie-card">
                <div class="poster-wrap">
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" loading="lazy">
                    <span class="rating-badge" style="background:{{ $movie->rating_color }}">{{ $movie->rating }}</span>
                    @if($movie->format !== '2D')
                        <span class="format-badge">{{ $movie->format }}</span>
                    @endif
                </div>
                <div class="card-info">
                    <h5>{{ $movie->title }}</h5>
                    <div class="genre">{{ $movie->genre }}</div>
                    <div class="duration"><i class="far fa-clock me-1"></i>{{ $movie->duration }} menit</div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>

{{-- COMING SOON --}}
@if($comingSoon->count() > 0)
<section class="mb-5">
    <h2 class="section-title">🍿 Segera Tayang</h2>
    <div class="row g-3">
        @foreach($comingSoon as $movie)
        <div class="col-6 col-md-4 col-lg-3 col-xl-2 movie-item" data-title="{{ strtolower($movie->title) }}">
            <a href="{{ route('public.movie.detail', $movie->id) }}" class="movie-card" style="opacity:0.85">
                <div class="poster-wrap">
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" loading="lazy">
                    <span class="rating-badge" style="background:{{ $movie->rating_color }}">{{ $movie->rating }}</span>
                    <span class="format-badge"><i class="fas fa-clock me-1"></i>{{ $movie->release_date->format('d M') }}</span>
                </div>
                <div class="card-info">
                    <h5>{{ $movie->title }}</h5>
                    <div class="genre">{{ $movie->genre }}</div>
                    <div class="duration"><i class="far fa-calendar me-1"></i>{{ $movie->release_date->format('d M Y') }}</div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- PROMO SECTION --}}
@if($promos->count() > 0)
<section id="promoSection" class="mb-5">
    <h2 class="section-title">🎁 Promo & Penawaran</h2>
    <div class="row g-4">
        @foreach($promos as $promo)
        <div class="{{ $loop->index < 2 ? 'col-md-6' : 'col-md-4' }}">
            <div class="p-4 rounded-4 position-relative overflow-hidden h-100" style="background: linear-gradient(135deg, {{ $promo->gradient_from }}, {{ $promo->gradient_to }}); color: white; min-height: {{ $loop->index < 2 ? '180px' : '150px' }};">
                <div style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,0.08);"></div>
                <div style="position:absolute;bottom:-30px;right:40px;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.05);"></div>
                @if($loop->index < 2)
                    <span class="badge fw-bold mb-2" style="background:{{ $promo->badge_color }};">{{ $promo->badge_text }}</span>
                    <h4 class="fw-bold mb-1">{{ $promo->title }}</h4>
                    <p class="small opacity-75 mb-2">{{ $promo->description }}</p>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge bg-light text-dark"><i class="fas fa-calendar me-1"></i>{{ $promo->start_date->format('d M') }} - {{ $promo->end_date->format('d M Y') }}</span>
                    </div>
                @else
                    <div class="text-center">
                        <i class="{{ $promo->icon }} fa-2x mb-2 opacity-75"></i>
                        <h5 class="fw-bold mb-1">{{ $promo->title }}</h5>
                        <p class="small opacity-75 mb-0">{{ $promo->description }}</p>
                    </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- INFO SECTION --}}
<section class="mb-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="p-4 rounded-4 h-100" style="background: linear-gradient(135deg, #134e4a, #0d9488); color: white;">
                <h5 class="fw-bold mb-2"><i class="fas fa-crown me-2"></i>Studio Premiere</h5>
                <p class="small mb-0 opacity-75">Rasakan kemewahan kursi premium serta makanan ala restoran dengan servis terbaik di studio The Premiere.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 rounded-4 h-100" style="background: linear-gradient(135deg, #1e3a5f, #0ea5e9); color: white;">
                <h5 class="fw-bold mb-2"><i class="fas fa-expand me-2"></i>Studio IMAX</h5>
                <p class="small mb-0 opacity-75">Rasakan bedanya nonton film high-definition dengan sistem proyeksi laser 4K di layar raksasa IMAX.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 rounded-4 h-100" style="background: linear-gradient(135deg, #7c2d12, #f59e0b); color: white;">
                <h5 class="fw-bold mb-2"><i class="fas fa-utensils me-2"></i>m.food</h5>
                <p class="small mb-0 opacity-75">Makanan & minuman enak siap nemenin nonton! Pesan langsung dari aplikasi tanpa antre.</p>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    // Simple client-side search
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const query = e.target.value.toLowerCase();
        document.querySelectorAll('.movie-item').forEach(item => {
            const title = item.dataset.title;
            item.style.display = title.includes(query) ? '' : 'none';
        });
    });
</script>
@endsection
