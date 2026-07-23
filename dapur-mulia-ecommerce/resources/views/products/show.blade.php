@extends('layouts.app')
@section('title', $product->name . ' - Dapur Mulia')
@section('meta_description', $product->short_description ?? Str::limit($product->description, 160))
@section('meta_keywords', $product->meta_keywords)
@section('og_title', $product->name)
@section('og_description', $product->short_description ?? Str::limit(strip_tags($product->description), 200))
@section('og_image', $product->image_url)

@section('content')
<div class="page-banner">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Produk</a></li>
                @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('products.category', $product->category->slug) }}">{{ $product->category->name }}</a></li>
                @endif
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <div class="product-gallery">
                    <div class="main-image">
                        <a href="{{ $product->image_url }}" data-lightbox="product">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" id="mainProductImage">
                        </a>
                        @if($product->has_discount)
                            <span class="badge-discount">-{{ $product->discount_percent }}%</span>
                        @endif
                        @if($product->is_new)
                            <span class="badge-new">Baru</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="product-detail">
                    <span class="product-category">{{ $product->category->name ?? 'Umum' }}</span>
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <div class="product-meta">
                        <span class="rating">{!! $product->rating_stars !!} ({{ $product->total_reviews }} ulasan)</span>
                        <span class="sold"><i class="fas fa-shopping-bag"></i> {{ $product->total_sold }} terjual</span>
                        <span class="stock {{ $product->stock > 0 ? 'in-stock' : 'out-of-stock' }}">
                            <i class="fas {{ $product->stock > 0 ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                            {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Stok Habis' }}
                        </span>
                    </div>
                    <div class="product-price-box">
                        @if($product->has_discount)
                            <span class="current-price">{{ $product->display_price }}</span>
                            <span class="old-price">{{ $product->original_price }}</span>
                            <span class="discount-badge">Hemat {{ number_format($product->price - $product->discount_price, 0, ',', '.') }}</span>
                        @else
                            <span class="current-price">{{ $product->display_price }}</span>
                        @endif
                    </div>
                    <div class="product-description">
                        <h5>Deskripsi Produk</h5>
                        <p>{{ $product->description ?? $product->short_description ?? 'Tidak ada deskripsi.' }}</p>
                    </div>
                    <div class="product-actions">
                        <div class="qty-input">
                            <button class="qty-btn minus" onclick="decrementQty()">-</button>
                            <input type="number" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="qty-field">
                            <button class="qty-btn plus" onclick="incrementQty({{ $product->stock }})">+</button>
                        </div>
                        <button class="btn btn-primary btn-lg flex-grow-1 add-to-cart-detail" data-product-id="{{ $product->id }}" @if($product->stock <= 0) disabled @endif>
                            <i class="fas fa-shopping-cart me-2"></i> {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}
                        </button>
                        <button class="btn btn-outline-primary btn-lg add-to-wishlist-detail" data-product-id="{{ $product->id }}">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                    <div class="product-extra">
                        <div class="extra-item"><i class="fas fa-truck"></i> Gratis ongkir untuk pembelian min. Rp 150.000</div>
                        <div class="extra-item"><i class="fas fa-undo"></i> Pengembalian mudah dalam 3 hari</div>
                        <div class="extra-item"><i class="fas fa-shield-alt"></i> Produk berkualitas & higienis</div>
                    </div>
                    <div class="product-whatsapp">
                        <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281271273063' }}?text=Halo%20Dapur%20Mulia!%20Saya%20ingin%20memesan%20{{ urlencode($product->name) }}" target="_blank" class="btn btn-success btn-lg w-100">
                            <i class="fab fa-whatsapp me-2"></i> Pesan via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews -->
<section class="section-padding bg-cream">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h3 class="mb-4">Ulasan Produk ({{ $reviews->count() }})</h3>
                @forelse($reviews as $review)
                <div class="review-card">
                    <div class="review-header">
                        <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}" class="review-avatar">
                        <div>
                            <h6 class="mb-0">{{ $review->user->name }}</h6>
                            <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="ms-auto">{!! $review->rating_stars !!}</div>
                    </div>
                    <p class="review-text">{{ $review->review ?? 'Tidak ada komentar.' }}</p>
                </div>
                @empty
                <div class="empty-state text-center py-5 bg-white rounded-3">
                    <i class="far fa-comment-dots fa-3x text-muted mb-3"></i>
                    <p>Belum ada ulasan untuk produk ini.</p>
                </div>
                @endforelse

                @auth
                <div class="review-form mt-4">
                    <h5>Tulis Ulasan</h5>
                    <form action="{{ route('products.review', $product->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <div class="star-rating">
                                @for($i=5; $i>=1; $i--)
                                <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}">
                                <label for="star{{ $i }}"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>
                        <div class="mb-3">
                            <textarea name="review" class="form-control" rows="3" placeholder="Bagikan pengalaman Anda dengan produk ini..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
                    </form>
                </div>
                @endauth
            </div>
            <div class="col-lg-4">
                <div class="review-summary">
                    <h5>Ringkasan Ulasan</h5>
                    <div class="text-center mb-4">
                        <span class="avg-rating">{{ number_format($product->rating, 1) }}</span>
                        <div class="stars">{!! $product->rating_stars !!}</div>
                        <span class="text-muted">{{ $product->total_reviews }} ulasan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<section class="section-padding">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Produk Terkait</h2>
        </div>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
            <div class="col-lg-3 col-md-4 col-6">
                @include('includes.product-card', ['product' => $related])
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 30px 0; }
.page-banner .breadcrumb { background: none; padding: 0; margin: 0; }
.page-banner .breadcrumb-item, .page-banner .breadcrumb-item a { color: rgba(255,255,255,0.8); text-decoration: none; }
.page-banner .breadcrumb-item.active { color: white; }
.product-gallery .main-image { position: relative; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm); }
.product-gallery .main-image img { width: 100%; height: auto; cursor: zoom-in; }
.product-category { color: var(--primary-color); font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
.product-title { font-size: 28px; font-weight: 700; margin: 10px 0; }
.product-meta { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 15px; font-size: 14px; color: var(--text-gray); }
.product-meta .in-stock { color: #28a745; }
.product-meta .out-of-stock { color: #dc3545; }
.product-price-box { background: var(--cream-color); padding: 20px; border-radius: var(--radius-sm); margin-bottom: 20px; }
.current-price { font-size: 32px; font-weight: 700; color: var(--primary-color); }
.old-price { font-size: 18px; color: var(--text-light); text-decoration: line-through; margin-left: 10px; }
.discount-badge { display: inline-block; background: #ff4444; color: white; padding: 4px 12px; border-radius: 4px; font-size: 13px; margin-left: 10px; }
.product-description { margin-bottom: 20px; }
.product-description p { color: var(--text-gray); line-height: 1.8; }
.product-actions { display: flex; gap: 10px; align-items: center; margin-bottom: 20px; }
.qty-input { display: flex; align-items: center; border: 2px solid #eee; border-radius: 8px; overflow: hidden; }
.qty-btn { width: 40px; height: 44px; border: none; background: #f8f8f8; font-size: 18px; cursor: pointer; transition: var(--transition); }
.qty-btn:hover { background: var(--cream-color); color: var(--primary-color); }
.qty-field { width: 60px; text-align: center; border: none; border-left: 2px solid #eee; border-right: 2px solid #eee; height: 44px; font-weight: 600; }
.product-extra { display: flex; flex-direction: column; gap: 8px; margin-bottom: 15px; }
.extra-item { font-size: 13px; color: var(--text-gray); }
.extra-item i { color: var(--primary-color); margin-right: 8px; }
.review-card { background: white; padding: 20px; border-radius: var(--radius-sm); margin-bottom: 15px; box-shadow: var(--shadow-sm); }
.review-header { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
.review-avatar { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; }
.review-text { color: var(--text-gray); line-height: 1.7; margin-bottom: 0; }
.star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 5px; }
.star-rating input { display: none; }
.star-rating label { cursor: pointer; font-size: 24px; color: #ddd; transition: var(--transition); }
.star-rating input:checked ~ label, .star-rating label:hover, .star-rating label:hover ~ label { color: #ffc107; }
.review-summary { background: white; padding: 30px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); position: sticky; top: 100px; }
.avg-rating { font-size: 48px; font-weight: 700; color: var(--primary-color); display: block; }
</style>

@push('scripts')
<script>
function decrementQty() { const qty = $('#quantity'); const val = parseInt(qty.val()); if (val > 1) qty.val(val - 1); }
function incrementQty(max) { const qty = $('#quantity'); const val = parseInt(qty.val()); if (val < max) qty.val(val + 1); }

$(document).ready(function() {
    $('.add-to-cart-detail').click(function() {
        const productId = $(this).data('product-id');
        const quantity = $('#quantity').val();
        $.post('{{ route("cart.add") }}', {
            _token: '{{ csrf_token() }}',
            product_id: productId,
            quantity: quantity
        }, function(response) {
            if (response.success) {
                $('#cartCount').text(response.cart_count);
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, timer: 1500, showConfirmButton: false });
            }
        });
    });

    $('.add-to-wishlist-detail').click(function() {
        const productId = $(this).data('product-id');
        $.post('{{ route("wishlist.add", ":id") }}'.replace(':id', productId), {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            if (response.success) {
                $(this).find('i').removeClass('far').addClass('fas');
                Swal.fire({ icon: 'success', title: 'Wishlist!', text: response.message, timer: 1500, showConfirmButton: false });
            }
        });
    });
});
</script>
@endpush
@endsection

