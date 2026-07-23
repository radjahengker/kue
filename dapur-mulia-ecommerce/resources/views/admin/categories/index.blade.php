@extends('admin.layouts.admin')
@section('title', 'Kategori')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="fw-bold">Kategori</h4><a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Tambah Kategori</a></div>
<div class="admin-card">
    <table class="table">
        <thead><tr><th>Nama</th><th>Slug</th><th>Induk</th><th>Produk</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>@forelse($categories as $c)<tr><td><strong>{{ $c->name }}</strong></td><td><code>{{ $c->slug }}</code></td><td>{{ $c->parent->name ?? '-' }}</td><td>{{ $c->products_count ?? $c->products->count() }}</td><td>{!! $c->status_label !!}</td><td><a href="{{ route('admin.categories.edit', $c->id) }}" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a><form action="{{ route('admin.categories.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button></form></td></tr>@empty<tr><td colspan="6" class="text-center py-4">Belum ada kategori</td></tr>@endforelse</tbody>
    </table>
    {{ $categories->links() }}
</div>
<style>.admin-card{background:white;border-radius:12px;padding:20px;box-shadow:0 2px 8px rgba(0,0,0,0.06);}.table{font-size:14px;}code{background:#f5f5f5;padding:2px 8px;border-radius:4px;}</style>
@endsection

