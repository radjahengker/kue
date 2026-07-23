<div class="product-card">
    <div class="product-card-image">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        @if($product->has_discount)
            <span class="badge-discount">-{{ $product->discount_percent }}%</span>
        @endif
        @if($product->is_new)
            <span class="badge-new">Baru</span>
        @endif
        @if($product->stock <= 0)
            <div class="badge-soldout">Habis</div>
        @endif
        <div class="product-card-actions">
            <button class="action-btn add-to-wishlist" data-product-id="{{ $product->id }}" title="Wishlist">
                <i class="far fa-heart"></i>
            </button>
            <button class="action-btn quick-add-cart" data-product-id="{{ $product->id }}" title="Tambah ke Keranjang">
                <i class="fas fa-shopping-cart"></i>
            </button>
            <a href="{{ route('products.show', $product->slug) }}" class="action-btn" title="Detail">
                <i class="fas fa-eye"></i>
            </a>
        </div>
    </div>
    <div class="product-card-body">
        <span class="product-category">{{ $product->category->name ?? 'Umum' }}</span>
        <h5 class="product-name">
            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        </h5>
        <div class="product-rating">
            <span class="rating-stars">{!! $product->rating_stars !!}</span>
            <span class="rating-count">({{ $product->total_reviews }})</span>
        </div>
        <div class="product-price">
            @if($product->has_discount)
                <span class="discount-price">{{ $product->display_price }}</span>
                <span class="original-price">{{ $product->original_price }}</span>
            @else
                <span class="normal-price">{{ $product->display_price }}</span>
            @endif
        </div>
        <button class="btn btn-primary w-100 add-to-cart-btn" data-product-id="{{ $product->id }}" 
                @if($product->stock <= 0) disabled @endif>
            <i class="fas fa-shopping-cart me-1"></i> 
            @if($product->stock <= 0) Habis @else Keranjang @endif
        </button>
    </div>
</div>

<style>
.product-card { background: white; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm); transition: var(--transition); position: relative; height: 100%; }
.product-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
.product-card-image { position: relative; overflow: hidden; aspect-ratio: 1; }
.product-card-image img { width: 100%; height: 100%; object-fit: cover; transition: var(--transition); }
.product-card:hover .product-card-image img { transform: scale(1.1); }
.badge-discount { position: absolute; top: 10px; left: 10px; background: #ff4444; color: white; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 4px; z-index: 2; }
.badge-new { position: absolute; top: 10px; right: 10px; background: var(--primary-color); color: white; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 4px; z-index: 2; }
.badge-soldout { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.7); color: white; font-size: 14px; font-weight: 700; padding: 8px 20px; border-radius: 4px; z-index: 2; }
.product-card-actions { position: absolute; bottom: 10px; right: 10px; display: flex; flex-direction: column; gap: 6px; opacity: 0; transform: translateX(20px); transition: var(--transition); z-index: 3; }
.product-card:hover .product-card-actions { opacity: 1; transform: translateX(0); }
.action-btn { width: 36px; height: 36px; background: white; border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--text-dark); cursor: pointer; transition: var(--transition); box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.action-btn:hover { background: var(--primary-color); color: white; }
.product-card-body { padding: 15px; }
.product-category { color: var(--primary-color); font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
.product-name { font-size: 14px; font-weight: 600; margin: 5px 0; }
.product-name a { color: var(--text-dark); text-decoration: none; transition: var(--transition); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.product-name a:hover { color: var(--primary-color); }
.product-rating { display: flex; align-items: center; gap: 5px; margin-bottom: 8px; }
.rating-stars { font-size: 12px; }
.rating-count { font-size: 11px; color: var(--text-light); }
.product-price { margin-bottom: 10px; }
.normal-price, .discount-price { font-size: 16px; font-weight: 700; color: var(--primary-color); }
.original-price { font-size: 12px; color: var(--text-light); text-decoration: line-through; margin-left: 6px; }
.add-to-cart-btn { border-radius: 8px; font-size: 13px; padding: 8px; font-weight: 600; }
</style>

@push('scripts')
<script>
$(document).ready(function() {
    $('.add-to-cart-btn').click(function(e) {
        e.preventDefault();
        const btn = $(this);
        const productId = btn.data('product-id');
        $.post('{{ route("cart.add") }}', {
            _token: '{{ csrf_token() }}',
            product_id: productId,
            quantity: 1
        }, function(response) {
            if (response.success) {
                $('#cartCount').text(response.cart_count);
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, timer: 1500, showConfirmButton: false });
            }
        });
    });

    $('.quick-add-cart').click(function(e) {
        e.preventDefault();
        const btn = $(this);
        const productId = btn.data('product-id');
        $.post('{{ route("cart.add") }}', {
            _token: '{{ csrf_token() }}',
            product_id: productId,
            quantity: 1
        }, function(response) {
            if (response.success) {
                $('#cartCount').text(response.cart_count);
                Swal.fire({ icon: 'success', title: 'Ditambahkan!', text: response.message, timer: 1500, showConfirmButton: false });
            }
        });
    });

    $('.add-to-wishlist').click(function(e) {
        e.preventDefault();
        const btn = $(this);
        const productId = btn.data('product-id');
        $.post('{{ route("wishlist.add", ":id") }}'.replace(':id', productId), {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            if (response.success) {
                btn.find('i').removeClass('far').addClass('fas');
                Swal.fire({ icon: 'success', title: 'Wishlist!', text: response.message, timer: 1500, showConfirmButton: false });
            }
        });
    });
});
</script>
@endpush

