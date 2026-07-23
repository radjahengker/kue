@extends('admin.layouts.admin')
@section('title', 'Edit Banner')
@section('content')
<div class="admin-card"><h4 class="fw-bold mb-4">Edit Banner</h4>
<form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Judul</label><input type="text" name="title" class="form-control" value="{{ $banner->title }}"></div>
        <div class="col-md-6"><label class="form-label">Subjudul</label><input type="text" name="subtitle" class="form-control" value="{{ $banner->subtitle }}"></div>
        <div class="col-md-6"><label class="form-label">Teks Tombol</label><input type="text" name="btn_text" class="form-control" value="{{ $banner->btn_text }}"></div>
        <div class="col-md-6"><label class="form-label">Link Tombol</label><input type="text" name="btn_link" class="form-control" value="{{ $banner->btn_link }}"></div>
        <div class="col-md-4"><label class="form-label">Urutan</label><input type="number" name="sort_order" class="form-control" value="{{ $banner->sort_order }}"></div>
        <div class="col-md-4"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active" {{ $banner->status=='active'?'selected':'' }}>Active</option><option value="inactive" {{ $banner->status=='inactive'?'selected':'' }}>Inactive</option></select></div>
        <div class="col-md-4"><label class="form-label">Gambar</label><input type="file" name="image" class="form-control">@if($banner->image)<br><img src="{{ $banner->image_url }}" height="80" class="mt-1 rounded">@endif</div>
        <div class="col-12"><button type="submit" class="btn btn-primary">Update</button><a href="{{ route('admin.banners.index') }}" class="btn btn-secondary ms-2">Batal</a></div>
    </div>
</form></div>
<style>.admin-card{background:white;border-radius:12px;padding:25px;}</style>
@endsection

