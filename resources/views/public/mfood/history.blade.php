@extends('layouts.public')
@section('title', 'Riwayat m.food')

@section('content')
<h2 class="fw-bold mb-4"><i class="fas fa-history me-2" style="color:var(--primary)"></i>Riwayat m.food</h2>

@forelse($orders as $order)
<div class="card border-0 shadow-sm mb-3 rounded-4 overflow-hidden">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-2 text-center text-md-start mb-3 mb-md-0">
                <div class="bg-light rounded-4 d-flex align-items-center justify-content-center" style="width:80px;height:80px;margin:0 auto">
                    <i class="fas fa-hamburger fa-2x" style="color:var(--primary)"></i>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0 text-center text-md-start">
                <h6 class="fw-bold mb-1">{{ $order->cinema->name }}</h6>
                <div class="small text-muted">{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                <div class="small fw-semibold mt-1">Order: {{ $order->order_code }}</div>
            </div>
            <div class="col-md-3 mb-3 mb-md-0 text-center">
                <div class="small text-muted">Total Pembayaran</div>
                <div class="fw-bold text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                <div class="small text-muted mt-1">{{ $order->items->sum('quantity') }} Item</div>
            </div>
            <div class="col-md-3 text-center text-md-end">
                <a href="{{ route('public.mfood.receipt', $order->id) }}" class="btn btn-outline-ticknow rounded-pill px-4">
                    <i class="fas fa-receipt me-2"></i>Lihat Struk
                </a>
            </div>
        </div>
    </div>
</div>
@empty
<div class="text-center py-5">
    <i class="fas fa-shopping-basket fa-4x mb-3 opacity-25"></i>
    <p class="text-muted">Belum ada riwayat pemesanan m.food.</p>
    <a href="{{ route('public.mfood.index') }}" class="btn btn-primary-ticknow rounded-pill px-4">Pesan Sekarang</a>
</div>
@endforelse

<div class="d-flex justify-content-center mt-4">
    {{ $orders->links() }}
</div>
@endsection
