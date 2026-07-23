<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <span class="top-bar-text"><i class="fas fa-truck"></i> Gratis Ongkir min. Belanja Rp 150.000</span>
                <span class="top-bar-text ms-3"><i class="fas fa-store"></i> Buka Sen-Sab 08:00 - 21:00</span>
            </div>
            <div class="col-md-6 text-end">
                <a href="https://www.tiktok.com/{{ $settings['tiktok_username'] ?? '@dapurmulia' }}" target="_blank" class="top-bar-social"><i class="fab fa-tiktok"></i></a>
                <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '6281271273063' }}" target="_blank" class="top-bar-social"><i class="fab fa-whatsapp"></i></a>
                @auth
                <a href="{{ route('customer.dashboard') }}" class="top-bar-link"><i class="fas fa-user"></i> {{ auth()->user()->name }}</a>
                <a href="{{ route('logout') }}" class="top-bar-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                @else
                <a href="{{ route('login') }}" class="top-bar-link"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="{{ route('register') }}" class="top-bar-link"><i class="fas fa-user-plus"></i> Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Dapur Mulia" height="50" onerror="this.src='https://placehold.co/200x50/FF7A00/ffffff?text=Dapur+Mulia'">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('products.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            Produk
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('products.index') }}">Semua Produk</a></li>
                            <li><hr class="dropdown-divider"></li>
                            @foreach($globalCategories as $cat)
                            <li><a class="dropdown-item" href="{{ route('products.category', $cat->slug) }}">{{ $cat->name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
                </ul>

                <div class="navbar-actions">
                    <a href="javascript:void(0)" class="nav-icon" onclick="toggleSearch()"><i class="fas fa-search"></i></a>
                    <a href="{{ route('customer.wishlist') }}" class="nav-icon position-relative">
                        <i class="fas fa-heart"></i>
                    </a>
                    <a href="{{ route('cart.index') }}" class="nav-icon position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-badge" id="cartCount">{{ $cartCount }}</span>
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>

<!-- Search Overlay -->
<div class="search-overlay" id="searchOverlay">
    <div class="search-overlay-content">
        <button type="button" class="search-close" onclick="toggleSearch()">&times;</button>
        <form action="{{ route('search') }}" method="GET" class="search-form">
            <input type="text" name="q" class="search-input" placeholder="Cari produk, kategori, atau lainnya..." autocomplete="off" id="searchInput">
            <button type="submit" class="search-submit"><i class="fas fa-search"></i></button>
        </form>
        <div class="search-results" id="searchResults"></div>
    </div>
</div>

<style>
.top-bar { background: var(--primary-color); color: white; padding: 6px 0; font-size: 13px; }
.top-bar-text { display: inline-block; }
.top-bar-social { color: white; margin-left: 12px; font-size: 16px; transition: var(--transition); }
.top-bar-social:hover { color: var(--cream-color); transform: scale(1.2); }
.top-bar-link { color: white; margin-left: 15px; text-decoration: none; font-size: 13px; transition: var(--transition); }
.top-bar-link:hover { color: var(--cream-color); }

.main-header { background: white; box-shadow: var(--shadow-sm); position: sticky; top: 0; z-index: 1000; padding: 10px 0; }
.main-header .navbar-brand img { height: 45px; }
.main-header .nav-link { color: var(--text-dark); font-weight: 500; padding: 10px 18px !important; transition: var(--transition); position: relative; }
.main-header .nav-link:hover, .main-header .nav-link.active { color: var(--primary-color); }
.main-header .nav-link.active::after { content: ''; position: absolute; bottom: 0; left: 18px; right: 18px; height: 3px; background: var(--primary-color); border-radius: 3px; }
.navbar-actions { display: flex; align-items: center; gap: 8px; }
.nav-icon { color: var(--text-dark); font-size: 20px; padding: 8px 12px; border-radius: 50%; transition: var(--transition); position: relative; }
.nav-icon:hover { color: var(--primary-color); background: var(--cream-color); }
.cart-badge { position: absolute; top: 0; right: 4px; background: var(--primary-color); color: white; font-size: 10px; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; }
.dropdown-menu { border: none; box-shadow: var(--shadow-md); border-radius: var(--radius-sm); padding: 8px; }
.dropdown-item { border-radius: 6px; padding: 8px 16px; transition: var(--transition); }
.dropdown-item:hover { background: var(--cream-color); color: var(--primary-color); }

.search-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; display: none; align-items: center; justify-content: center; }
.search-overlay.active { display: flex; }
.search-overlay-content { width: 90%; max-width: 600px; position: relative; }
.search-close { position: absolute; right: -40px; top: -50px; background: none; border: none; color: white; font-size: 36px; cursor: pointer; }
.search-form { display: flex; gap: 0; }
.search-input { flex: 1; padding: 18px 24px; border: none; border-radius: 50px 0 0 50px; font-size: 18px; outline: none; }
.search-submit { background: var(--primary-color); border: none; color: white; padding: 0 30px; border-radius: 0 50px 50px 0; cursor: pointer; font-size: 20px; transition: var(--transition); }
.search-submit:hover { background: var(--primary-dark); }
.search-results { margin-top: 20px; max-height: 400px; overflow-y: auto; }
</style>

<script>
function toggleSearch() {
    document.getElementById('searchOverlay').classList.toggle('active');
    if (document.getElementById('searchOverlay').classList.contains('active')) {
        setTimeout(() => document.getElementById('searchInput').focus(), 100);
    }
}

$(document).ready(function() {
    let searchTimer;
    $('#searchInput').on('keyup', function() {
        clearTimeout(searchTimer);
        const q = $(this).val();
        if (q.length < 2) { $('#searchResults').empty(); return; }
        searchTimer = setTimeout(() => {
            $.get('{{ route("search") }}', { q: q, ajax: true }, function(data) {
                $('#searchResults').html(data);
            });
        }, 300);
    });
});
</script>

