@extends('layouts.admin')
@section('title', 'Edit Film')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-edit me-2"></i>Edit Film: {{ $movie->title }}</h1>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.movies.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Film <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $movie->title) }}" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Genre</label>
                            <input type="text" name="genre" class="form-control" value="{{ old('genre', $movie->genre) }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Durasi (menit)</label>
                            <input type="number" name="duration" class="form-control" value="{{ old('duration', $movie->duration) }}" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-semibold">Rating</label>
                            <select name="rating" class="form-select">
                                @foreach(['SU','R13','D17','D21'] as $r)
                                    <option value="{{ $r }}" {{ $movie->rating == $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sinopsis</label>
                        <textarea name="synopsis" class="form-control" rows="4">{{ old('synopsis', $movie->synopsis) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">URL Trailer</label>
                        <input type="url" name="trailer_url" class="form-control" value="{{ old('trailer_url', $movie->trailer_url) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Poster Saat Ini</label>
                        <div class="mb-2">
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" style="width:100%;max-width:200px;border-radius:8px;">
                        </div>
                        <input type="file" name="poster" class="form-control" accept="image/*">
                        <div class="small text-muted mt-1">Kosongkan jika tidak diubah</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Rilis</label>
                        <input type="date" name="release_date" class="form-control" value="{{ old('release_date', $movie->release_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            @foreach(['now_showing' => 'Sedang Tayang', 'coming_soon' => 'Segera Tayang', 'ended' => 'Selesai'] as $k => $v)
                                <option value="{{ $k }}" {{ $movie->status == $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Format</label>
                        <select name="format" class="form-select">
                            @foreach(['2D','3D','IMAX'] as $f)
                                <option value="{{ $f }}" {{ $movie->format == $f ? 'selected' : '' }}>{{ $f }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <hr>
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.movies') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-2"></i>Perbarui Film</button>
            </div>
        </form>
    </div>
</div>
@endsection
