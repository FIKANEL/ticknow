@extends('layouts.admin')
@section('title', 'Edit Menu m.food')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-edit me-2"></i>Edit Menu: {{ $food->name }}</h1>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.foods.update', $food->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $food->name) }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Kategori <span class="text-danger">*</span></label>
                            <select name="category" class="form-select" required>
                                @foreach(['snack' => 'Snack', 'drink' => 'Minuman', 'combo' => 'Paket Combo', 'other' => 'Lainnya'] as $k => $v)
                                    <option value="{{ $k }}" {{ $food->category == $k ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', $food->price) }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $food->description) }}</textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3 text-center">
                        <label class="form-label fw-bold small d-block text-start">Foto Menu</label>
                        <img src="{{ $food->image_url }}" alt="{{ $food->name }}" class="img-fluid rounded-3 mb-2" style="max-height: 200px;">
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="small text-muted mt-1 text-start">Kosongkan jika tidak diubah</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Status Stok</label>
                        <select name="is_available" class="form-select">
                            <option value="1" {{ $food->is_available ? 'selected' : '' }}>Tersedia</option>
                            <option value="0" {{ !$food->is_available ? 'selected' : '' }}>Habis</option>
                        </select>
                    </div>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.foods') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
