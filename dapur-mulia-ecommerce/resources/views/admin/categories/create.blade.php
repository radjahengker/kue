@extends('admin.layouts.admin')
@section('title', 'Tambah Kategori')
@section('content')
<div class="admin-card"><h4 class="fw-bold mb-4">Tambah Kategori</h4>
<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">@csrf
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama Kategori</label><input type="text" name="name" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Induk Kategori</label><select name="parent_id" class="form-select"><option value="">Tidak ada induk</option>@foreach($parentCategories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Icon (Font Awesome)</label><input type="text" name="icon" class="form-control" placeholder="fa-cookie-bite"></div>
        <div class="col-md-3"><label class="form-label">Urutan</label><input type="number" name="sort_order" class="form-control" value="0"></div>
        <div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
        <div class="col-md-6"><label class="form-label">Gambar</label><input type="file" name="image" class="form-control"></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Simpan</button><a href="{{ route('admin.categories.index') }}" class="btn btn-secondary ms-2">Batal</a></div>
    </div>
</form></div>
<style>.admin-card{background:white;border-radius:12px;padding:25px;}</style>
@endsection

