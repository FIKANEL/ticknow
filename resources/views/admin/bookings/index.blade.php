@extends('layouts.admin')
@section('title', 'Pesanan Masuk')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-ticket-alt me-2"></i>Pesanan Masuk</h1>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari kode booking / nama..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['pending','confirmed','cancelled','used'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-search me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#f8fafc">
                    <tr>
                        <th class="px-3">Kode</th>
                        <th>Customer</th>
                        <th>Film</th>
                        <th>Bioskop</th>
                        <th>Tanggal</th>
                        <th>Kursi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $b)
                    <tr>
                        <td class="px-3"><code class="small">{{ $b->booking_code }}</code></td>
                        <td class="small">{{ $b->user->name }}</td>
                        <td class="small fw-semibold">{{ $b->showtime->movie->title }}</td>
                        <td class="small">{{ $b->showtime->studio->cinema->name }}</td>
                        <td class="small">{{ $b->showtime->show_date->format('d/m/Y') }} {{ \Carbon\Carbon::parse($b->showtime->show_time)->format('H:i') }}</td>
                        <td class="small fw-bold" style="color:var(--admin-primary)">{{ implode(', ', $b->seats) }}</td>
                        <td class="small fw-bold">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $b->status == 'confirmed' ? 'bg-success' : ($b->status == 'pending' ? 'bg-warning text-dark' : ($b->status == 'used' ? 'bg-info' : 'bg-danger')) }}">
                                {{ ucfirst($b->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="fas fa-cog"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    @foreach(['confirmed','pending','used','cancelled'] as $status)
                                    <li>
                                        <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button class="dropdown-item small {{ $b->status == $status ? 'fw-bold' : '' }}">
                                                {{ ucfirst($status) }}
                                            </button>
                                        </form>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-4 text-muted">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $bookings->links() }}</div>
@endsection
