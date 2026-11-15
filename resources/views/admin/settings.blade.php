@extends('layouts.admin')
@section('title', 'Pengaturan Web')

@section('content')
<h1 class="h3 fw-bold mb-4"><i class="fas fa-cog me-2"></i>Pengaturan Website</h1>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><i class="fas fa-paint-brush me-2"></i>Branding & Tampilan</div>
            <div class="card-body p-4">
                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @php
                        $branding = $settings->whereIn('key', ['app_name', 'contact_email', 'footer_text', 'enable_mfood']);
                        $colors = $settings->whereIn('key', ['primary_color', 'secondary_color', 'accent_color', 'footer_bg_color', 'footer_text_color']);
                        $social = $settings->whereIn('key', ['social_instagram', 'social_twitter', 'social_facebook', 'social_youtube']);
                        $links = $settings->whereIn('key', ['footer_faq_link', 'footer_terms_link']);
                    @endphp

                    <h6 class="fw-bold text-primary mb-3">Branding & General</h6>
                    <div class="row g-3 mb-4">
                        @foreach($branding as $setting)
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">{{ strtoupper(str_replace('_', ' ', $setting->key)) }}</label>
                                @if($setting->type == 'boolean')
                                    <select name="{{ $setting->key }}" class="form-select">
                                        <option value="1" {{ $setting->value == '1' ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ $setting->value == '0' ? 'selected' : '' }}>Non-aktif</option>
                                    </select>
                                @else
                                    <input type="text" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <h6 class="fw-bold text-primary mb-3">Warna Website</h6>
                    <div class="row g-3 mb-4">
                        @foreach($colors as $setting)
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">{{ strtoupper(str_replace('_', ' ', $setting->key)) }}</label>
                                <div class="d-flex gap-2">
                                    <input type="color" name="{{ $setting->key }}" class="form-control form-control-color" value="{{ $setting->value }}" style="width: 50px;">
                                    <input type="text" class="form-control small" value="{{ $setting->value }}" readonly style="font-size: 0.8rem">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <h6 class="fw-bold text-primary mb-3">Link Footer & Sosial Media</h6>
                    <div class="row g-3 mb-4">
                        @foreach($social->merge($links) as $setting)
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">{{ strtoupper(str_replace('_', ' ', $setting->key)) }}</label>
                                <input type="text" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-light border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i>Petunjuk</h5>
                <p class="small text-muted">Halaman ini memungkinkan Anda untuk mengubah tampilan website secara instan tanpa menyentuh kode.</p>
                <ul class="small text-muted ps-3">
                    <li><strong>Primary Color</strong>: Digunakan untuk warna utama, tombol, dan brand.</li>
                    <li><strong>Accent Color</strong>: Digunakan untuk rating dan badge penting.</li>
                    <li><strong>Footer Text</strong>: Teks yang muncul di bagian bawah website.</li>
                </ul>
                <div class="alert alert-info small mb-0">
                    <i class="fas fa-lightbulb me-2"></i>Gunakan kode warna HEX (contoh: #0d9488) untuk hasil terbaik.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
