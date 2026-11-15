@extends('layouts.public')
@section('title', 'E-Ticket')

@section('styles')
<style>
    .ticket-container {
        max-width: 500px;
        margin: 0 auto;
    }
    .e-ticket {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    .ticket-header {
        background: linear-gradient(135deg, #0d9488, #14b8a6);
        color: white;
        padding: 24px;
        text-align: center;
    }
    .ticket-header h3 {
        font-weight: 800;
        margin-bottom: 4px;
    }
    .ticket-body {
        padding: 24px;
    }
    .ticket-movie {
        text-align: center;
        margin-bottom: 20px;
    }
    .ticket-movie h4 {
        font-weight: 700;
        margin-bottom: 4px;
    }
    .ticket-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    .ticket-info-item .label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #94a3b8;
        font-weight: 600;
        margin-bottom: 2px;
    }
    .ticket-info-item .value {
        font-weight: 600;
        color: #1e293b;
    }
    .ticket-divider {
        border: none;
        border-top: 2px dashed #e2e8f0;
        margin: 20px -24px;
    }
    .ticket-qr {
        text-align: center;
        padding: 16px;
    }
    .ticket-qr .booking-code {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--primary);
        letter-spacing: 2px;
        margin-bottom: 12px;
    }
    .qr-placeholder {
        width: 160px;
        height: 160px;
        margin: 0 auto;
        background: #f1f5f9;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #e2e8f0;
    }
    .status-badge {
        padding: 4px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-block;
    }
    .status-confirmed { background: #dcfce7; color: #166534; }
    .status-pending { background: #fef9c3; color: #854d0e; }
    .status-cancelled { background: #fecaca; color: #991b1b; }
</style>
@endsection

@section('content')
<div class="ticket-container">
    <div class="text-center mb-4">
        <i class="fas fa-check-circle fa-3x" style="color: var(--primary)"></i>
        <h4 class="fw-bold mt-2">Pemesanan Berhasil!</h4>
        <p class="text-muted">Berikut adalah e-ticket Anda</p>
    </div>

    <div class="e-ticket">
        <div class="ticket-header">
            <h3><i class="fas fa-film me-2"></i>TICKNOW</h3>
            <small>Cinema 21 — E-Ticket</small>
        </div>

        <div class="ticket-body">
            <div class="ticket-movie">
                <h4>{{ $booking->showtime->movie->title }}</h4>
                <span class="text-muted small">{{ $booking->showtime->movie->genre }} | {{ $booking->showtime->movie->format }}</span>
            </div>

            <div class="ticket-info-grid">
                <div class="ticket-info-item">
                    <div class="label">Bioskop</div>
                    <div class="value">{{ $booking->showtime->studio->cinema->name }}</div>
                </div>
                <div class="ticket-info-item">
                    <div class="label">Studio</div>
                    <div class="value">{{ $booking->showtime->studio->name }}</div>
                </div>
                <div class="ticket-info-item">
                    <div class="label">Tanggal</div>
                    <div class="value">{{ $booking->showtime->show_date->format('d M Y') }}</div>
                </div>
                <div class="ticket-info-item">
                    <div class="label">Jam</div>
                    <div class="value">{{ \Carbon\Carbon::parse($booking->showtime->show_time)->format('H:i') }} WIB</div>
                </div>
                <div class="ticket-info-item">
                    <div class="label">Kursi</div>
                    <div class="value" style="color:var(--primary)">{{ implode(', ', $booking->seats) }}</div>
                </div>
                <div class="ticket-info-item">
                    <div class="label">Jumlah</div>
                    <div class="value">{{ $booking->seat_count }} tiket</div>
                </div>
            </div>

            <div class="ticket-info-grid">
                <div class="ticket-info-item">
                    <div class="label">Nama</div>
                    <div class="value">{{ $booking->user->name }}</div>
                </div>
                <div class="ticket-info-item">
                    <div class="label">Pembayaran</div>
                    <div class="value">{{ ucfirst($booking->payment_method) }}</div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background:#f0fdfa">
                <span class="fw-bold">Total Pembayaran</span>
                <span class="fw-bold" style="font-size:1.2rem; color:var(--primary)">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>

            <hr class="ticket-divider">

            <div class="ticket-qr">
                <div class="mb-2">
                    <span class="status-badge status-{{ $booking->status }}">
                        {{ strtoupper($booking->status) }}
                    </span>
                </div>
                <div class="booking-code">{{ $booking->booking_code }}</div>
                <div class="qr-code-wrap">
                    {!! QrCode::size(160)->generate($booking->booking_code) !!}
                </div>
                <p class="small text-muted mt-3 mb-0">Tunjukkan QR Code ini saat memasuki studio</p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4 d-flex gap-2 justify-content-center">
        <a href="{{ route('public.history') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-history me-2"></i>Riwayat
        </a>
        <a href="{{ route('public.ticket.download', $booking->id) }}" class="btn btn-success rounded-pill px-4">
            <i class="fas fa-download me-2"></i>Download PDF
        </a>
        <a href="{{ route('public.index') }}" class="btn btn-primary-ticknow rounded-pill px-4">
            <i class="fas fa-home me-2"></i>Beranda
        </a>
    </div>
</div>
@endsection
