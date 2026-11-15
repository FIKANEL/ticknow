@extends('layouts.public')
@section('title', 'Struk m.food')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="bg-white rounded-4 shadow-sm overflow-hidden animate__animated animate__fadeInUp">
            <div class="p-4 text-center text-white" style="background:var(--primary)">
                <i class="fas fa-check-circle fa-3x mb-3"></i>
                <h4 class="fw-bold mb-0">Pesanan Diterima</h4>
                <p class="small opacity-75 mb-0">Silakan tunjukkan struk ini di konter m.food</p>
            </div>
            
            <div class="p-4">
                <div class="text-center mb-4">
                    <div class="text-muted small mb-1">Kode Pengambilan</div>
                    <div class="h2 fw-bold text-dark letter-spacing-2" style="letter-spacing: 4px;">{{ $order->pickup_code }}</div>
                    <div class="text-muted small">Order ID: {{ $order->order_code }}</div>
                </div>

                <div class="bg-light rounded-3 p-3 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Bioskop</span>
                        <span class="fw-bold small">{{ $order->cinema->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Waktu</span>
                        <span class="fw-bold small">{{ $order->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Pemesan</span>
                        <span class="fw-bold small">{{ $order->user->name }}</span>
                    </div>
                </div>

                <h6 class="fw-bold mb-3">Rincian Menu</h6>
                @foreach($order->items as $item)
                <div class="d-flex justify-content-between mb-2 small">
                    <span>{{ $item->quantity }}x {{ $item->food->name }}</span>
                    <span class="fw-semibold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
                @endforeach
                
                <hr class="my-3 border-dashed">
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold">Total Pembayaran</span>
                    <span class="h5 fw-bold mb-0" style="color:var(--primary)">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>

                <div class="text-center">
                    <div class="qr-wrap mb-3">
                         {!! QrCode::size(120)->generate($order->order_code) !!}
                    </div>
                    <p class="small text-muted mb-0">Scan QR Code di konter pengambilan</p>
                </div>
            </div>

            <div class="p-4 bg-light text-center">
                <a href="{{ route('public.index') }}" class="btn btn-primary-ticknow rounded-pill px-4 me-2">Ke Beranda</a>
                <a href="{{ route('public.mfood.index') }}" class="btn btn-outline-ticknow rounded-pill px-4">Pesan Lagi</a>
            </div>
        </div>
    </div>
</div>
@endsection
