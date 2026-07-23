@extends('layouts.app')
@section('title', 'Kontak - Dapur Mulia')
@section('content')
<div class="page-banner">
    <div class="container">
        <h1>Hubungi Kami</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li><li class="breadcrumb-item active">Kontak</li></ol>
        </nav>
    </div>
</div>
<section class="section-padding">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <h2>Ada Pertanyaan?</h2>
                <p class="text-muted mb-4">Jangan ragu untuk menghubungi kami. Kami siap membantu Anda.</p>
                <div class="contact-info-list">
                    <div class="contact-item"><i class="fab fa-whatsapp"></i><div><h6>WhatsApp</h6><a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281271273063' }}">0812-7127-3063</a></div></div>
                    <div class="contact-item"><i class="fab fa-tiktok"></i><div><h6>TikTok</h6><span>{{ $settings['tiktok_username'] ?? '@dapurmulia' }}</span></div></div>
                    <div class="contact-item"><i class="fas fa-envelope"></i><div><h6>Email</h6><span>{{ $settings['site_email'] ?? 'info@dapurmulia.com' }}</span></div></div>
                    <div class="contact-item"><i class="fas fa-map-marker-alt"></i><div><h6>Alamat</h6><span>Geulumpang Sulu Barat, Kec. Dewantara, Kab. Aceh Utara, Aceh</span></div></div>
                    <div class="contact-item"><i class="fas fa-clock"></i><div><h6>Jam Operasional</h6><span>Senin - Sabtu: 08:00 - 21:00</span></div></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="contact-form-wrap">
                    <h4>Kirim Pesan</h4>
                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required></div>
                            <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                            <div class="col-md-6"><input type="tel" name="phone" class="form-control" placeholder="No. Telepon"></div>
                            <div class="col-md-6"><input type="text" name="subject" class="form-control" placeholder="Subjek"></div>
                            <div class="col-12"><textarea name="message" class="form-control" rows="5" placeholder="Pesan Anda..." required></textarea></div>
                            <div class="col-12"><button type="submit" class="btn btn-primary btn-lg w-100">Kirim Pesan</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
.page-banner { background: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%); padding: 60px 0; color: white; }
.section-padding { padding: 60px 0; background: var(--cream-color); }
.contact-info-list { display: flex; flex-direction: column; gap: 20px; }
.contact-item { display: flex; gap: 15px; align-items: flex-start; padding: 15px; background: white; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
.contact-item i { width: 45px; height: 45px; background: var(--cream-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-color); font-size: 18px; flex-shrink: 0; }
.contact-item h6 { margin-bottom: 2px; font-size: 14px; }
.contact-item a, .contact-item span { color: var(--text-gray); text-decoration: none; font-size: 14px; }
.contact-item a:hover { color: var(--primary-color); }
.contact-form-wrap { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
.contact-form-wrap h4 { margin-bottom: 20px; font-weight: 600; }
.contact-form-wrap .form-control { border: 2px solid #eee; border-radius: 10px; padding: 14px; }
.contact-form-wrap .form-control:focus { border-color: var(--primary-color); box-shadow: none; }
</style>
@endsection

