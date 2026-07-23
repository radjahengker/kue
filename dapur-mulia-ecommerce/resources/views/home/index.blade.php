@extends('layouts.app')
@section('title', 'Dapur Mulia - Kue Tradisional & Modern Khas Aceh')
@section('content')

<!-- Hero Slider -->
<section class="hero-section">
    <div id="heroSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero-slide" style="background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 50%, #FFB86C 100%);">
                    <div class="container">
                        <div class="row align-items-center min-vh-60">
                            <div class="col-lg-6">
                                <span class="hero-badge">Kue Tradisional</span>
                                <h1 class="hero-title">Manisnya Tradisi,<br>Modernnya Penyajian</h1>
                                <p class="hero-desc">Nikmati berbagai macam kue tradisional dan modern khas Aceh dengan cita rasa autentik dan kualitas premium.</p>
                                <div class="hero-actions">
                                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg hero-btn">Belanja Sekarang</a>
                                    <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg hero-btn-outline">Pelajari Lebih</a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center d-none d-lg-block">
                                <img src="{{ asset('images/hero-1.png') }}" alt="Kue Tradisional" class="hero-img" onerror="this.src='https://placehold.co/500x400/FF7A00/ffffff?text=Kue+Tradisional'">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide" style="background: linear-gradient(135deg, #E66E00 0%, #FF7A00 50%, #FF9A3E 100%);">
                    <div class="container">
                        <div class="row align-items-center min-vh-60">
                            <div class="col-lg-6">
                                <span class="hero-badge">Promo Spesial</span>
                                <h1 class="hero-title">Diskon Hingga 50%<br>Untuk Pembelian Pertama</h1>
                                <p class="hero-desc">Dapatkan penawaran spesial untuk pelanggan baru. Belanja lebih hemat dengan berbagai promo menarik setiap minggunya.</p>
                                <div class="hero-actions">
                                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg hero-btn">Lihat Promo</a>
                                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg hero-btn-outline">Daftar Sekarang</a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center d-none d-lg-block">
                                <img src="{{ asset('images/hero-2.png') }}" alt="Promo Spesial" class="hero-img" onerror="this.src='https://placehold.co/500x400/E66E00/ffffff?text=Promo+Spesial'">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-slide" style="background: linear-gradient(135deg, #FF8C33 0%, #FF7A00 50%, #E66E00 100%);">
                    <div class="container">
                        <div class="row align-items-center min-vh-60">
                            <div class="col-lg-6">
                                <span class="hero-badge">Oleh-Oleh Khas Aceh</span>
                                <h1 class="hero-title">Hampers & Oleh-Oleh<br>Terlengkap</h1>
                                <p class="hero-desc">Tersedia berbagai pilihan hampers dan oleh-oleh khas Aceh yang cocok untuk acara spesial dan buah tangan.</p>
                                <div class="hero-actions">
                                    <a href="{{ route('products.category', 'hampers') }}" class="btn btn-light btn-lg hero-btn">Lihat Hampers</a>
                                    <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg hero-btn-outline">Hubungi Kami</a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center d-none d-lg-block">
                                <img src="{{ asset('images/hero-3.png') }}" alt="Hampers" class="hero-img" onerror="this.src='https://placehold.co/500x400/FF8C33/ffffff?text=Hampers'">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Categories Section -->
<section class="section-padding bg-cream">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Kategori Produk</span>
            <h2 class="section-title">Jelajahi Kategori</h2>
            <p class="section-desc">Temukan berbagai pilihan produk kami berdasarkan kategori</p>
        </div>
        <div class="row g-3">
            @foreach($categories as $category)
            <div class="col-lg-2 col-md-4 col-6">
                <a href="{{ route('products.category', $category->slug) }}" class="category-card">
                    <div class="category-icon">
                        <i class="fas {{ $category->icon ?? 'fa-cookie-bite' }}"></i>
                    </div>
                    <h5 class="category-name">{{ $category->name }}</h5>
                    <span class="category-count">{{ $category->active_products_count }} Produk</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="section-padding">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Produk Pilihan</span>
            <h2 class="section-title">Produk Unggulan</h2>
            <p class="section-desc">Koleksi produk terbaik pilihan kami untuk Anda</p>
        </div>
        <div class="row g-4">
            @foreach($featuredProducts as $product)
            <div class="col-lg-3 col-md-4 col-6">
                @include('includes.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="btn btn-primary btn-lg">Lihat Semua Produk</a>
        </div>
    </div>
</section>

<!-- Discount Products -->
<section class="section-padding bg-cream">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Promo</span>
            <h2 class="section-title">Produk Diskon</h2>
            <p class="section-desc">Jangan lewatkan penawaran spesial untuk produk-produk terbaik</p>
        </div>
        <div class="row g-4">
            @foreach($discountProducts as $product)
            <div class="col-lg-3 col-md-4 col-6">
                @include('includes.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="{{ asset('images/about-us.png') }}" alt="Tentang Dapur Mulia" class="img-fluid rounded-4 shadow-lg" onerror="this.src='https://placehold.co/600x500/FF7A00/ffffff?text=Dapur+Mulia'">
            </div>
            <div class="col-lg-6">
                <span class="section-subtitle">Tentang Kami</span>
                <h2 class="section-title text-start">Dapur Mulia - <br>Manisnya Tradisi, Modernnya Penyajian</h2>
                <p class="about-text">Dapur Mulia adalah UMKM yang berdedikasi untuk menyajikan berbagai macam kue tradisional dan modern berkualitas premium. Berdiri di Aceh Utara, kami menggabungkan resep tradisional warisan leluhur dengan sentuhan modern dalam penyajian.</p>
                <p class="about-text">Setiap produk kami dibuat dengan bahan-bahan berkualitas terbaik, higienis, dan dengan cinta. Kami melayani pemesanan untuk acara spesial, hampers, oleh-oleh, dan kebutuhan sehari-hari.</p>
                <div class="row g-3 mt-4">
                    <div class="col-sm-4">
                        <div class="about-stat">
                            <h3 class="stat-number">100+</h3>
                            <p class="stat-label">Produk</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="about-stat">
                            <h3 class="stat-number">500+</h3>
                            <p class="stat-label">Pelanggan</p>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="about-stat">
                            <h3 class="stat-number">50+</h3>
                            <p class="stat-label">Varian Kue</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('about') }}" class="btn btn-primary btn-lg">Pelajari Lebih Lanjut</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Products -->
<section class="section-padding bg-cream">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Terpopuler</span>
            <h2 class="section-title">Produk Paling Laris</h2>
            <p class="section-desc">Produk favorit yang paling banyak dibeli pelanggan</p>
        </div>
        <div class="row g-4">
            @foreach($popularProducts as $product)
            <div class="col-lg-3 col-md-4 col-6">
                @include('includes.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- New Products -->
<section class="section-padding">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Terbaru</span>
            <h2 class="section-title">Produk Baru</h2>
            <p class="section-desc">Koleksi terbaru dari Dapur Mulia</p>
        </div>
        <div class="row g-4">
            @foreach($newProducts as $product)
            <div class="col-lg-3 col-md-4 col-6">
                @include('includes.product-card', ['product' => $product])
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section-padding bg-gradient-orange text-white">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="hero-badge">Mengapa Kami</span>
            <h2 class="section-title text-white">Kenapa Memilih Dapur Mulia?</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-leaf"></i></div>
                    <h4>Bahan Berkualitas</h4>
                    <p>Menggunakan bahan-bahan segar dan berkualitas premium</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-hand-holding-heart"></i></div>
                    <h4>Dibuat dengan Cinta</h4>
                    <p>Setiap produk dibuat dengan penuh cinta dan higienis</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-truck"></i></div>
                    <h4>Pengiriman Cepat</h4>
                    <p>Pengiriman cepat dan aman ke seluruh Indonesia</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-thumbs-up"></i></div>
                    <h4>Kualitas Terjamin</h4>
                    <p>Kualitas produk terjamin dan higienis</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="section-padding">
    <div class="container">
        <div class="section-header text-center mb-5">
            <span class="section-subtitle">Testimoni</span>
            <h2 class="section-title">Apa Kata Pelanggan</h2>
        </div>
        <div class="owl-carousel testimonial-carousel">
            @forelse($testimonials as $testimonial)
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    @for($i=0; $i<5; $i++)
                        <i class="fas fa-star {{ $i < $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                    @endfor
                </div>
                <p class="testimonial-text">"{{ $testimonial->content }}"</p>
                <div class="testimonial-author">
                    <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="testimonial-avatar">
                    <div>
                        <h6 class="mb-0">{{ $testimonial->name }}</h6>
                        <small>{{ $testimonial->position ?? 'Pelanggan' }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="fas fa-star fa-3x text-muted mb-3"></i>
                <p>Belum ada testimoni</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="section-padding bg-cream">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="section-subtitle">Kontak</span>
                <h2 class="section-title text-start">Hubungi Kami</h2>
                <p class="mb-4">Punya pertanyaan atau ingin memesan? Jangan ragu untuk menghubungi kami.</p>
                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <i class="fab fa-whatsapp"></i>
                        <div>
                            <h6>WhatsApp</h6>
                            <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281271273063' }}">0812-7127-3063</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fab fa-tiktok"></i>
                        <div>
                            <h6>TikTok</h6>
                            <span>{{ $settings['tiktok_username'] ?? '@dapurmulia' }}</span>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h6>Alamat</h6>
                            <span>Geulumpang Sulu Barat, Kec. Dewantara, Kab. Aceh Utara, Aceh</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact-form-card">
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="col-md-6">
                                <input type="tel" name="phone" class="form-control" placeholder="No. Telepon">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="subject" class="form-control" placeholder="Subjek">
                            </div>
                            <div class="col-12">
                                <textarea name="message" class="form-control" rows="4" placeholder="Pesan Anda..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 btn-lg">Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-card">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3 class="newsletter-title">Dapatkan Info Promo Terbaru!</h3>
                    <p class="newsletter-desc mb-0">Berlangganan newsletter kami untuk mendapatkan informasi produk terbaru dan promo spesial.</p>
                </div>
                <div class="col-lg-6">
                    <form action="{{ route('newsletter') }}" method="POST" class="newsletter-form">
                        @csrf
                        <div class="input-group">
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="Masukkan email Anda" required>
                            <button type="submit" class="btn btn-primary btn-lg">Berlangganan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section { margin-top: 0; }
.hero-slide { min-height: 85vh; display: flex; align-items: center; }
.min-vh-60 { min-height: 70vh; }
.hero-badge { display: inline-block; background: rgba(255,255,255,0.2); color: white; padding: 6px 20px; border-radius: 50px; font-size: 14px; font-weight: 500; margin-bottom: 20px; backdrop-filter: blur(10px); }
.hero-title { color: white; font-size: 52px; font-weight: 800; line-height: 1.2; margin-bottom: 20px; text-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.hero-desc { color: rgba(255,255,255,0.9); font-size: 18px; line-height: 1.8; margin-bottom: 30px; max-width: 500px; }
.hero-actions { display: flex; gap: 15px; flex-wrap: wrap; }
.hero-btn { border-radius: 50px; padding: 12px 36px; font-weight: 600; }
.hero-btn-outline { border-radius: 50px; padding: 12px 36px; font-weight: 600; }
.hero-img { max-width: 100%; height: auto; filter: drop-shadow(0 10px 40px rgba(0,0,0,0.2)); animation: float 6s ease-in-out infinite; }
.carousel-indicators button { width: 12px; height: 12px; border-radius: 50%; margin: 0 6px; }
.carousel-control-prev, .carousel-control-next { width: 60px; height: 60px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.2); border-radius: 50%; backdrop-filter: blur(10px); }
.carousel-control-prev { left: 30px; }
.carousel-control-next { right: 30px; }
.section-padding { padding: 80px 0; }
.bg-cream { background: var(--cream-color); }
.bg-gradient-orange { background: linear-gradient(135deg, #FF7A00 0%, #E66E00 100%); }
.section-subtitle { display: inline-block; color: var(--primary-color); font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; }
.section-title { font-size: 36px; font-weight: 700; margin-bottom: 15px; }
.section-desc { color: var(--text-gray); max-width: 550px; margin: 0 auto; }
.category-card { display: block; text-align: center; padding: 30px 20px; background: white; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); transition: var(--transition); text-decoration: none; }
.category-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
.category-icon { width: 60px; height: 60px; background: var(--cream-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px; font-size: 24px; color: var(--primary-color); transition: var(--transition); }
.category-card:hover .category-icon { background: var(--primary-color); color: white; }
.category-name { font-size: 14px; font-weight: 600; color: var(--text-dark); margin-bottom: 5px; }
.category-count { font-size: 12px; color: var(--text-light); }
.about-text { color: var(--text-gray); line-height: 1.8; margin-bottom: 15px; }
.about-stat { text-align: center; padding: 20px; background: var(--cream-color); border-radius: var(--radius-md); }
.stat-number { font-size: 28px; font-weight: 700; color: var(--primary-color); margin-bottom: 5px; }
.stat-label { font-size: 14px; color: var(--text-gray); margin-bottom: 0; }
.why-card { text-align: center; padding: 30px 20px; background: rgba(255,255,255,0.1); border-radius: var(--radius-md); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.2); transition: var(--transition); }
.why-card:hover { background: rgba(255,255,255,0.2); transform: translateY(-5px); }
.why-icon { width: 70px; height: 70px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 30px; }
.why-card h4 { color: white; font-size: 18px; margin-bottom: 10px; }
.why-card p { color: rgba(255,255,255,0.8); font-size: 14px; margin-bottom: 0; }
.testimonial-carousel .owl-stage { display: flex; }
.testimonial-card { background: white; padding: 30px; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); margin: 10px; }
.testimonial-stars { margin-bottom: 15px; font-size: 18px; }
.testimonial-text { color: var(--text-gray); line-height: 1.8; font-style: italic; margin-bottom: 20px; }
.testimonial-author { display: flex; align-items: center; gap: 12px; }
.testimonial-avatar { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
.contact-info-list { display: flex; flex-direction: column; gap: 20px; }
.contact-info-item { display: flex; gap: 15px; align-items: flex-start; }
.contact-info-item i { width: 45px; height: 45px; background: var(--cream-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-size: 18px; flex-shrink: 0; }
.contact-info-item h6 { margin-bottom: 2px; font-size: 14px; }
.contact-info-item a, .contact-info-item span { color: var(--text-gray); text-decoration: none; font-size: 14px; }
.contact-info-item a:hover { color: var(--primary-color); }
.contact-form-card { background: white; padding: 40px; border-radius: var(--radius-lg); box-shadow: var(--shadow-md); }
.contact-form-card .form-control { border-radius: var(--radius-sm); padding: 14px 16px; border: 2px solid #eee; }
.contact-form-card .form-control:focus { border-color: var(--primary-color); box-shadow: none; }
.newsletter-section { margin-top: -60px; position: relative; z-index: 10; }
.newsletter-card { background: white; border-radius: var(--radius-lg); padding: 50px 60px; box-shadow: var(--shadow-lg); }
.newsletter-title { font-size: 24px; font-weight: 600; margin-bottom: 10px; }
.newsletter-desc { color: var(--text-gray); }
.newsletter-form .form-control { border-radius: 50px 0 0 50px; border: 2px solid var(--primary-color); }
.newsletter-form .btn { border-radius: 0 50px 50px 0; padding: 12px 30px; }

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

@media (max-width: 768px) {
    .hero-title { font-size: 32px; }
    .hero-slide { min-height: 60vh; }
    .hero-desc { font-size: 16px; }
    .section-padding { padding: 50px 0; }
    .section-title { font-size: 28px; }
    .newsletter-card { padding: 30px; }
}
</style>

@push('scripts')
<script>
$(document).ready(function() {
    $('.testimonial-carousel').owlCarousel({
        loop: true, margin: 20, nav: false, dots: true,
        autoplay: true, autoplayTimeout: 4000,
        responsive: { 0: { items: 1 }, 768: { items: 2 }, 992: { items: 3 } }
    });
});
</script>
@endpush
@endsection

