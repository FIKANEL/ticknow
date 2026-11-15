@extends('layouts.public')
@section('title', 'Masuk')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="bg-white rounded-4 p-4 p-md-5" style="box-shadow: var(--shadow-md);">
            <div class="text-center mb-4">
                <h3 class="fw-bold"><i class="fas fa-film me-2" style="color:var(--primary)"></i>TICKNOW</h3>
                <p class="text-muted small">Masuk ke akun Anda</p>
            </div>

            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                           placeholder="Masukkan password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-primary-ticknow w-100 py-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                </button>
            </form>

            <div class="text-center mt-4">
                <p class="small text-muted">Belum punya akun? 
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color:var(--primary)">Daftar Sekarang</a>
                </p>
            </div>

            <hr>
            <div class="text-center">
                <p class="small text-muted mb-1">Demo Account:</p>
                <code class="small">admin@ticknow.com / admin123</code><br>
                <code class="small">fikkan@unesa.ac.id / password</code>
            </div>
        </div>
    </div>
</div>
@endsection
