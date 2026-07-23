@extends('layouts.app')
@section('title', 'Wishlist - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Wishlist Saya</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item active">Wishlist</li></ol>
        </nav>
    </div>
</div>
<section class="section-padding">
    <div class="container">
        <div class="row g-4">
            @forelse($wishlistItems as $item)
            <div class="col-lg-3 col-md-4 col-6">
                @include('includes.product-card', ['product' => $item->product])
            </div>
            @empty
            <div class="col-12"><div class="text-center py-5"><i class="far fa-heart fa-4x text-muted mb-3"></i><h4>Wishlist Kosong</h4><p class="text-muted">Tambahkan produk favorit Anda ke wishlist.</p><a href="{{ route('products.index') }}" class="btn btn-primary">Jelajahi Produk</a></div></div>
            @endforelse
        </div>
        {{ $wishlistItems->links() }}
    </div>
</section>
<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.section-padding { padding: 60px 0; background: var(--cream-color); min-height: 80vh; }
</style>
@endsection

