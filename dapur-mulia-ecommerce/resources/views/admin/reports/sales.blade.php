@extends('admin.layouts.admin')
@section('title', 'Laporan Penjualan')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card bg-success"><i class="fas fa-money-bill-wave"></i><div><h4>Rp {{ number_format($totalRevenue,0,',','.') }}</h4><small>Pendapatan</small></div></div></div>
    <div class="col-md-3"><div class="stat-card bg-primary"><i class="fas fa-shopping-cart"></i><div><h4>{{ $totalOrders }}</h4><small>Pesanan</small></div></div></div>
    <div class="col-md-3"><div class="stat-card bg-info"><i class="fas fa-box"></i><div><h4>{{ $totalProductsSold }}</h4><small>Produk Terjual</small></div></div></div>
    <div class="col-md-3"><div class="stat-card bg-warning"><i class="fas fa-users"></i><div><h4>{{ $totalCustomers }}</h4><small>Pelanggan</small></div></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-6"><div class="admin-card"><h5>Produk Terlaris</h5><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Produk</th><th>Terjual</th><th>Pendapatan</th></tr></thead><tbody>@foreach($topProducts as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->total_sold }}</td><td>Rp {{ number_format($p->total_revenue,0,',','.') }}</td></tr>@endforeach</tbody></table></div></div></div>
    <div class="col-lg-6"><div class="admin-card"><h5>Pesanan Per Status</h5><canvas id="orderChart" height="200"></canvas></div></div>
    <div class="col-12"><div class="admin-card"><h5>Pesanan Terbaru</h5><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Invoice</th><th>Customer</th><th>Total</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>@foreach($recentOrders as $o)<tr><td><a href="{{ route('admin.orders.show', $o->id) }}">{{ $o->invoice_number }}</a></td><td>{{ $o->customer_name }}</td><td>{{ $o->grand_total_formatted }}</td><td>{!! $o->status_label !!}</td><td>{{ $o->created_at->format('d/m/Y') }}</td></tr>@endforeach</tbody></table></div></div></div>
</div>
<style>.stat-card{background:white;border-radius:12px;padding:20px;display:flex;align-items:center;gap:15px;color:white;}.stat-card.bg-success{background:#28a745;}.stat-card.bg-primary{background:var(--primary);}.stat-card.bg-info{background:#17a2b8;}.stat-card.bg-warning{background:#ffc107;color:#333;}.stat-card i{font-size:32px;opacity:0.8;}.stat-card h4{font-size:20px;font-weight:700;margin-bottom:2px;}.admin-card{background:white;border-radius:12px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,0.06);}.table{font-size:13px;}</style>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>new Chart(document.getElementById('orderChart'),{type:'doughnut',data:{labels:['Pending','Processing','Completed','Cancelled'],datasets:[{data:[{{ $pendingOrders }},{{ $processingOrders }},{{ $completedOrders }},{{ $cancelledOrders }}],backgroundColor:['#ffc107','#17a2b8','#28a745','#dc3545']}]},options:{plugins:{legend:{position:'bottom'}}}});
</script>
@endpush
@endsection

