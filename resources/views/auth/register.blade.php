@extends('layouts.public')
@section('title', 'Buat Akun')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="bg-white rounded-4 p-4 p-md-5" style="box-shadow: var(--shadow-md);">
            <div class="text-center mb-4">
                <h3 class="fw-bold"><i class="fas fa-film me-2" style="color:var(--primary)"></i>TICKNOW</h3>
                <p class="text-muted small">Buat akun baru untuk memesan tiket</p>
            </div>

            <form method="POST" action="{{ route('register.process') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" placeholder="Nama lengkap" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" placeholder="nama@email.com" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">No. Telepon</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                           value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Minimal 6 karakter" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" 
                           placeholder="Ulangi password" required>
                </div>
                <button type="submit" class="btn btn-primary-ticknow w-100 py-2">
                    <i class="fas fa-user-plus me-2"></i>Buat Akun
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted">Sudah punya akun? 
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:var(--primary)">Masuk</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
