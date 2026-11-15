@extends('layouts.admin')
@section('title', 'Jadwal Tayang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="fas fa-calendar-alt me-2"></i>Jadwal Tayang</h1>
    <a href="{{ route('admin.showtimes.create') }}" class="btn btn-primary rounded-pill px-4">
        <i class="fas fa-plus me-2"></i>Tambah Jadwal
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#f8fafc">
                    <tr>
                        <th class="px-3">#</th>
                        <th>Film</th>
                        <th>Bioskop</th>
                        <th>Studio</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($showtimes as $st)
                    <tr>
                        <td class="px-3">{{ $loop->iteration }}</td>
                        <td class="fw-semibold small">{{ $st->movie->title }}</td>
                        <td class="small">{{ $st->studio->cinema->name }}</td>
                        <td class="small">{{ $st->studio->name }} ({{ ucfirst($st->studio->type) }})</td>
                        <td class="small">{{ $st->show_date->format('d M Y') }}</td>
                        <td class="small fw-bold" style="color:var(--admin-primary)">{{ \Carbon\Carbon::parse($st->show_time)->format('H:i') }}</td>
                        <td class="small">Rp {{ number_format($st->price, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('admin.showtimes.delete', $st->id) }}" method="POST" class="d-inline"
                                  onsubmit="event.preventDefault(); Swal.fire({title:'Hapus Jadwal?',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Ya'}).then(r=>{if(r.isConfirmed)this.submit()})">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $showtimes->links() }}</div>
@endsection
