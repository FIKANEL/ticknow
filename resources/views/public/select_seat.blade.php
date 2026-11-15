@extends('layouts.public')
@section('title', 'Pilih Kursi')

@section('styles')
<style>
    .seat-page-header {
        background: linear-gradient(135deg, #0f172a, #1e293b);
        color: white;
        padding: 24px 0;
    }
    .screen-indicator {
        text-align: center;
        margin-bottom: 30px;
    }
    .screen-indicator .screen {
        width: 60%;
        height: 8px;
        margin: 0 auto 10px;
        background: linear-gradient(90deg, transparent, var(--primary), transparent);
        border-radius: 50%;
    }
    .screen-indicator span {
        font-size: 0.75rem;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    .seat-grid {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        margin-bottom: 30px;
    }
    .seat-row {
        display: flex;
        gap: 6px;
        align-items: center;
    }
    .seat-row .row-label {
        width: 24px;
        text-align: center;
        font-size: 0.75rem;
        font-weight: 700;
        color: #64748b;
    }
    .seat {
        width: 34px;
        height: 34px;
        border-radius: 8px 8px 3px 3px;
        border: 2px solid #cbd5e1;
        background: #f1f5f9;
        cursor: pointer;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.55rem;
        font-weight: 600;
        color: #94a3b8;
    }
    .seat:hover:not(.booked):not(.selected) {
        border-color: var(--primary);
        background: rgba(13,148,136,0.1);
        color: var(--primary);
    }
    .seat.selected {
        background: var(--primary);
        border-color: var(--primary);
        color: white;
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(13,148,136,0.4);
    }
    .seat.booked {
        background: #e2e8f0;
        border-color: #e2e8f0;
        cursor: not-allowed;
        color: #cbd5e1;
    }
    .seat-legend {
        display: flex;
        justify-content: center;
        gap: 24px;
        margin-bottom: 30px;
    }
    .seat-legend .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        color: #64748b;
    }
    .legend-box {
        width: 24px;
        height: 24px;
        border-radius: 6px 6px 2px 2px;
    }
    .legend-available { background: #f1f5f9; border: 2px solid #cbd5e1; }
    .legend-selected { background: var(--primary); border: 2px solid var(--primary); }
    .legend-booked { background: #e2e8f0; border: 2px solid #e2e8f0; }

    .order-summary {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
        position: sticky;
        top: 90px;
    }

    @media (max-width: 768px) {
        .seat { width: 28px; height: 28px; font-size: 0.45rem; }
        .seat-row { gap: 4px; }
    }
</style>
@endsection

@section('hero')
<div class="seat-page-header">
    <div class="container">
        <nav class="mb-2">
            <a href="{{ route('public.index') }}" class="text-white text-decoration-none opacity-75 small">Beranda</a>
            <span class="text-white opacity-50 mx-2">/</span>
            <a href="{{ route('public.movie.detail', $showtime->movie->id) }}" class="text-white text-decoration-none opacity-75 small">{{ $showtime->movie->title }}</a>
            <span class="text-white opacity-50 mx-2">/</span>
            <span class="text-white small">Pilih Kursi</span>
        </nav>
        <h4 class="fw-bold mb-1">{{ $showtime->movie->title }}</h4>
        <p class="opacity-75 mb-0 small">
            <i class="fas fa-building me-1"></i>{{ $showtime->studio->cinema->name }} — {{ $showtime->studio->name }}
            &nbsp;|&nbsp;
            <i class="far fa-calendar me-1"></i>{{ $showtime->show_date->format('d M Y') }}
            &nbsp;|&nbsp;
            <i class="far fa-clock me-1"></i>{{ \Carbon\Carbon::parse($showtime->show_time)->format('H:i') }}
        </p>
    </div>
</div>
@endsection

@section('content')
<div class="row g-4">
    {{-- SEAT MAP --}}
    <div class="col-lg-8">
        <div class="bg-white rounded-4 p-4">
            <div class="screen-indicator">
                <div class="screen"></div>
                <span>Layar</span>
            </div>

            <div class="seat-grid" id="seatGrid">
                @php $rows = $showtime->studio->rows; $cols = $showtime->studio->cols; @endphp
                @for($r = 0; $r < $rows; $r++)
                <div class="seat-row">
                    <span class="row-label">{{ chr(65 + $r) }}</span>
                    @for($c = 1; $c <= $cols; $c++)
                        @php $label = chr(65 + $r) . $c; @endphp
                        <div class="seat {{ in_array($label, $bookedSeats) ? 'booked' : '' }}"
                             data-seat="{{ $label }}"
                             title="{{ $label }}"
                             onclick="toggleSeat(this)">
                            {{ $c }}
                        </div>
                    @endfor
                    <span class="row-label">{{ chr(65 + $r) }}</span>
                </div>
                @endfor
            </div>

            <div class="seat-legend">
                <div class="legend-item"><div class="legend-box legend-available"></div> Tersedia</div>
                <div class="legend-item"><div class="legend-box legend-selected"></div> Dipilih</div>
                <div class="legend-item"><div class="legend-box legend-booked"></div> Terisi</div>
            </div>
        </div>
    </div>

    {{-- ORDER SUMMARY --}}
    <div class="col-lg-4">
        <div class="order-summary">
            <h5 class="fw-bold mb-3"><i class="fas fa-receipt me-2"></i>Ringkasan Pesanan</h5>
            
            <div class="mb-3">
                <div class="small text-muted mb-1">Film</div>
                <div class="fw-bold">{{ $showtime->movie->title }}</div>
            </div>
            <div class="mb-3">
                <div class="small text-muted mb-1">Bioskop</div>
                <div class="fw-semibold small">{{ $showtime->studio->cinema->name }}</div>
            </div>
            <div class="mb-3 d-flex gap-4">
                <div>
                    <div class="small text-muted mb-1">Tanggal</div>
                    <div class="fw-semibold small">{{ $showtime->show_date->format('d M Y') }}</div>
                </div>
                <div>
                    <div class="small text-muted mb-1">Jam</div>
                    <div class="fw-semibold small">{{ \Carbon\Carbon::parse($showtime->show_time)->format('H:i') }}</div>
                </div>
            </div>
            
            <hr>
            
            <div class="mb-3">
                <div class="small text-muted mb-1">Kursi Dipilih</div>
                <div id="selectedSeatsDisplay" class="fw-bold" style="color:var(--primary)">Belum ada kursi dipilih</div>
            </div>
            <div class="mb-3">
                <div class="small text-muted mb-1">Harga per Tiket</div>
                <div class="fw-semibold">Rp {{ number_format($showtime->price, 0, ',', '.') }}</div>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between mb-3">
                <span class="fw-bold">Total</span>
                <span class="fw-bold" id="totalPrice" style="font-size:1.2rem; color:var(--primary)">Rp 0</span>
            </div>

            <form action="{{ route('public.booking.process') }}" method="POST" id="bookingForm">
                @csrf
                <input type="hidden" name="showtime_id" value="{{ $showtime->id }}">
                <input type="hidden" name="payment_method" value="transfer">
                <div id="seatInputs"></div>
                
                <div class="mb-3">
                    <label class="small text-muted mb-1">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select form-select-sm">
                        <option value="transfer">Transfer Bank</option>
                        <option value="ewallet">E-Wallet (OVO/GoPay/Dana)</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary-ticknow w-100 py-2" id="btnBook" disabled>
                    <i class="fas fa-ticket-alt me-2"></i>Pesan Sekarang
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let selectedSeats = [];
    const price = {{ $showtime->price }};
    const maxSeats = 6;

    function toggleSeat(el) {
        if (el.classList.contains('booked')) return;
        
        const seat = el.dataset.seat;
        
        if (el.classList.contains('selected')) {
            el.classList.remove('selected');
            selectedSeats = selectedSeats.filter(s => s !== seat);
        } else {
            if (selectedSeats.length >= maxSeats) {
                Swal.fire({ icon: 'warning', title: 'Maksimal ' + maxSeats + ' kursi', timer: 2000, showConfirmButton: false });
                return;
            }
            el.classList.add('selected');
            selectedSeats.push(seat);
        }
        
        updateSummary();
    }

    function updateSummary() {
        const display = document.getElementById('selectedSeatsDisplay');
        const totalEl = document.getElementById('totalPrice');
        const btnBook = document.getElementById('btnBook');
        const seatInputs = document.getElementById('seatInputs');

        if (selectedSeats.length === 0) {
            display.textContent = 'Belum ada kursi dipilih';
            totalEl.textContent = 'Rp 0';
            btnBook.disabled = true;
        } else {
            selectedSeats.sort();
            display.textContent = selectedSeats.join(', ');
            totalEl.textContent = 'Rp ' + (selectedSeats.length * price).toLocaleString('id-ID');
            btnBook.disabled = false;
        }

        // Update hidden inputs
        seatInputs.innerHTML = '';
        selectedSeats.forEach(s => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'seats[]';
            input.value = s;
            seatInputs.appendChild(input);
        });
    }

    document.getElementById('bookingForm').addEventListener('submit', function(e) {
        if (selectedSeats.length === 0) {
            e.preventDefault();
            Swal.fire({ icon: 'warning', title: 'Pilih kursi terlebih dahulu', showConfirmButton: true });
        }
    });
</script>
@endsection
