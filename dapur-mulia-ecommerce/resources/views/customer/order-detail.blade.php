@extends('layouts.app')
@section('title', 'Detail Pesanan - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Detail Pesanan</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('customer.orders') }}">Pesanan</a></li>
                <li class="breadcrumb-item active">Detail</li>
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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Pesanan: {{ $order->invoice_number }}</h5>
                        <div>{!! $order->status_label !!} {!! $order->payment_status_label !!}</div>
                    </div>

                    <div class="order-detail-grid">
                        <div class="detail-box"><small>Tanggal</small><strong>{{ $order->created_at->format('d M Y H:i') }}</strong></div>
                        <div class="detail-box"><small>Pembayaran</small><strong>{{ $order->payment_method ?? '-' }}</strong></div>
                        <div class="detail-box"><small>Pengiriman</small><strong>{{ $order->shipping_method ?? '-' }}</strong></div>
                        <div class="detail-box"><small>Status</small><strong>{!! $order->payment_status_label !!}</strong></div>
                    </div>

                    <h6 class="mt-4">Produk</h6>
                    <table class="table">
                        <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @foreach($order->details as $detail)
                            <tr>
                                <td><a href="{{ route('products.show', $detail->product->slug ?? '') }}">{{ $detail->product_name }}</a></td>
                                <td>{{ $detail->price_formatted }}</td>
                                <td>{{ $detail->quantity }}</td>
                                <td>{{ $detail->subtotal_formatted }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="order-total">
                        <div><span>Subtotal</span><span>{{ $order->total_amount_formatted }}</span></div>
                        <div><span>Ongkos Kirim</span><span>{{ $order->shipping_cost_formatted }}</span></div>
                        <div class="total"><span>Total</span><span>{{ $order->grand_total_formatted }}</span></div>
                    </div>

                    <h6 class="mt-4">Alamat Pengiriman</h6>
                    <p>{{ $order->shipping_address }}</p>
                    @if($order->notes)<h6>Catatan</h6><p>{{ $order->notes }}</p>@endif

                    @if($order->payment_status == 'unpaid' && $order->status != 'cancelled')
                    <a href="{{ route('checkout.payment', $order->id) }}" class="btn btn-primary mt-3"><i class="fas fa-credit-card me-2"></i>Bayar Sekarang</a>
                    @endif

                    @if($order->payment && $order->payment->transfer_proof)
                    <div class="mt-3">
                        <h6>Bukti Pembayaran</h6>
                        <a href="{{ $order->payment->transfer_proof_url }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="fas fa-image me-1"></i>Lihat Bukti</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.section-padding { padding: 60px 0; background: var(--cream-color); min-height: 80vh; }
.dashboard-sidebar { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow: hidden; position: sticky; top: 100px; }
.user-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-color); }
.sidebar-menu { display: flex; flex-direction: column; }
.menu-item { padding: 12px 20px; color: var(--text-dark); text-decoration: none; transition: var(--transition); }
.menu-item:hover, .menu-item.active { background: var(--cream-color); color: var(--primary-color); }
.menu-item i { width: 20px; margin-right: 10px; }
.dashboard-card { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: 25px; }
.order-detail-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
.detail-box { background: var(--cream-color); padding: 15px; border-radius: 8px; }
.detail-box small { display: block; color: var(--text-gray); font-size: 12px; }
.detail-box strong { font-size: 14px; }
.table { font-size: 14px; }
.table a { color: var(--text-dark); text-decoration: none; }
.order-total { background: var(--cream-color); padding: 20px; border-radius: 8px; }
.order-total div { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; }
.order-total .total { font-size: 18px; font-weight: 700; border-top: 2px solid #ddd; padding-top: 8px; }
.order-total .total span:last-child { color: var(--primary-color); }
</style>
@endsection

