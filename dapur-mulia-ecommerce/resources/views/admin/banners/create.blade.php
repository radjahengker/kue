@extends('admin.layouts.admin')
@section('title', 'Tambah Banner')
@section('content')
<div class="admin-card"><h4 class="fw-bold mb-4">Tambah Banner</h4>
<form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">@csrf
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Judul</label><input type="text" name="title" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Subjudul</label><input type="text" name="subtitle" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Teks Tombol</label><input type="text" name="btn_text" class="form-control" value="Belanja Sekarang"></div>
        <div class="col-md-6"><label class="form-label">Link Tombol</label><input type="text" name="btn_link" class="form-control" value="{{ route('products.index') }}"></div>
        <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" name="sort_order" class="form-control" value="0"></div>
        <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
        <div class="col-md-4"><label class="form-label">Gambar (1920x600)</label><input type="file" name="image" class="form-control" required></div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Simpan</button><a href="{{ route('admin.banners.index') }}" class="btn btn-secondary ms-2">Batal</a></div>
    </div>
</form></div>
<style>.admin-card{background:white;border-radius:12px;padding:25px;}.form-label{font-weight:500;font-size:13px;}.form-control,.form-select{border:2px solid #eee;border-radius:8px;padding:10px;}.form-control:focus,.form-select:focus{border-color:var(--primary);box-shadow:none;}</style>
@endsection

