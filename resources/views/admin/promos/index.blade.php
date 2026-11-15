@extends('layouts.admin')
@section('title', 'Kelola Promo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="fas fa-gift me-2"></i>Kelola Promo</h1>
    <a href="{{ route('admin.promos.create') }}" class="btn btn-primary rounded-pill px-4">
        <i class="fas fa-plus me-2"></i>Tambah Promo
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#f8fafc">
                    <tr>
                        <th class="px-3">#</th>
                        <th>Preview</th>
                        <th>Judul</th>
                        <th>Badge</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Urutan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($promos as $promo)
                    <tr>
                        <td class="px-3">{{ $loop->iteration + ($promos->currentPage() - 1) * $promos->perPage() }}</td>
                        <td>
                            <div class="rounded-3 p-2 text-white text-center" style="background: linear-gradient(135deg, {{ $promo->gradient_from }}, {{ $promo->gradient_to }}); width: 60px; height: 40px; display:flex; align-items:center; justify-content:center;">
                                <i class="{{ $promo->icon }}"></i>
                            </div>
                        </td>
                        <td class="fw-semibold small">{{ $promo->title }}</td>
                        <td>
                            <span class="badge" style="background:{{ $promo->badge_color }}; color:#fff;">{{ $promo->badge_text }}</span>
                        </td>
                        <td class="small">
                            {{ $promo->start_date->format('d M') }} - {{ $promo->end_date->format('d M Y') }}
                        </td>
                        <td>
                            @if($promo->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="small">{{ $promo->sort_order }}</td>
                        <td>
                            <a href="{{ route('admin.promos.edit', $promo->id) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.promos.delete', $promo->id) }}" method="POST" class="d-inline"
                                  onsubmit="event.preventDefault(); Swal.fire({title:'Hapus Promo?',icon:'warning',showCancelButton:true,confirmButtonColor:'#d33',confirmButtonText:'Ya'}).then(r=>{if(r.isConfirmed)this.submit()})">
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
<div class="mt-3 d-flex justify-content-center">{{ $promos->links() }}</div>
@endsection
