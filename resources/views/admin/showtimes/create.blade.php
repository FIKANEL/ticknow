@extends('layouts.admin')
@section('title', 'Tambah Jadwal')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-plus-circle me-2"></i>Tambah Jadwal Tayang</h1>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.showtimes.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Film <span class="text-danger">*</span></label>
                    <select name="movie_id" class="form-select" required>
                        <option value="">-- Pilih Film --</option>
                        @foreach($movies as $movie)
                            <option value="{{ $movie->id }}">{{ $movie->title }} ({{ $movie->format }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Studio <span class="text-danger">*</span></label>
                    <select name="studio_id" class="form-select" required>
                        <option value="">-- Pilih Studio --</option>
                        @foreach($studios as $studio)
                            <option value="{{ $studio->id }}">{{ $studio->cinema->name }} — {{ $studio->name }} ({{ ucfirst($studio->type) }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="show_date" class="form-control" value="{{ old('show_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Jam <span class="text-danger">*</span></label>
                    <input type="time" name="show_time" class="form-control" value="{{ old('show_time', '12:00') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', 35000) }}" required min="0">
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.showtimes') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-2"></i>Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>
@endsection
