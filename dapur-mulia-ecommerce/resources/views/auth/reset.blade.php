@extends('layouts.app')
@section('title', 'Reset Password - Dapur Mulia')
@section('content')
<div class="auth-section">
    <div class="auth-card">
        <div class="text-center mb-4"><i class="fas fa-key fa-3x text-primary mb-3"></i><h4>Reset Password</h4><p class="text-muted">Buat password baru Anda</p></div>
        <form method="POST" action="{{ route('password.update') }}">@csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="{{ $email ?? old('email') }}"></div>
            <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" required min="8"></div>
            <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button type="submit" class="btn btn-primary w-100 btn-lg">Reset Password</button>
        </form>
        @if($errors->any())<div class="alert alert-danger mt-3">{{ $errors->first() }}</div>@endif
    </div>
</div>
<style>
.auth-section{min-height:80vh;display:flex;align-items:center;justify-content:center;padding:60px 0;background:var(--cream-color);}
.auth-card{background:white;padding:40px;border-radius:20px;box-shadow:0 4px 20px rgba(0,0,0,0.08);width:100%;max-width:450px;}
.form-control{border:2px solid #eee;border-radius:10px;padding:12px;}.form-control:focus{border-color:var(--primary-color);box-shadow:none;}
</style>
@endsection

