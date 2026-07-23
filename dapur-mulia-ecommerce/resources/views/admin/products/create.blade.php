@extends('admin.layouts.admin')
@section('title', 'Tambah Produk')
@section('content')
<div class="admin-card">
    <h4 class="fw-bold mb-4">Tambah Produk Baru</h4>
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Nama Produk *</label><input type="text" name="name" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Kategori *</label><select name="category_id" class="form-select" required>@foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach</select></div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4"></textarea></div>
            <div class="col-md-4"><label class="form-label">Harga *</label><input type="number" name="price" class="form-control" step="0.01" required></div>
            <div class="col-md-4"><label class="form-label">Harga Diskon</label><input type="number" name="discount_price" class="form-control" step="0.01"></div>
            <div class="col-md-4"><label class="form-label">Stok *</label><input type="number" name="stock" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Berat (gram)</label><input type="number" name="weight" class="form-control" step="0.01"></div>
            <div class="col-md-4"><label class="form-label">Satuan</label><input type="text" name="unit" class="form-control" value="pcs"></div>
            <div class="col-md-4"><label class="form-label">Gambar Utama</label><input type="file" name="image" class="form-control" accept="image/*"></div>
            <div class="col-md-4"><div class="form-check mt-4"><input type="checkbox" name="is_featured" value="1" class="form-check-input" id="feat"><label class="form-check-label" for="feat">Produk Unggulan</label></div></div>
            <div class="col-md-4"><div class="form-check mt-4"><input type="checkbox" name="is_popular" value="1" class="form-check-input" id="pop"><label class="form-check-label" for="pop">Produk Populer</label></div></div>
            <div class="col-md-4"><div class="form-check mt-4"><input type="checkbox" name="is_new" value="1" class="form-check-input" id="new" checked><label class="form-check-label" for="new">Produk Baru</label></div></div>
            <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option><option value="draft">Draft</option></select></div>
            <div class="col-12"><button type="submit" class="btn btn-primary">Simpan</button><a href="{{ route('admin.products.index') }}" class="btn btn-secondary ms-2">Batal</a></div>
        </div>
    </form>
</div>
<style>.admin-card{background:white;border-radius:12px;padding:25px;box-shadow:0 2px 8px rgba(0,0,0,0.06);}.form-label{font-weight:500;font-size:13px;}.form-control,.form-select{border:2px solid #eee;border-radius:8px;padding:10px;}.form-control:focus,.form-select:focus{border-color:var(--primary);box-shadow:none;}</style>
@endsection

