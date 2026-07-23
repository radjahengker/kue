@extends('layouts.app')
@section('title', 'Pesanan Saya - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Pesanan Saya</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Pesanan</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="dashboard-sidebar">
                    <div class="user-info text-center p-4">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="user-avatar">
                        <h5 class="mt-3">{{ auth()->user()->name }}</h5>
                        <small class="text-muted">{{ auth()->user()->email }}</small>
                    </div>
                    <div class="sidebar-menu">
                        <a href="{{ route('customer.dashboard') }}" class="menu-item"><i class="fas fa-home"></i> Dashboard</a>
                        <a href="{{ route('customer.profile') }}" class="menu-item"><i class="fas fa-user"></i> Profil</a>
                        <a href="{{ route('customer.orders') }}" class="menu-item active"><i class="fas fa-shopping-bag"></i> Pesanan</a>
                        <a href="{{ route('customer.wishlist') }}" class="menu-item"><i class="fas fa-heart"></i> Wishlist</a>
                        <a href="{{ route('customer.reviews') }}" class="menu-item"><i class="fas fa-star"></i> Ulasan</a>
                        <a href="{{ route('logout') }}" class="menu-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="dashboard-card">
                    <h5>Riwayat Pesanan</h5>
                    @forelse($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <strong>{{ $order->invoice_number }}</strong>
                                <small class="text-muted ms-2">{{ $order->created_at->format('d M Y H:i') }}</small>
                            </div>
                            <div>
                                {!! $order->status_label !!} {!! $order->payment_status_label !!}
                            </div>
                        </div>
                        <div class="order-body">
                            @foreach($order->details as $detail)
                            <div class="order-item">
                                <img src="{{ $detail->product->image_url ?? asset('images/default-product.png') }}" alt="{{ $detail->product_name }}">
                                <div class="order-item-info">
                                    <span class="fw500">{{ $detail->product_name }}</span>
                                    <small class="text-muted">{{ $detail->quantity }} x {{ $detail->price_formatted }}</small>
                                </div>
                                <span class="fw-bold">{{ $detail->subtotal_formatted }}</span>
                            </div>
                            @endforeach
                        </div>
                        <div class="order-footer">
                            <span>Total: <strong class="text-primary">{{ $order->grand_total_formatted }}</strong></span>
                            <div>
                                <a href="{{ route('customer.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                @if(in_array($order->status, ['pending', 'processing']))
                                <button class="btn btn-sm btn-outline-danger cancel-order" data-id="{{ $order->id }}">Batalkan</button>
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5"><i class="fas fa-box-open fa-3x text-muted mb-3"></i><p>Belum ada pesanan</p></div>
                    @endforelse
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.page-banner h1 { font-weight: 700; }
.section-padding { padding: 60px 0; background: var(--cream-color); min-height: 80vh; }
.dashboard-sidebar { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow: hidden; position: sticky; top: 100px; }
.user-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-color); }
.sidebar-menu { display: flex; flex-direction: column; }
.menu-item { padding: 12px 20px; color: var(--text-dark); text-decoration: none; transition: var(--transition); border-left: 3px solid transparent; }
.menu-item:hover, .menu-item.active { background: var(--cream-color); color: var(--primary-color); border-left-color: var(--primary-color); }
.menu-item i { width: 20px; margin-right: 10px; }
.dashboard-card { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: 25px; }
.dashboard-card h5 { font-weight: 600; margin-bottom: 20px; }
.order-card { border: 2px solid #f0f0f0; border-radius: var(--radius-sm); margin-bottom: 15px; overflow: hidden; }
.order-header { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #fafafa; border-bottom: 1px solid #f0f0f0; }
.order-body { padding: 15px; }
.order-item { display: flex; align-items: center; gap: 12px; padding: 8px 0; }
.order-item img { width: 50px; height: 50px; border-radius: 6px; object-fit: cover; }
.order-item-info { flex: 1; }
.order-item-info .fw500 { font-weight: 500; font-size: 14px; }
.order-footer { display: flex; justify-content: space-between; align-items: center; padding: 15px; background: #fafafa; border-top: 1px solid #f0f0f0; }
</style>

@push('scripts')
<script>
$(document).ready(function() {
    $('.cancel-order').click(function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Batalkan pesanan?', text: 'Pesanan yang dibatalkan tidak dapat dikembalikan.', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#dc3545', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, batalkan!', cancelButtonText: 'Tidak'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('{{ route("customer.orders.cancel", ":id") }}'.replace(':id', id), { _token: '{{ csrf_token() }}' }, function() { location.reload(); });
            }
        });
    });
});
</script>
@endpush
@endsection

