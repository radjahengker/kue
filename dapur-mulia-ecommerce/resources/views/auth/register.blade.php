@extends('layouts.app')
@section('title', 'Daftar - Dapur Mulia')
@section('content')
<div class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="auth-card">
                    <div class="auth-header text-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Dapur Mulia" height="50" onerror="this.style.display='none'">
                        <h3>Buat Akun Baru</h3>
                        <p>Daftar untuk mulai berbelanja</p>
                    </div>
                    <div class="auth-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Nama Lengkap">
                                </div>
                                @error('name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="nama@email.com">
                                </div>
                                @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No. Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="0812xxxx">
                                </div>
                                @error('phone') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="Min. 8 karakter">
                                </div>
                                @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg mb-3">Daftar</button>
                            <div class="text-center">
                                <span class="text-muted">Sudah punya akun?</span>
                                <a href="{{ route('login') }}" class="register-link">Login</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.auth-section { min-height: 100vh; display: flex; align-items: center; background: linear-gradient(135deg, #FFF8F0 0%, #fff 100%); padding: 80px 0; }
.auth-card { background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); overflow: hidden; }
.auth-header { padding: 40px 40px 20px; }
.auth-header h3 { font-weight: 700; margin-top: 15px; }
.auth-header p { color: var(--text-gray); }
.auth-body { padding: 0 40px 40px; }
.auth-body .form-label { font-weight: 500; font-size: 14px; }
.auth-body .input-group-text { background: var(--cream-color); border: 2px solid #eee; color: var(--primary-color); }
.auth-body .form-control { border-radius: 0 8px 8px 0; border: 2px solid #eee; padding: 12px; }
.auth-body .form-control:focus { border-color: var(--primary-color); box-shadow: none; }
.register-link { color: var(--primary-color); text-decoration: none; font-weight: 600; }
.register-link:hover { color: var(--primary-dark); }
</style>
@endsection

