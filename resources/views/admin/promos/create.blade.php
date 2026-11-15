@extends('layouts.admin')
@section('title', 'Tambah Promo')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.promos') }}" class="btn btn-outline-secondary rounded-pill me-3"><i class="fas fa-arrow-left"></i></a>
    <h1 class="h3 fw-bold mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah Promo Baru</h1>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.promos.store') }}" method="POST">
            @csrf
            @include('admin.promos._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-2"></i>Simpan Promo</button>
            </div>
        </form>
    </div>
</div>
@endsection
