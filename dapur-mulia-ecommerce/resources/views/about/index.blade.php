@extends('layouts.app')
@section('title', 'Tentang Kami - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Tentang Dapur Mulia</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active">Tentang</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="{{ asset('images/about-us.png') }}" alt="Tentang Dapur Mulia" class="img-fluid rounded-4 shadow-lg" onerror="this.src='https://placehold.co/600x500/FF7A00/ffffff?text=Dapur+Mulia'">
            </div>
            <div class="col-lg-6">
                <span class="section-subtitle">Cerita Kami</span>
                <h2 class="section-title text-start">Manisnya Tradisi,<br>Modernnya Penyajian</h2>
                <p>Dapur Mulia adalah UMKM yang berdedikasi untuk menyajikan berbagai macam kue tradisional dan modern berkualitas premium. Berdiri di Aceh Utara, kami menggabungkan resep tradisional warisan leluhur dengan sentuhan modern dalam penyajian.</p>
                <p>Setiap produk kami dibuat dengan bahan-bahan berkualitas terbaik, higienis, dan dengan cinta. Kami melayani pemesanan untuk acara spesial, hampers, oleh-oleh, dan kebutuhan sehari-hari.</p>
                <div class="row g-3 mt-4">
                    <div class="col-4"><div class="about-stat"><h3 class="stat-number">100+</h3><p>Produk</p></div></div>
                    <div class="col-4"><div class="about-stat"><h3 class="stat-number">500+</h3><p>Pelanggan</p></div></div>
                    <div class="col-4"><div class="about-stat"><h3 class="stat-number">50+</h3><p>Varian Kue</p></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-cream">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Alamat</span>
            <h2 class="section-title">Kunjungi Toko Kami</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.123!2d97.123!3d5.123!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMDcnMjIuOCJOIDk3wrAwNyc0NC40IkU!5e0!3m2!1sid!2sid!4v1" width="100%" height="400" style="border:0;border-radius:12px;" allowfullscreen="" loading="lazy"></iframe>
                </div>
                <div class="text-center mt-4">
                    <p><i class="fas fa-map-marker-alt text-primary me-2"></i>Geulumpang Sulu Barat, Kecamatan Dewantara, Kabupaten Aceh Utara, Aceh, Indonesia</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281271273063' }}" class="btn btn-success"><i class="fab fa-whatsapp me-2"></i>WhatsApp</a>
                        <a href="https://www.tiktok.com/{{ $settings['tiktok_username'] ?? '@dapurmulia' }}" class="btn btn-dark"><i class="fab fa-tiktok me-2"></i>TikTok</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

