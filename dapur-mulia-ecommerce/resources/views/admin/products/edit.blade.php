@extends('admin.layouts.admin')
@section('title', 'Edit Produk')
@section('content')
<div class="admin-card">
    <h4 class="fw-bold mb-4">Edit Produk: {{ $product->name }}</h4>
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-8"><label class="form-label">Nama Produk</label><input type="text" name="name" class="form-control" value="{{ $product->name }}" required></div>
            <div class="col-md-4"><label class="form-label">Kategori</label><select name="category_id" class="form-select" required>@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ $product->category_id==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach</select></div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea></div>
            <div class="col-md-3"><label class="form-label">Harga</label><input type="number" name="price" class="form-control" step="0.01" value="{{ $product->price }}" required></div>
            <div class="col-md-3"><label class="form-label">Harga Diskon</label><input type="number" name="discount_price" class="form-control" step="0.01" value="{{ $product->discount_price }}"></div>
            <div class="col-md-3"><label class="form-label">Stok</label><input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required></div>
            <div class="col-md-3"><label class="form-label">Berat</label><input type="number" name="weight" class="form-control" step="0.01" value="{{ $product->weight }}"></div>
            <div class="col-md-4"><label class="form-label">Gambar</label><input type="file" name="image" class="form-control">@if($product->image)<br><img src="{{ $product->image_url }}" height="80" class="mt-1 rounded">@endif</div>
            <div class="col-md-2"><div class="form-check mt-4"><input type="checkbox" name="is_featured" value="1" class="form-check-input" id="feat" {{ $product->is_featured?'checked':'' }}><label class="form-check-label" for="feat">Unggulan</label></div></div>
            <div class="col-md-2"><div class="form-check mt-4"><input type="checkbox" name="is_popular" value="1" class="form-check-input" id="pop" {{ $product->is_popular?'checked':'' }}><label class="form-check-label" for="pop">Populer</label></div></div>
            <div class="col-md-2"><div class="form-check mt-4"><input type="checkbox" name="is_new" value="1" class="form-check-input" id="new" {{ $product->is_new?'checked':'' }}><label class="form-check-label" for="new">Baru</label></div></div>
            <div class="col-md-2"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active" {{ $product->status=='active'?'selected':'' }}>Active</option><option value="inactive" {{ $product->status=='inactive'?'selected':'' }}>Inactive</option><option value="draft" {{ $product->status=='draft'?'selected':'' }}>Draft</option></select></div>
            <div class="col-12"><button type="submit" class="btn btn-primary">Update</button><a href="{{ route('admin.products.index') }}" class="btn btn-secondary ms-2">Batal</a></div>
        </div>
    </form>
</div>
<style>.admin-card{background:white;border-radius:12px;padding:25px;box-shadow:0 2px 8px rgba(0,0,0,0.06);}.form-label{font-weight:500;font-size:13px;}</style>
@endsection

