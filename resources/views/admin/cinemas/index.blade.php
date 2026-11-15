@extends('layouts.admin')
@section('title', 'Manajemen Bioskop')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-building me-2"></i>Manajemen Bioskop</h1>

<div class="row g-4">
    {{-- Add Cinema Form --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><i class="fas fa-plus me-2"></i>Tambah Bioskop</div>
            <div class="card-body">
                <form action="{{ route('admin.cinemas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Bioskop</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. TUNJUNGAN PLAZA XXI" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kota</label>
                        <select name="city_id" class="form-select" required>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <input type="text" name="address" class="form-control" placeholder="Alamat lengkap">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-2"></i>Simpan</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Cinema List --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-list me-2"></i>Daftar Bioskop ({{ $cinemas->total() }})</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background:#f8fafc">
                            <tr>
                                <th class="px-3">#</th>
                                <th>Nama</th>
                                <th>Kota</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cinemas as $cinema)
                            <tr>
                                <td class="px-3">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $cinema->name }}</td>
                                <td><span class="badge bg-info">{{ $cinema->city->name }}</span></td>
                                <td class="small">{{ $cinema->address ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('admin.cinemas.delete', $cinema->id) }}" method="POST" class="d-inline"
                                          onsubmit="event.preventDefault(); Swal.fire({title:'Hapus Bioskop?',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Ya'}).then(r=>{if(r.isConfirmed)this.submit()})">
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
        <div class="mt-3 d-flex justify-content-center">{{ $cinemas->links() }}</div>
    </div>
</div>
@endsection
