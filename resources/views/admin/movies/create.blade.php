@extends('layouts.admin')
@section('title', 'Tambah Film')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-plus-circle me-2"></i>Tambah Film Baru</h1>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Film <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Genre <span class="text-danger">*</span></label>
                            <input type="text" name="genre" class="form-control @error('genre') is-invalid @enderror" value="{{ old('genre') }}" placeholder="e.g. Horror, Comedy" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Durasi (menit)</label>
                            <input type="number" name="duration" class="form-control" value="{{ old('duration', 120) }}" required min="1">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Rating</label>
                            <select name="rating" class="form-select">
                                <option value="SU" {{ old('rating') == 'SU' ? 'selected' : '' }}>SU (Semua Umur)</option>
                                <option value="R13" {{ old('rating') == 'R13' ? 'selected' : '' }}>R13 (13+)</option>
                                <option value="D17" {{ old('rating') == 'D17' ? 'selected' : '' }}>D17 (17+)</option>
                                <option value="D21" {{ old('rating') == 'D21' ? 'selected' : '' }}>D21 (21+)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sinopsis</label>
                        <textarea name="synopsis" class="form-control" rows="4" placeholder="Ceritakan sinopsis film...">{{ old('synopsis') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">URL Trailer</label>
                        <input type="url" name="trailer_url" class="form-control" value="{{ old('trailer_url') }}" placeholder="https://youtube.com/...">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Poster Film</label>
                        <input type="file" name="poster" class="form-control" accept="image/*">
                        <div class="small text-muted mt-1">Max 2MB. Format: JPG, PNG</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Rilis</label>
                        <input type="date" name="release_date" class="form-control" value="{{ old('release_date') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="now_showing">Sedang Tayang</option>
                            <option value="coming_soon">Segera Tayang</option>
                            <option value="ended">Selesai</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Format</label>
                        <select name="format" class="form-select">
                            <option value="2D">2D</option>
                            <option value="3D">3D</option>
                            <option value="IMAX">IMAX</option>
                        </select>
                    </div>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.movies') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-2"></i>Simpan Film</button>
            </div>
        </form>
    </div>
</div>
@endsection
