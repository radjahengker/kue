@extends('admin.layouts.admin')
@section('title', 'Produk')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="fw-bold">Produk</h4><a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Tambah Produk</a></div>
<div class="admin-card">
    <table class="table datatable">
        <thead><tr><th>#</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Diskon</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>@foreach($products as $p)<tr><td>{{ $loop->iteration }}</td><td><img src="{{ $p->image_url }}" width="50" height="50" style="object-fit:cover;border-radius:6px;"></td><td><strong>{{ $p->name }}</strong><br><small class="text-muted">{{ Str::limit($p->description, 50) }}</small></td><td>{{ $p->category->name ?? '-' }}</td><td>{{ $p->display_price }}</td><td>@if($p->has_discount)<span class="text-danger fw-bold">{{ $p->discount_formatted }}</span>@else - @endif</td><td>{!! $p->stock_label !!}</td><td>{!! $p->status_label !!}</td><td><a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a><form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk {{ $p->name }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></td></tr>@endforeach</tbody>
    </table>
    {{ $products->links() }}
</div>
<style>.admin-card{background:white;border-radius:12px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,0.06);}.table{font-size:13px;}</style>
@push('scripts')
<script>$(document).ready(function(){$('.datatable').DataTable({paging:false,info:false,order:[]});});</script>
@endpush
@endsection

