@php $p = $promo ?? null; @endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-semibold">Judul Promo <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $p->title ?? '') }}" required placeholder="Diskon 50% Tiket Premiere">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Teks Badge <span class="text-danger">*</span></label>
        <input type="text" name="badge_text" class="form-control" value="{{ old('badge_text', $p->badge_text ?? 'PROMO') }}" required placeholder="PROMO SPESIAL">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
        <textarea name="description" class="form-control" rows="3" required placeholder="Nikmati pengalaman nonton eksklusif...">{{ old('description', $p->description ?? '') }}</textarea>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Ikon FontAwesome <span class="text-danger">*</span></label>
        <input type="text" name="icon" class="form-control" value="{{ old('icon', $p->icon ?? 'fas fa-gift') }}" required placeholder="fas fa-gift">
        <small class="text-muted">Contoh: fas fa-ticket-alt, fas fa-star, fas fa-users</small>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $p ? $p->start_date->format('Y-m-d') : '') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Tanggal Berakhir <span class="text-danger">*</span></label>
        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $p ? $p->end_date->format('Y-m-d') : '') }}" required>
    </div>
</div>

<hr class="my-4">
<h6 class="fw-bold mb-3"><i class="fas fa-palette me-2"></i>Pengaturan Warna</h6>

<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-semibold">Warna Badge</label>
        <div class="d-flex align-items-center gap-2">
            <input type="color" name="badge_color" class="form-control form-control-color" value="{{ old('badge_color', $p->badge_color ?? '#f59e0b') }}" style="width:50px;">
            <input type="text" class="form-control form-control-sm" value="{{ old('badge_color', $p->badge_color ?? '#f59e0b') }}" readonly style="width:90px; font-size:0.8rem;">
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Gradient Mulai</label>
        <div class="d-flex align-items-center gap-2">
            <input type="color" name="gradient_from" class="form-control form-control-color" value="{{ old('gradient_from', $p->gradient_from ?? '#0d9488') }}" style="width:50px;">
            <input type="text" class="form-control form-control-sm" value="{{ old('gradient_from', $p->gradient_from ?? '#0d9488') }}" readonly style="width:90px; font-size:0.8rem;">
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Gradient Akhir</label>
        <div class="d-flex align-items-center gap-2">
            <input type="color" name="gradient_to" class="form-control form-control-color" value="{{ old('gradient_to', $p->gradient_to ?? '#134e4a') }}" style="width:50px;">
            <input type="text" class="form-control form-control-sm" value="{{ old('gradient_to', $p->gradient_to ?? '#134e4a') }}" readonly style="width:90px; font-size:0.8rem;">
        </div>
    </div>
</div>

{{-- Live Preview --}}
<div class="mt-4">
    <label class="form-label fw-semibold"><i class="fas fa-eye me-1"></i>Preview</label>
    <div id="promoPreview" class="p-4 rounded-4 position-relative overflow-hidden text-white" style="background: linear-gradient(135deg, {{ $p->gradient_from ?? '#0d9488' }}, {{ $p->gradient_to ?? '#134e4a' }}); min-height:120px;">
        <div style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,0.08);"></div>
        <span class="badge fw-bold mb-2" id="previewBadge" style="background:{{ $p->badge_color ?? '#f59e0b' }};">{{ $p->badge_text ?? 'PROMO' }}</span>
        <h5 class="fw-bold mb-1" id="previewTitle">{{ $p->title ?? 'Judul Promo' }}</h5>
        <p class="small opacity-75 mb-0" id="previewDesc">{{ $p->description ?? 'Deskripsi promo akan tampil di sini...' }}</p>
    </div>
</div>

<hr class="my-4">
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-semibold">Urutan Tampil</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $p->sort_order ?? 0) }}" min="0">
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch">
            <input type="checkbox" class="form-check-input" id="is_active" name="is_active" {{ old('is_active', $p->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="is_active">Aktifkan Promo</label>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Live preview updates
    const preview = document.getElementById('promoPreview');
    const previewBadge = document.getElementById('previewBadge');
    const previewTitle = document.getElementById('previewTitle');
    const previewDesc = document.getElementById('previewDesc');

    document.querySelector('[name="title"]').addEventListener('input', e => previewTitle.textContent = e.target.value || 'Judul Promo');
    document.querySelector('[name="description"]').addEventListener('input', e => previewDesc.textContent = e.target.value || 'Deskripsi promo...');
    document.querySelector('[name="badge_text"]').addEventListener('input', e => previewBadge.textContent = e.target.value || 'PROMO');

    document.querySelector('[name="badge_color"]').addEventListener('input', e => {
        previewBadge.style.background = e.target.value;
        e.target.nextElementSibling.value = e.target.value;
    });
    document.querySelector('[name="gradient_from"]').addEventListener('input', e => {
        updateGradient();
        e.target.nextElementSibling.value = e.target.value;
    });
    document.querySelector('[name="gradient_to"]').addEventListener('input', e => {
        updateGradient();
        e.target.nextElementSibling.value = e.target.value;
    });

    function updateGradient() {
        const from = document.querySelector('[name="gradient_from"]').value;
        const to = document.querySelector('[name="gradient_to"]').value;
        preview.style.background = `linear-gradient(135deg, ${from}, ${to})`;
    }
</script>
@endsection
