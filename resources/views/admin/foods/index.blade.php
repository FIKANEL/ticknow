@extends('layouts.admin')
@section('title', 'Daftar Menu m.food')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0"><i class="fas fa-hamburger me-2"></i>Menu m.food</h1>
    <a href="{{ route('admin.foods.create') }}" class="btn btn-primary rounded-pill px-4">
        <i class="fas fa-plus me-2"></i>Tambah Menu
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background:#f8fafc">
                    <tr>
                        <th class="px-3">#</th>
                        <th>Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($foods as $food)
                    <tr>
                        <td class="px-3">{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ $food->image_url }}" alt="{{ $food->name }}" 
                                 style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                        </td>
                        <td class="fw-semibold small">{{ $food->name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ ucfirst($food->category) }}</span></td>
                        <td class="fw-bold small">Rp {{ number_format($food->price, 0, ',', '.') }}</td>
                        <td>
                            @if($food->is_available)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.foods.edit', $food->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.foods.delete', $food->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus menu ini?')">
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
<div class="mt-3 d-flex justify-content-center">{{ $foods->links() }}</div>
@endsection
