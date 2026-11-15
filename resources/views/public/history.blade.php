@extends('layouts.public')
@section('title', 'Riwayat Pemesanan')

@section('content')
<h2 class="section-title"><i class="fas fa-history me-2"></i>Riwayat Pemesanan</h2>

@forelse($bookings as $booking)
<div class="bg-white rounded-4 p-3 mb-3 d-flex align-items-center gap-3" style="box-shadow: var(--shadow-sm);">
    <img src="{{ $booking->showtime->movie->poster_url }}" alt="{{ $booking->showtime->movie->title }}" 
         style="width:60px; height:80px; object-fit:cover; border-radius:8px;">
    <div class="flex-grow-1">
        <h6 class="fw-bold mb-1">{{ $booking->showtime->movie->title }}</h6>
        <div class="small text-muted">
            {{ $booking->showtime->studio->cinema->name }} — {{ $booking->showtime->studio->name }}
        </div>
        <div class="small text-muted">
            {{ $booking->showtime->show_date->format('d M Y') }} | {{ \Carbon\Carbon::parse($booking->showtime->show_time)->format('H:i') }}
        </div>
        <div class="small">
            Kursi: <strong style="color:var(--primary)">{{ implode(', ', $booking->seats) }}</strong>
        </div>
    </div>
    <div class="text-end">
        <div class="fw-bold mb-1" style="color:var(--primary)">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
        <span class="badge rounded-pill {{ $booking->status == 'confirmed' ? 'bg-success' : ($booking->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
            {{ ucfirst($booking->status) }}
        </span>
        <div class="mt-1">
            <a href="{{ route('public.ticket', $booking->id) }}" class="btn btn-sm btn-outline-ticknow">
                <i class="fas fa-ticket-alt me-1"></i>Lihat Tiket
            </a>
        </div>
    </div>
</div>
@empty
<div class="text-center py-5">
    <i class="fas fa-ticket-alt fa-4x text-muted mb-3"></i>
    <h5 class="text-muted">Belum ada pemesanan</h5>
    <p class="text-muted">Yuk pesan tiket nonton pertamamu!</p>
    <a href="{{ route('public.index') }}" class="btn btn-primary-ticknow">Jelajahi Film</a>
</div>
@endforelse

<div class="mt-3 d-flex justify-content-center">
    {{ $bookings->links() }}
</div>
@endsection
