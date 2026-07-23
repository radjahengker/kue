@extends('layouts.app')
@section('title', 'Keranjang Belanja - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Keranjang Belanja</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Keranjang</li>
            </ol>
        </nav>
    </div>

<section class="section-padding">
    <div class="container">
        @if($cartItems->count() > 0)
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cart-items">
                    @foreach($cartItems as $item)
                    <div class="cart-item" id="cart-item-{{ $item->id }}">
                        <div class="cart-item-image">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}">
                        </div>
                        <div class="cart-item-details">
                            <h5><a href="{{ route('products.show', $item->product->slug) }}">{{ $item->product->name }}</a></h5>
                            <span class="cart-item-category">{{ $item->product->category->name ?? 'Umum' }}</span>
                            <div class="cart-item-price">
                                @if($item->product->has_discount)
                                    <span class="text-primary fw-bold">{{ $item->product->display_price }}</span>
                                    <span class="text-muted text-decoration-line-through ms-2">{{ $item->product->original_price }}</span>
                                @else
                                    <span class="text-primary fw-bold">{{ $item->product->display_price }}</span>
                                @endif
                            </div>
                        <div class="cart-item-actions">
                            <div class="qty-control">
                                <button class="qty-btn minus update-cart" data-id="{{ $item->id }}" data-action="decrease">-</button>
                                <input type="number" class="qty-input" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" readonly>
                                <button class="qty-btn plus update-cart" data-id="{{ $item->id }}" data-action="increase">+</button>
                            </div>
                            <div class="cart-item-subtotal">
                                <span class="subtotal-text">{{ $item->subtotal_formatted }}</span>
                            </div>
                            <button class="btn btn-sm btn-outline-danger remove-cart" data-id="{{ $item->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
                <div class="cart-actions mt-3">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary"><i class="fas fa-arrow-left me-2"></i>Lanjut Belanja</a>
                    <button class="btn btn-outline-danger ms-2" id="clearCart"><i class="fas fa-trash me-2"></i>Kosongkan</button>
                </div>
            <div class="col-lg-4">
                <div class="cart-summary">
                    <h5>Ringkasan Belanja</h5>
                    <div class="summary-line">
                        <span>Total Item</span>
                        <span>{{ $cartItems->sum('quantity') }} item</span>
                    </div>
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <span class="fw-bold text-primary" id="cartTotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <hr>
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Checkout
                    </a>
                </div>
        </div>
        @else
        <div class="text-center py-5">
            <div class="empty-cart">
                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                <h3>Keranjang Kosong</h3>
                <p class="text-muted">Belum ada produk di keranjang Anda.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-3">Mulai Belanja</a>
            </div>
        @endif
    </div>
</section>

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.page-banner h1 { font-weight: 700; }
.page-banner .breadcrumb { background: none; padding: 0; margin: 10px 0 0; }
.page-banner .breadcrumb-item, .page-banner .breadcrumb-item a { color: rgba(255,255,255,0.8); text-decoration: none; }
.page-banner .breadcrumb-item.active { color: white; }
.section-padding { padding: 60px 0; }
.cart-item { display: flex; gap: 20px; align-items: center; background: white; padding: 20px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); margin-bottom: 15px; }
.cart-item-image { width: 100px; height: 100px; border-radius: 8px; overflow: hidden; flex-shrink: 0; }
.cart-item-image img { width: 100%; height: 100%; object-fit: cover; }
.cart-item-details { flex: 1; }
.cart-item-details h5 { font-size: 16px; font-weight: 600; margin-bottom: 4px; }
.cart-item-details h5 a { color: var(--text-dark); text-decoration: none; }
.cart-item-details h5 a:hover { color: var(--primary-color); }
.cart-item-category { font-size: 12px; color: var(--primary-color); font-weight: 500; }
.cart-item-price { margin-top: 5px; }
.cart-item-actions { display: flex; align-items: center; gap: 15px; }
.qty-control { display: flex; align-items: center; border: 2px solid #eee; border-radius: 8px; overflow: hidden; }
.qty-btn { width: 36px; height: 36px; border: none; background: #f8f8f8; cursor: pointer; font-weight: 600; transition: var(--transition); }
.qty-btn:hover { background: var(--cream-color); color: var(--primary-color); }
.qty-input { width: 50px; text-align: center; border: none; border-left: 2px solid #eee; border-right: 2px solid #eee; height: 36px; font-weight: 600; background: transparent; }
.cart-item-subtotal { min-width: 100px; text-align: right; }
.subtotal-text { font-weight: 700; color: var(--primary-color); font-size: 16px; }
.cart-summary { background: white; padding: 25px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); position: sticky; top: 100px; }
.cart-summary h5 { font-weight: 600; margin-bottom: 20px; }
.summary-line { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; }
.empty-cart { padding: 60px; background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); display: inline-block; }
</style>

@push('scripts')
<script>
$(document).ready(function() {
    $('.update-cart').click(function() {
        const id = $(this).data('id');
        const action = $(this).data('action');
        const qtyInput = $(this).closest('.qty-control').find('.qty-input');
        let qty = parseInt(qtyInput.val());
        qty = action === 'increase' ? qty + 1 : Math.max(1, qty - 1);
        qtyInput.val(qty);
        
        $.post('{{ route("cart.update", ":id") }}'.replace(':id', id), {
            _token: '{{ csrf_token() }}',
            quantity: qty
        }, function(response) {
            if (response.success) {
                const cartItem = $('#cart-item-' + id);
                cartItem.find('.subtotal-text').text(response.subtotal);
                $('#cartTotal').text(response.total);
                $('#cartCount').text(response.cart_count);
            }
        });
    });

    $('.remove-cart').click(function() {
        const id = $(this).data('id');
        $.post('{{ route("cart.remove", ":id") }}'.replace(':id', id), {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            if (response.success) {
                $('#cart-item-' + id).fadeOut(300, function() { $(this).remove(); });
                $('#cartTotal').text(response.total);
                $('#cartCount').text(response.cart_count);
                if ($('.cart-item').length === 0) { location.reload(); }
            }
        });
    });

    $('#clearCart').click(function() {
        Swal.fire({
            title: 'Kosongkan keranjang?',
            text: 'Semua produk akan dihapus!',
            icon: 'warning', showCancelButton: true, confirmButtonColor: '#FF7A00', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, kosongkan!', cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('{{ route("cart.clear") }}', { _token: '{{ csrf_token() }}' }, function() { location.reload(); });
            }
        });
    });
});
</script>
@endpush
@endsection
