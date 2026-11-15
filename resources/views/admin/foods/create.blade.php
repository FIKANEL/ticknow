@extends('layouts.admin')
@section('title', 'Tambah Menu m.food')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-plus-circle me-2"></i>Tambah Menu m.food</h1>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.foods.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Popcorn Caramel Large" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Kategori <span class="text-danger">*</span></label>
                            <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="snack">Snack</option>
                                <option value="drink">Minuman</option>
                                <option value="combo">Paket Combo</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Deskripsi menu camilan...">{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Foto Menu</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="small text-muted mt-1">Format: JPG, PNG. Max 2MB.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status Stok</label>
                        <select name="is_available" class="form-select">
                            <option value="1">Tersedia</option>
                            <option value="0">Habis</option>
                        </select>
                    </div>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.foods') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-2"></i>Simpan Menu</button>
            </div>
        </form>
    </div>
</div>
@endsection
