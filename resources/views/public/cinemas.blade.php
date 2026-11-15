@extends('layouts.public')
@section('title', 'Daftar Bioskop')

@section('content')
<h2 class="section-title"><i class="fas fa-building me-2"></i>Daftar Bioskop Cinema XXI</h2>

{{-- City Filter --}}
<div class="d-flex gap-2 flex-wrap mb-4">
    <a href="{{ route('public.cinemas') }}" class="btn btn-sm {{ !$selectedCity ? 'btn-primary-ticknow' : 'btn-outline-secondary' }} rounded-pill">
        Semua Kota
    </a>
    @foreach($cities as $city)
    <a href="{{ route('public.cinemas', ['city' => $city->name]) }}" 
       class="btn btn-sm {{ $selectedCity == $city->name ? 'btn-primary-ticknow' : 'btn-outline-secondary' }} rounded-pill">
        {{ $city->name }}
    </a>
    @endforeach
</div>

<div class="row g-3">
    @foreach($cinemas as $cinema)
    <div class="col-md-6">
        <div class="bg-white rounded-4 p-4 h-100" style="box-shadow: var(--shadow-sm); transition: all 0.3s;">
            <h5 class="fw-bold mb-2">
                <i class="fas fa-building me-2" style="color:var(--primary)"></i>{{ $cinema->name }}
            </h5>
            <p class="small text-muted mb-2">
                <i class="fas fa-map-marker-alt me-1"></i>{{ $cinema->address ?? '-' }}
            </p>
            <span class="badge rounded-pill" style="background: rgba(13,148,136,0.1); color: var(--primary);">
                <i class="fas fa-map me-1"></i>{{ $cinema->city->name }}
            </span>
        </div>
    </div>
    @endforeach
</div>
@endsection
