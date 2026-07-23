@extends('layouts.app')
@section('title', 'Semua Produk - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Semua Produk</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Produk</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <h5 class="filter-title">Kategori</h5>
                    <div class="filter-list">
                        <a href="{{ route('products.index') }}" class="filter-item {{ !$categoryId ? 'active' : '' }}">Semua</a>
                        @foreach($categories as $cat)
                        <a href="{{ route('products.index', ['category' => $cat->id]) }}" class="filter-item {{ $categoryId == $cat->id ? 'active' : '' }}">
                            {{ $cat->name }} ({{ $cat->active_products_count }})
                        </a>
                        @endforeach
                    </div>

                    <h5 class="filter-title mt-4">Urutkan</h5>
                    <div class="filter-list">
                        <a href="{{ route('products.index', ['sort' => 'newest', 'category' => $categoryId]) }}" class="filter-item {{ $sortBy == 'newest' ? 'active' : '' }}">Terbaru</a>
                        <a href="{{ route('products.index', ['sort' => 'price_low', 'category' => $categoryId]) }}" class="filter-item {{ $sortBy == 'price_low' ? 'active' : '' }}">Harga Terendah</a>
                        <a href="{{ route('products.index', ['sort' => 'price_high', 'category' => $categoryId]) }}" class="filter-item {{ $sortBy == 'price_high' ? 'active' : '' }}">Harga Tertinggi</a>
                        <a href="{{ route('products.index', ['sort' => 'popular', 'category' => $categoryId]) }}" class="filter-item {{ $sortBy == 'popular' ? 'active' : '' }}">Terpopuler</a>
                        <a href="{{ route('products.index', ['sort' => 'rating', 'category' => $categoryId]) }}" class="filter-item {{ $sortBy == 'rating' ? 'active' : '' }}">Rating</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="row g-4">
                    @forelse($products as $product)
                    <div class="col-lg-4 col-md-4 col-6">
                        @include('includes.product-card', ['product' => $product])
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state text-center py-5">
                            <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                            <h4>Belum Ada Produk</h4>
                            <p class="text-muted">Belum ada produk yang tersedia saat ini.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
                <div class="mt-4">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.page-banner h1 { font-weight: 700; }
.page-banner .breadcrumb { background: none; padding: 0; margin: 10px 0 0; }
.page-banner .breadcrumb-item, .page-banner .breadcrumb-item a { color: rgba(255,255,255,0.8); text-decoration: none; }
.page-banner .breadcrumb-item.active { color: white; }
.page-banner .breadcrumb-item+.breadcrumb-item::before { color: rgba(255,255,255,0.5); }
.filter-sidebar { background: white; border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-sm); position: sticky; top: 100px; }
.filter-title { font-size: 16px; font-weight: 600; margin-bottom: 15px; }
.filter-list { display: flex; flex-direction: column; gap: 8px; }
.filter-item { padding: 8px 12px; border-radius: 6px; color: var(--text-gray); text-decoration: none; font-size: 14px; transition: var(--transition); }
.filter-item:hover, .filter-item.active { background: var(--cream-color); color: var(--primary-color); font-weight: 500; }
.empty-state { background: white; border-radius: var(--radius-md); padding: 40px; box-shadow: var(--shadow-sm); }
</style>
@endsection

