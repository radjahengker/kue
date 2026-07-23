@extends('layouts.app')
@section('title', 'Profil - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Profil Saya</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Profil</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="dashboard-sidebar">
                    <div class="user-info text-center p-4">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="user-avatar">
                        <h5 class="mt-3">{{ $user->name }}</h5>
                        <small class="text-muted">{{ $user->email }}</small>
                    </div>
                    <div class="sidebar-menu">
                        <a href="{{ route('customer.dashboard') }}" class="menu-item"><i class="fas fa-home"></i> Dashboard</a>
                        <a href="{{ route('customer.profile') }}" class="menu-item active"><i class="fas fa-user"></i> Profil</a>
                        <a href="{{ route('customer.orders') }}" class="menu-item"><i class="fas fa-shopping-bag"></i> Pesanan</a>
                        <a href="{{ route('customer.wishlist') }}" class="menu-item"><i class="fas fa-heart"></i> Wishlist</a>
                        <a href="{{ route('customer.reviews') }}" class="menu-item"><i class="fas fa-star"></i> Ulasan</a>
                        <a href="{{ route('logout') }}" class="menu-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="dashboard-card">
                    <h5>Informasi Profil</h5>
                    <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Foto Profil</label>
                                <input type="file" name="avatar" class="form-control" accept="image/*">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kota</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city', $user->city) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Provinsi</label>
                                <input type="text" name="province" class="form-control" value="{{ old('province', $user->province) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kode Pos</label>
                                <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code', $user->postal_code) }}">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="dashboard-card mt-4">
                    <h5>Ubah Password</h5>
                    <form action="{{ route('customer.password.update') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Password Saat Ini</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password" class="form-control" required min="8">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Update Password</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.page-banner h1 { font-weight: 700; }
.section-padding { padding: 60px 0; background: var(--cream-color); min-height: 80vh; }
.dashboard-sidebar { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow: hidden; position: sticky; top: 100px; }
.user-avatar { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary-color); }
.sidebar-menu { display: flex; flex-direction: column; }
.menu-item { padding: 12px 20px; color: var(--text-dark); text-decoration: none; transition: var(--transition); border-left: 3px solid transparent; }
.menu-item:hover, .menu-item.active { background: var(--cream-color); color: var(--primary-color); border-left-color: var(--primary-color); }
.menu-item i { width: 20px; margin-right: 10px; }
.dashboard-card { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: 25px; }
.dashboard-card h5 { font-weight: 600; margin-bottom: 20px; }
.form-label { font-weight: 500; font-size: 13px; }
.form-control { border: 2px solid #eee; border-radius: 8px; padding: 12px; }
.form-control:focus { border-color: var(--primary-color); box-shadow: none; }
</style>
@endsection

