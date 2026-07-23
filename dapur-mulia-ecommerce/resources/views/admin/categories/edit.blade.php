@extends('admin.layouts.admin')
@section('title', 'Edit Kategori')
@section('content')
<div class="admin-card"><h4 class="fw-bold mb-4">Edit Kategori</h4>
<form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama Kategori</label><input type="text" name="name" class="form-control" value="{{ $category->name }}" required></div>
        <div class="col-md-6"><label class="form-label">Induk Kategori</label><select name="parent_id" class="form-select"><option value="">Tidak ada induk</option>@foreach($parentCategories as $cat)<option value="{{ $cat->id }}" {{ $category->parent_id==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Icon</label><input type="text" name="icon" class="form-control" value="{{ $category->icon }}"></div>
        <div class="col-md-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" class="form-control" value="{{ $category->sort_order }}"></div>
        <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active" {{ $category->status=='active'?'selected':'' }}>Active</option><option value="inactive" {{ $category->status=='inactive'?'selected':'' }}>Inactive</option></select></div>
        <div class="col-md-6"><label class="form-label">Gambar</label><input type="file" name="image" class="form-control">@if($category->image)<br><img src="{{ $category->image_url }}" height="60" class="mt-1">@endif</div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Update</button><a href="{{ route('admin.categories.index') }}" class="btn btn-secondary ms-2">Batal</a></div>
    </div>
</form></div>
<style>.admin-card{background:white;border-radius:12px;padding:25px;}</style>
@endsection

