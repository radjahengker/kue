@extends('layouts.app')
@section('title', 'Ulasan Saya - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Ulasan Saya</h1>
    </div>
</div>
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="dashboard-sidebar">
                    <div class="sidebar-menu">
                        <a href="{{ route('customer.dashboard') }}" class="menu-item"><i class="fas fa-home"></i> Dashboard</a>
                        <a href="{{ route('customer.profile') }}" class="menu-item"><i class="fas fa-user"></i> Profil</a>
                        <a href="{{ route('customer.orders') }}" class="menu-item"><i class="fas fa-shopping-bag"></i> Pesanan</a>
                        <a href="{{ route('customer.wishlist') }}" class="menu-item"><i class="fas fa-heart"></i> Wishlist</a>
                        <a href="{{ route('customer.reviews') }}" class="menu-item active"><i class="fas fa-star"></i> Ulasan</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="dashboard-card">
                    <h5>Ulasan Produk</h5>
                    @forelse($reviews as $review)
                    <div class="review-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong>{{ $review->product->name ?? 'Produk' }}</strong>
                                <div class="text-warning">{!! $review->rating_stars !!}</div>
                            </div>
                            <small class="text-muted">{{ $review->created_at->diffForHumans() }} | {!! $review->status_label !!}</small>
                        </div>
                        <p class="mt-2 mb-0">{{ $review->review ?? 'Tidak ada komentar' }}</p>
                    </div>
                    @empty
                    <p class="text-center py-5 text-muted">Belum ada ulasan.</p>
                    @endforelse
                    {{ $reviews->links() }}
                </div>
            </div>
        </div>
    </div>
</section>
<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.section-padding { padding: 60px 0; background: var(--cream-color); min-height: 80vh; }
.dashboard-sidebar { background: white; border-radius: var(--radius-md); overflow: hidden; }
.sidebar-menu { display: flex; flex-direction: column; }
.menu-item { padding: 12px 20px; color: var(--text-dark); text-decoration: none; border-left: 3px solid transparent; }
.menu-item:hover, .menu-item.active { background: var(--cream-color); color: var(--primary-color); border-left-color: var(--primary-color); }
.menu-item i { width: 20px; margin-right: 10px; }
.dashboard-card { background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); padding: 25px; }
.review-card { border: 1px solid #eee; padding: 15px; border-radius: 8px; margin-bottom: 12px; }
</style>
@endsection

