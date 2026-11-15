@extends('layouts.public')
@section('title', 'm.food - Snacks & Drinks')

@section('styles')
<style>
    .food-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s;
        height: 100%;
        background: #fff;
        box-shadow: var(--shadow-sm);
    }
    .food-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }
    .food-img-wrap {
        aspect-ratio: 1/1;
        overflow: hidden;
    }
    .food-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .category-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 8px;
        background: rgba(13,148,136,0.1);
        color: var(--primary);
        text-transform: uppercase;
    }
    .cart-summary {
        position: sticky;
        top: 100px;
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: var(--shadow-md);
    }
    .qty-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid #e2e8f0;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .qty-btn:hover {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }
</style>
@endsection

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1"><i class="fas fa-hamburger me-2" style="color:var(--primary)"></i>m.food</h2>
    <p class="text-muted">Pesan camilan favorit Anda sebelum menonton!</p>
</div>

{{-- Category Filter --}}
<div class="d-flex gap-2 mb-4 overflow-x-auto pb-2">
    <a href="{{ route('public.mfood.index', ['category' => 'all']) }}" 
       class="btn {{ $category == 'all' ? 'btn-primary-ticknow' : 'btn-outline-ticknow' }} rounded-pill px-4">Semua</a>
    <a href="{{ route('public.mfood.index', ['category' => 'snack']) }}" 
       class="btn {{ $category == 'snack' ? 'btn-primary-ticknow' : 'btn-outline-ticknow' }} rounded-pill px-4">Snack</a>
    <a href="{{ route('public.mfood.index', ['category' => 'drink']) }}" 
       class="btn {{ $category == 'drink' ? 'btn-primary-ticknow' : 'btn-outline-ticknow' }} rounded-pill px-4">Minuman</a>
    <a href="{{ route('public.mfood.index', ['category' => 'combo']) }}" 
       class="btn {{ $category == 'combo' ? 'btn-primary-ticknow' : 'btn-outline-ticknow' }} rounded-pill px-4">Paket Combo</a>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="row g-3">
            @foreach($foods as $food)
            <div class="col-6 col-lg-4">
                <div class="food-card">
                    <div class="food-img-wrap">
                        <img src="{{ $food->image_url }}" alt="{{ $food->name }}">
                    </div>
                    <div class="p-3">
                        <span class="category-pill">{{ $food->category }}</span>
                        <h6 class="fw-bold mb-1">{{ $food->name }}</h6>
                        <p class="small text-muted mb-2 text-truncate">{{ $food->description }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold" style="color:var(--primary)">Rp {{ number_format($food->price, 0, ',', '.') }}</span>
                            <button class="btn btn-sm btn-primary-ticknow rounded-circle add-to-cart" 
                                    data-id="{{ $food->id }}" 
                                    data-name="{{ $food->name }}" 
                                    data-price="{{ $food->price }}">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="col-md-4">
        <div class="cart-summary">
            <h5 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2"></i>Pesanan Anda</h5>
            
            <form action="{{ route('public.mfood.order') }}" method="POST" id="foodOrderForm">
                @csrf
                <div class="mb-4">
                    <label class="form-label small fw-bold">Pilih Lokasi Bioskop</label>
                    <select name="cinema_id" class="form-select rounded-3" required>
                        <option value="">-- Pilih Bioskop --</option>
                        @foreach($cinemas as $cinema)
                            <option value="{{ $cinema->id }}">{{ $cinema->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="cart-items-container" class="mb-4">
                    <div class="text-center py-4 text-muted small" id="empty-cart-msg">
                        <i class="fas fa-shopping-basket fa-3x mb-3 opacity-20"></i><br>
                        Keranjang masih kosong
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total Pembayaran</span>
                    <span class="fw-bold text-primary h5 mb-0" id="cart-total">Rp 0</span>
                </div>

                <button type="submit" class="btn btn-primary-ticknow w-100 py-3 rounded-3 fw-bold" id="orderBtn" disabled>
                    Konfirmasi Pesanan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let cart = {};

    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const price = parseInt(this.dataset.price);

            if (cart[id]) {
                cart[id].qty++;
            } else {
                cart[id] = { name, price, qty: 1 };
            }
            renderCart();
        });
    });

    function renderCart() {
        const container = document.getElementById('cart-items-container');
        const emptyMsg = document.getElementById('empty-cart-msg');
        const totalEl = document.getElementById('cart-total');
        const orderBtn = document.getElementById('orderBtn');
        
        container.innerHTML = '';
        let total = 0;
        let count = 0;

        for (const id in cart) {
            count++;
            const item = cart[id];
            total += item.price * item.qty;

            const div = document.createElement('div');
            div.className = 'd-flex justify-content-between align-items-center mb-3';
            div.innerHTML = `
                <div>
                    <div class="fw-semibold small">${item.name}</div>
                    <div class="text-muted small">Rp ${item.price.toLocaleString('id-ID')}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="qty-btn" onclick="updateQty(${id}, -1)"><i class="fas fa-minus small"></i></button>
                    <span class="fw-bold">${item.qty}</span>
                    <button type="button" class="qty-btn" onclick="updateQty(${id}, 1)"><i class="fas fa-plus small"></i></button>
                    <input type="hidden" name="items[${id}][id]" value="${id}">
                    <input type="hidden" name="items[${id}][qty]" value="${item.qty}">
                </div>
            `;
            container.appendChild(div);
        }

        if (count > 0) {
            emptyMsg.style.display = 'none';
            orderBtn.disabled = false;
        } else {
            container.appendChild(emptyMsg);
            emptyMsg.style.display = 'block';
            orderBtn.disabled = true;
        }

        totalEl.innerText = 'Rp ' + total.toLocaleString('id-ID');
    }

    function updateQty(id, delta) {
        if (cart[id]) {
            cart[id].qty += delta;
            if (cart[id].qty <= 0) {
                delete cart[id];
            }
            renderCart();
        }
    }
</script>
@endsection
