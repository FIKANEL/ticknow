@extends('layouts.public')
@section('title', $movie->title)

@section('styles')
<style>
    .movie-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: white;
        padding: 40px 0;
    }
    .movie-hero .poster-img {
        width: 220px;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .rating-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
        color: white;
    }
    .date-picker {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 8px;
    }
    .date-picker .date-btn {
        min-width: 70px;
        text-align: center;
        padding: 10px 14px;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        background: white;
        text-decoration: none;
        color: var(--text-primary);
        transition: all 0.2s;
        flex-shrink: 0;
    }
    .date-picker .date-btn:hover { border-color: var(--primary); }
    .date-picker .date-btn.active {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
    }
    .date-picker .date-btn .day-name {
        font-size: 0.7rem;
        font-weight: 500;
        text-transform: uppercase;
    }
    .date-picker .date-btn .day-num {
        font-size: 1.2rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .cinema-schedule {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .cinema-schedule h5 {
        font-weight: 700;
        margin-bottom: 4px;
    }
    .cinema-schedule .city-name {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 12px;
    }
    .showtime-btn {
        display: inline-block;
        padding: 8px 18px;
        border: 2px solid var(--primary);
        border-radius: 8px;
        color: var(--primary);
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.2s;
        margin: 4px;
    }
    .showtime-btn:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-1px);
    }
    .studio-type {
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        margin-bottom: 6px;
    }
    .price-tag {
        font-size: 0.8rem;
        color: var(--primary);
        font-weight: 600;
    }
</style>
@endsection

@section('hero')
<div class="movie-hero">
    <div class="container">
        <nav class="mb-3">
            <a href="{{ route('public.index') }}" class="text-white text-decoration-none opacity-75 small">Beranda</a>
            <span class="text-white opacity-50 mx-2">/</span>
            <span class="text-white small">{{ $movie->title }}</span>
        </nav>
        <div class="row align-items-center">
            <div class="col-auto">
                <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="poster-img">
            </div>
            <div class="col">
                <div class="mb-2">
                    <span class="text-info small fw-semibold">Tayang : {{ $movie->release_date?->format('d M Y') ?? '-' }}</span>
                </div>
                <h1 class="fw-bold mb-2" style="font-size: 2rem;">{{ $movie->title }}</h1>
                <p class="opacity-75 mb-3">{{ $movie->genre }}</p>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    @if($movie->trailer_url)
                    <a href="{{ $movie->trailer_url }}" target="_blank" class="btn btn-outline-light rounded-pill px-4">
                        <i class="fas fa-play me-2"></i>Lihat Trailer
                    </a>
                    @endif
                    <span class="opacity-75"><i class="far fa-clock me-1"></i>{{ $movie->duration }} menit</span>
                    <span class="rating-pill" style="background:{{ $movie->rating_color }}">{{ $movie->rating }}</span>
                    <span class="opacity-75">{{ $movie->format }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')

{{-- TABS --}}
<ul class="nav nav-tabs mb-4" style="border-color:#e2e8f0">
    <li class="nav-item">
        <a class="nav-link active fw-semibold" href="#jadwal" data-bs-toggle="tab" style="color:var(--primary)">Jadwal</a>
    </li>
    <li class="nav-item">
        <a class="nav-link fw-semibold text-muted" href="#detail" data-bs-toggle="tab">Detail</a>
    </li>
</ul>

<div class="tab-content">
    {{-- TAB: JADWAL --}}
    <div class="tab-pane fade show active" id="jadwal">
        {{-- Date Picker --}}
        <div class="date-picker mb-4">
            @foreach($dates as $date)
            <a href="{{ route('public.movie.detail', ['id' => $movie->id, 'date' => $date->format('Y-m-d'), 'city' => $selectedCity]) }}"
               class="date-btn {{ $selectedDate == $date->format('Y-m-d') ? 'active' : '' }}">
                <div class="day-name">{{ $date->isToday() ? 'Hari ini' : $date->translatedFormat('D') }}</div>
                <div class="day-num">{{ $date->format('d') }}</div>
            </a>
            @endforeach
        </div>

        {{-- City Filter --}}
        @if($availableCities->count() > 0)
        <div class="mb-4 d-flex gap-2 flex-wrap align-items-center">
            <i class="fas fa-filter text-muted me-1"></i>
            <a href="{{ route('public.movie.detail', ['id' => $movie->id, 'date' => $selectedDate]) }}"
               class="btn btn-sm {{ !$selectedCity ? 'btn-primary-ticknow' : 'btn-outline-secondary' }} rounded-pill">
                Semua Kota
            </a>
            @foreach($availableCities as $city)
            <a href="{{ route('public.movie.detail', ['id' => $movie->id, 'date' => $selectedDate, 'city' => $city->name]) }}"
               class="btn btn-sm {{ $selectedCity == $city->name ? 'btn-primary-ticknow' : 'btn-outline-secondary' }} rounded-pill">
                {{ $city->name }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Schedules --}}
        @forelse($cinemaSchedules as $schedule)
        <div class="cinema-schedule">
            <h5><i class="fas fa-building me-2 text-muted" style="font-size:0.9rem"></i>{{ $schedule['cinema']->name }}</h5>
            <div class="city-name"><i class="fas fa-map-marker-alt me-1"></i>{{ $schedule['city'] }} — {{ $schedule['cinema']->address }}</div>
            
            @php
                $groupedByStudio = collect($schedule['showtimes'])->groupBy(fn($s) => $s->studio->name . '|' . $s->studio->type);
            @endphp

            @foreach($groupedByStudio as $key => $times)
                @php [$studioName, $studioType] = explode('|', $key); @endphp
                <div class="mb-3">
                    <div class="studio-type">
                        {{ strtoupper($studioType) }} — {{ $studioName }}
                        <span class="price-tag ms-2">Rp {{ number_format($times->first()->price, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        @foreach($times->sortBy('show_time') as $showtime)
                        @auth
                            <a href="{{ route('public.select_seat', $showtime->id) }}" class="showtime-btn">
                                {{ \Carbon\Carbon::parse($showtime->show_time)->format('H:i') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="showtime-btn" title="Login untuk memesan">
                                {{ \Carbon\Carbon::parse($showtime->show_time)->format('H:i') }}
                            </a>
                        @endauth
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        @empty
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <p class="text-muted">Belum ada jadwal untuk tanggal ini.</p>
        </div>
        @endforelse
    </div>

    {{-- TAB: DETAIL --}}
    <div class="tab-pane fade" id="detail">
        <div class="bg-white rounded-4 p-4">
            <h5 class="fw-bold mb-3">Sinopsis</h5>
            <p class="text-muted" style="line-height:1.8">{{ $movie->synopsis ?? 'Sinopsis belum tersedia.' }}</p>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless small">
                        <tr><td class="text-muted fw-semibold" width="140">Genre</td><td>{{ $movie->genre }}</td></tr>
                        <tr><td class="text-muted fw-semibold">Durasi</td><td>{{ $movie->duration }} menit</td></tr>
                        <tr><td class="text-muted fw-semibold">Rating</td><td>{{ $movie->rating }}</td></tr>
                        <tr><td class="text-muted fw-semibold">Format</td><td>{{ $movie->format }}</td></tr>
                        <tr><td class="text-muted fw-semibold">Tanggal Rilis</td><td>{{ $movie->release_date?->format('d M Y') }}</td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
