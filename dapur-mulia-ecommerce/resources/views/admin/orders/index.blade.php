@extends('admin.layouts.admin')
@section('title', 'Pesanan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="fw-bold">Pesanan</h4><div><a href="{{ route('admin.orders.index', ['status'=>'pending']) }}" class="btn btn-sm btn-outline-warning">Pending</a><a href="{{ route('admin.orders.index', ['status'=>'processing']) }}" class="btn btn-sm btn-outline-info ms-1">Processing</a><a href="{{ route('admin.orders.index', ['status'=>'completed']) }}" class="btn btn-sm btn-outline-success ms-1">Selesai</a><a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Semua</a></div></div>
<div class="admin-card">
    <div class="table-responsive"><table class="table table-sm datatable">
        <thead><tr><th>Invoice</th><th>Customer</th><th>Telp</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>@foreach($orders as $o)<tr><td><a href="{{ route('admin.orders.show', $o->id) }}">{{ $o->invoice_number }}</a></td><td>{{ $o->customer_name }}</td><td>{{ $o->customer_phone }}</td><td class="fw-bold">{{ $o->grand_total_formatted }}</td><td>{!! $o->status_label !!}</td><td>{!! $o->payment_status_label !!}</td><td>{{ $o->created_at->format('d/m/Y') }}</td><td><a href="{{ route('admin.orders.show', $o->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a></td></tr>@endforeach</tbody>
    </table></div>
    {{ $orders->links() }}
</div>
<style>.admin-card{background:white;border-radius:12px;padding:20px;}.table{font-size:13px;}.table a{color:var(--primary);text-decoration:none;}</style>
@endsection

