@extends('layouts.admin')
@section('title', 'Laporan')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-chart-bar me-2"></i>Laporan Penjualan</h1>

{{-- Date Filter --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-filter me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

{{-- Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Total Pendapatan</div>
            <div class="stat-value" style="font-size:1.3rem">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color:#0ea5e9">
            <div class="stat-label">Total Tiket Terjual</div>
            <div class="stat-value">{{ $totalTickets }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color:#f59e0b">
            <div class="stat-label">Total Transaksi</div>
            <div class="stat-value">{{ $bookings->count() }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Revenue by Movie --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-film me-2"></i>Pendapatan per Film</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead style="background:#f8fafc"><tr><th class="px-3">Film</th><th>Tiket</th><th>Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse($revenueByMovie as $title => $data)
                        <tr>
                            <td class="px-3 fw-semibold small">{{ $title }}</td>
                            <td class="small">{{ $data['tickets'] }}</td>
                            <td class="small fw-bold" style="color:var(--admin-primary)">Rp {{ number_format($data['revenue'], 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-3 text-muted">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Revenue by Cinema --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-building me-2"></i>Pendapatan per Bioskop</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead style="background:#f8fafc"><tr><th class="px-3">Bioskop</th><th>Tiket</th><th>Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse($revenueByCinema as $name => $data)
                        <tr>
                            <td class="px-3 fw-semibold small">{{ $name }}</td>
                            <td class="small">{{ $data['tickets'] }}</td>
                            <td class="small fw-bold" style="color:var(--admin-primary)">Rp {{ number_format($data['revenue'], 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-3 text-muted">Tidak ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
