@extends('layouts.app')
@section('title', '404 - Halaman Tidak Ditemukan')
@section('content')
<div class="error-section">
    <div class="error-card text-center">
        <div class="error-code">404</div>
        <h3>Halaman Tidak Ditemukan</h3>
        <p class="text-muted">Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
        <a href="{{ route('home') }}" class="btn btn-primary btn-lg"><i class="fas fa-home me-2"></i>Kembali ke Beranda</a>
    </div>
</div>
<style>
.error-section{min-height:70vh;display:flex;align-items:center;justify-content:center;padding:60px 0;background:var(--cream-color);}
.error-card{background:white;padding:60px;border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,0.08);max-width:500px;}
.error-code{font-size:120px;font-weight:800;color:var(--primary-color);line-height:1;margin-bottom:20px;}
</style>
@endsection

