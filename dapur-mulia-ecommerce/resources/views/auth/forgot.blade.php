@extends('layouts.app')
@section('title', 'Lupa Password - Dapur Mulia')
@section('content')
<div class="auth-section">
    <div class="auth-card">
        <div class="text-center mb-4"><i class="fas fa-lock fa-3x text-primary mb-3"></i><h4>Lupa Password</h4><p class="text-muted">Masukkan email Anda untuk reset password</p></div>
        <form method="POST" action="{{ route('password.email') }}">@csrf
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required placeholder="email@anda.com"></div>
            <button type="submit" class="btn btn-primary w-100 btn-lg">Kirim Link Reset</button>
        </form>
        @if(session('status'))<div class="alert alert-success mt-3">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger mt-3">{{ $errors->first() }}</div>@endif
        <div class="text-center mt-3"><a href="{{ route('login') }}">Kembali ke Login</a></div>
    </div>
</div>
<style>
.auth-section{min-height:80vh;display:flex;align-items:center;justify-content:center;padding:60px 0;background:var(--cream-color);}
.auth-card{background:white;padding:40px;border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,0.08);width:100%;max-width:450px;}
.form-control{border:2px solid #eee;border-radius:10px;padding:12px;}.form-control:focus{border-color:var(--primary-color);box-shadow:none;}
</style>
@endsection

