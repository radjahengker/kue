<footer class="main-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-widget">
                    <img src="{{ asset('images/logo-white.png') }}" alt="Dapur Mulia" height="45" onerror="this.style.display='none'" class="mb-3">
                    <h4 class="footer-widget-title" style="display:none;">Dapur Mulia</h4>
                    <p class="footer-desc">Toko online terpercaya untuk kue tradisional, kue modern, roti, snack, cemilan, keripik, hampers, dan oleh-oleh khas Aceh. Manisnya Tradisi, Modernnya Penyajian.</p>
                    <div class="footer-social">
                        <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281271273063' }}" target="_blank"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://www.tiktok.com/{{ $settings['tiktok_username'] ?? '@dapurmulia' }}" target="_blank"><i class="fab fa-tiktok"></i></a>
                        <a href="mailto:{{ $settings['site_email'] ?? 'info@dapurmulia.com' }}"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-widget">
                    <h4 class="footer-widget-title">Menu</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}">Produk</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h4 class="footer-widget-title">Kategori</h4>
                    <ul class="footer-links">
                        @foreach($globalCategories->take(6) as $cat)
                        <li><a href="{{ route('products.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-widget">
                    <h4 class="footer-widget-title">Kontak</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> Geulumpang Sulu Barat, Kec. Dewantara, Kab. Aceh Utara, Aceh</li>
                        <li><i class="fab fa-whatsapp"></i> <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281271273063' }}">0812-7127-3063</a></li>
                        <li><i class="fab fa-tiktok"></i> {{ $settings['tiktok_username'] ?? '@dapurmulia' }}</li>
                        <li><i class="fas fa-clock"></i> Sen - Sab: 08:00 - 21:00</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; {{ date('Y') }} Dapur Mulia. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <img src="{{ asset('images/payment-methods.png') }}" alt="Payment Methods" height="30" onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
.main-footer { background: #1a1a2e; color: #ccc; padding: 60px 0 0; margin-top: 60px; }
.footer-widget-title { color: white; font-size: 18px; font-weight: 600; margin-bottom: 20px; position: relative; padding-bottom: 12px; }
.footer-widget-title::after { content: ''; position: absolute; bottom: 0; left: 0; width: 40px; height: 3px; background: var(--primary-color); border-radius: 3px; }
.footer-desc { line-height: 1.8; font-size: 14px; }
.footer-social { margin-top: 20px; }
.footer-social a { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; background: rgba(255,255,255,0.1); color: white; border-radius: 50%; margin-right: 10px; transition: var(--transition); font-size: 18px; }
.footer-social a:hover { background: var(--primary-color); transform: translateY(-3px); }
.footer-links { list-style: none; padding: 0; margin: 0; }
.footer-links li { margin-bottom: 10px; }
.footer-links a { color: #ccc; text-decoration: none; transition: var(--transition); font-size: 14px; }
.footer-links a:hover { color: var(--primary-color); padding-left: 5px; }
.footer-contact { list-style: none; padding: 0; margin: 0; }
.footer-contact li { margin-bottom: 12px; font-size: 14px; display: flex; gap: 10px; }
.footer-contact li i { color: var(--primary-color); margin-top: 4px; width: 16px; }
.footer-contact a { color: #ccc; text-decoration: none; transition: var(--transition); }
.footer-contact a:hover { color: var(--primary-color); }
.footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding: 20px 0; margin-top: 40px; }
.footer-bottom p { font-size: 14px; }
</style>

