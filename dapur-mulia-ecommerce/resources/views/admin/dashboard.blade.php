@extends('admin.layouts.admin')
@section('title', 'Dashboard Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h3 class="fw-bold">Dashboard</h3><small class="text-muted">{{ now()->format('d F Y H:i') }}</small></div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card bg-primary text-white"><i class="fas fa-box"></i><div><h3>{{ $totalProducts }}</h3><small>Total Produk</small></div></div></div>
    <div class="col-md-3"><div class="stat-card bg-success text-white"><i class="fas fa-check-circle"></i><div><h3>{{ $activeProducts }}</h3><small>Aktif</small></div></div></div>
    <div class="col-md-3"><div class="stat-card bg-warning text-white"><i class="fas fa-shopping-cart"></i><div><h3>{{ $pendingOrders }}</h3><small>Pesanan Pending</small></div></div></div>
    <div class="col-md-3"><div class="stat-card bg-info text-white"><i class="fas fa-money-bill-wave"></i><div><h3>Rp {{ number_format($totalRevenue,0,',','.') }}</h3><small>Pendapatan</small></div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card bg-danger text-white"><i class="fas fa-users"></i><div><h3>{{ $totalCustomers }}</h3><small>Pelanggan</small></div></div></div>
    <div class="col-md-3"><div class="stat-card bg-secondary text-white"><i class="fas fa-list"></i><div><h3>{{ $totalCategories }}</h3><small>Kategori</small></div></div></div>
    <div class="col-md-3"><div class="stat-card bg-dark text-white"><i class="fas fa-envelope"></i><div><h3>{{ $unreadMessages }}</h3><small>Pesan Baru</small></div></div></div>
    <div class="col-md-3"><div class="stat-card" style="background:#FF7A00;color:white;"><i class="fas fa-credit-card"></i><div><h3>{{ $pendingPayments }}</h3><small>Verifikasi Bayar</small></div></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card"><h5>Pesanan Terbaru</h5><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Invoice</th><th>Customer</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>@foreach($recentOrders as $order)<tr><td><a href="{{ route('admin.orders.show', $order->id) }}">{{ $order->invoice_number }}</a></td><td>{{ $order->customer_name }}</td><td>{{ $order->grand_total_formatted }}</td><td>{!! $order->status_label !!}</td><td><a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">Detail</a></td></tr>@endforeach</tbody></table></div></div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card"><h5>Menu Cepat</h5>
            <div class="quick-menu">
                <a href="{{ route('admin.products.create') }}" class="quick-item"><i class="fas fa-plus-circle"></i> Tambah Produk</a>
                <a href="{{ route('admin.categories.create') }}" class="quick-item"><i class="fas fa-folder-plus"></i> Tambah Kategori</a>
                <a href="{{ route('admin.payments.index') }}" class="quick-item"><i class="fas fa-check-double"></i> Verifikasi Pembayaran</a>
                <a href="{{ route('admin.reports.sales') }}" class="quick-item"><i class="fas fa-file-alt"></i> Laporan Penjualan</a>
                <a href="{{ route('admin.messages.index') }}" class="quick-item"><i class="fas fa-envelope"></i> Pesan Masuk</a>
            </div>
        </div>
        <div class="admin-card mt-3"><h5>Produk Terlaris</h5>@foreach($topProducts as $p)<div class="d-flex justify-content-between py-1"><span>{{ $p->name }}</span><small class="text-muted">{{ $p->total_sold }} terjual</small></div>@endforeach</div>
    </div>
</div>
<style>
.stat-card { border-radius: 12px; padding: 20px; display: flex; align-items: center; gap: 15px; }
.stat-card i { font-size: 36px; opacity: 0.8; }
.stat-card h3 { font-size: 24px; font-weight: 700; margin-bottom: 2px; }
.stat-card small { opacity: 0.9; }
.admin-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
.admin-card h5 { font-weight: 600; margin-bottom: 15px; }
.quick-menu { display: flex; flex-direction: column; gap: 8px; }
.quick-item { padding: 10px 15px; background: #f8f9fa; border-radius: 8px; color: var(--text-dark); text-decoration: none; transition: 0.2s; }
.quick-item:hover { background: var(--cream-color); color: var(--primary-color); }
.quick-item i { width: 20px; margin-right: 8px; color: var(--primary-color); }
.table { font-size: 13px; }
.table a { color: var(--primary-color); text-decoration: none; }
</style>
@endsection

