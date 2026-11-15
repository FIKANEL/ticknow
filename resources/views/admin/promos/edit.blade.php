@extends('layouts.admin')
@section('title', 'Edit Promo')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('admin.promos') }}" class="btn btn-outline-secondary rounded-pill me-3"><i class="fas fa-arrow-left"></i></a>
    <h1 class="h3 fw-bold mb-0"><i class="fas fa-edit me-2"></i>Edit Promo</h1>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('admin.promos.update', $promo->id) }}" method="POST">
            @csrf @method('PUT')
            @include('admin.promos._form', ['promo' => $promo])
            <div class="mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-2"></i>Perbarui Promo</button>
            </div>
        </form>
    </div>
</div>
@endsection
