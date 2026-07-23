@extends('admin.layouts.admin')
@section('title', 'Pelanggan')
@section('content')
<div class="admin-card"><h4 class="fw-bold mb-3">Pelanggan</h4>
    <div class="table-responsive"><table class="table datatable"><thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Telp</th><th>Kota</th><th>Total Pesanan</th><th>Status</th><th>Bergabung</th></tr></thead>
        <tbody>@foreach($customers as $c)<tr><td>{{ $loop->iteration }}</td><td><img src="{{ $c->avatar_url }}" width="30" height="30" class="rounded-circle me-1"> {{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->phone ?? '-' }}</td><td>{{ $c->city ?? '-' }}</td><td>{{ $c->orders_count }}</td><td>{!! $c->status_label !!}</td><td>{{ $c->created_at->format('d/m/Y') }}</td></tr>@endforeach</tbody></table></div>
    {{ $customers->links() }}
</div>
<style>.admin-card{background:white;border-radius:12px;padding:20px;}.table{font-size:13px;}</style>
@endsection

