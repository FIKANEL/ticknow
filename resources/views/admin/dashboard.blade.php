@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1 class="h3 mb-4 fw-bold"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h1>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Film</div>
                    <div class="stat-value">{{ $totalMovies }}</div>
                </div>
                <div class="stat-icon" style="background:#ecfdf5;color:#10b981"><i class="fas fa-film"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="border-left-color:#0ea5e9">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Bioskop</div>
                    <div class="stat-value">{{ $totalCinemas }}</div>
                </div>
                <div class="stat-icon" style="background:#e0f2fe;color:#0ea5e9"><i class="fas fa-building"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="border-left-color:#f59e0b">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Booking</div>
                    <div class="stat-value">{{ $totalBookings }}</div>
                </div>
                <div class="stat-icon" style="background:#fef3c7;color:#f59e0b"><i class="fas fa-ticket-alt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-card" style="border-left-color:#ec4899">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value" style="font-size:1.2rem">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
                <div class="stat-icon" style="background:#fce7f3;color:#ec4899"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- Revenue & Monthly Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color:#8b5cf6">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Pendapatan Bulan Ini</div>
                    <div class="stat-value" style="font-size:1.2rem;color:#8b5cf6">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
                </div>
                <div class="stat-icon" style="background:#ede9fe;color:#8b5cf6"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="border-left-color:#06b6d4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-label">Total Pelanggan</div>
                    <div class="stat-value" style="color:#06b6d4">{{ $totalCustomers }}</div>
                </div>
                <div class="stat-icon" style="background:#cffafe;color:#06b6d4"><i class="fas fa-users"></i></div>
            </div>
        </div>
    </div>
</div>

{{-- Chart --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-chart-bar me-2"></i>Grafik Booking (7 Hari Terakhir)</span>
            </div>
            <div class="card-body">
                <canvas id="bookingChart" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="fas fa-crown me-2"></i>Film Populer</div>
            <div class="card-body">
                @foreach($popularMovies as $i => $movie)
                <div class="d-flex align-items-center mb-3">
                    <span class="rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold text-white" 
                          style="width:28px;height:28px;font-size:0.75rem;background:var(--admin-primary);">{{ $i + 1 }}</span>
                    <div>
                        <div class="fw-semibold small">{{ $movie->title }}</div>
                        <div class="text-muted" style="font-size:0.7rem">{{ $movie->genre }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Recent Bookings --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-clock me-2"></i>Pesanan Terbaru</span>
        <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#f8fafc">
                    <tr>
                        <th class="px-3">Kode</th>
                        <th>Customer</th>
                        <th>Film</th>
                        <th>Bioskop</th>
                        <th>Kursi</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $booking)
                    <tr>
                        <td class="px-3"><code class="small">{{ $booking->booking_code }}</code></td>
                        <td class="small">{{ $booking->user->name }}</td>
                        <td class="small fw-semibold">{{ $booking->showtime->movie->title }}</td>
                        <td class="small">{{ $booking->showtime->studio->cinema->name }}</td>
                        <td class="small" style="color:var(--admin-primary)">{{ implode(', ', $booking->seats) }}</td>
                        <td class="small fw-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $booking->status == 'confirmed' ? 'bg-success' : ($booking->status == 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');
    const chartData = @json($chartData);
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.map(d => d.date),
            datasets: [
                {
                    label: 'Jumlah Booking',
                    data: chartData.map(d => d.count),
                    backgroundColor: 'rgba(13, 148, 136, 0.7)',
                    borderColor: '#0d9488',
                    borderWidth: 1,
                    borderRadius: 6,
                    yAxisID: 'y',
                },
                {
                    label: 'Pendapatan (Rp)',
                    data: chartData.map(d => d.revenue),
                    type: 'line',
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245,158,11,0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: { type: 'linear', display: true, position: 'left', beginAtZero: true, title: { display: true, text: 'Booking' } },
                y1: { type: 'linear', display: true, position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, 
                      ticks: { callback: v => 'Rp ' + (v/1000) + 'K' }, title: { display: true, text: 'Pendapatan' } }
            }
        }
    });
</script>
@endsection
