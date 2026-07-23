@extends('layouts.app')
@section('title', 'Dashboard - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Dashboard Customer</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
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
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="user-avatar">
                        <h5 class="mt-3">{{ $user->name }}</h5>
                        <small class="text-muted">{{ $user->email }}</small>
                    </div>
                    <div class="sidebar-menu">
                        <a href="{{ route('customer.dashboard') }}" class="menu-item active"><i class="fas fa-home"></i> Dashboard</a>
                        <a href="{{ route('customer.profile') }}" class="menu-item"><i class="fas fa-user"></i> Profil</a>
                        <a href="{{ route('customer.orders') }}" class="menu-item"><i class="fas fa-shopping-bag"></i> Pesanan</a>
                        <a href="{{ route('customer.wishlist') }}" class="menu-item"><i class="fas fa-heart"></i> Wishlist</a>
                        <a href="{{ route('customer.reviews') }}" class="menu-item"><i class="fas fa-star"></i> Ulasan</a>
                        <a href="{{ route('logout') }}" class="menu-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="row g-4">
                    <div class="col-md-3 col-6">
                        <div class="stat-card"><div class="stat-icon"><i class="fas fa-shopping-bag"></i></div><h3>{{ $ordersCount }}</h3><p>Total Pesanan</p></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card"><div class="stat-icon bg-warning"><i class="fas fa-clock"></i></div><h3>{{ $pendingOrders }}</h3><p>Menunggu</p></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card"><div class="stat-icon bg-success"><i class="fas fa-check-circle"></i></div><h3>{{ $completedOrders }}</h3><p>Selesai</p></div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="stat-card"><div class="stat-icon bg-danger"><i class="fas fa-heart"></i></div><h3>{{ $wishlistCount }}</h3><p>Wishlist</p></div>
                    </div>
                </div>

                <div class="dashboard-card mt-4">
                    <div class="card-header-custom"><h5>Pesanan Terbaru</h5><a href="{{ route('customer.orders') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a></div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Invoice</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Pembayaran</th></tr></thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                <tr>
                                    <td><a href="{{ route('customer.orders.show', $order->id) }}">{{ $order->invoice_number }}</a></td>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $order->grand_total_formatted }}</td>
                                    <td>{!! $order->status_label !!}</td>
                                    <td>{!! $order->payment_status_label !!}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center">Belum ada pesanan</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.page-banner h1 { font-weight: 700; }
.page-banner .breadcrumb { background: none; padding: 0; margin: 10px 0 0; }
.page-banner .breadcrumb-item, .page-banner .breadcrumb-item a { color: rgba(255,255,255,0.8); text-decoration: none; }
.page-banner .breadcrumb-item.active { color: white; }
.section-padding { padding: 60px 0; background: var(--cream-color); min-height: 80vh; }
.dashboard-sidebar { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow: hidden; position: sticky; top: 100px; }
.user-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-color); }
.sidebar-menu { display: flex; flex-direction: column; }
.menu-item { padding: 12px 20px; color: var(--text-dark); text-decoration: none; transition: var(--transition); border-left: 3px solid transparent; }
.menu-item:hover, .menu-item.active { background: var(--cream-color); color: var(--primary-color); border-left-color: var(--primary-color); }
.menu-item i { width: 20px; margin-right: 10px; }
.stat-card { background: white; padding: 20px; border-radius: var(--radius-sm); box-shadow: var(--shadow-sm); text-align: center; }
.stat-icon { width: 50px; height: 50px; background: var(--primary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 20px; }
.stat-card h3 { font-size: 24px; font-weight: 700; margin-bottom: 5px; }
.stat-card p { font-size: 13px; color: var(--text-gray); margin-bottom: 0; }
.dashboard-card { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: 20px; }
.card-header-custom { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
.card-header-custom h5 { margin-bottom: 0; font-weight: 600; }
.table { margin-bottom: 0; font-size: 14px; }
.table a { color: var(--primary-color); text-decoration: none; }
</style>
@endsection

