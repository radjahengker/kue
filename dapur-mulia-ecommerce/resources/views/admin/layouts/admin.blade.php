<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Dapur Mulia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        :root { --primary: #FF7A00; --primary-dark: #E66E00; --cream: #FFF8F0; --sidebar: #1a1a2e; --sidebar-hover: #16213e; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; }
        .wrapper { display: flex; }
        .sidebar { width: 250px; background: var(--sidebar); min-height: 100vh; position: fixed; left: 0; top: 0; z-index: 100; transition: 0.3s; }
        .sidebar-brand { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand h5 { color: white; margin-top: 10px; }
        .sidebar-menu { padding: 15px 0; }
        .sidebar-menu .menu-title { color: rgba(255,255,255,0.4); font-size: 11px; text-transform: uppercase; letter-spacing: 2px; padding: 10px 20px; }
        .sidebar-menu a { display: flex; align-items: center; padding: 12px 20px; color: rgba(255,255,255,0.7); text-decoration: none; transition: 0.2s; gap: 10px; font-size: 14px; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: var(--sidebar-hover); color: white; border-left: 3px solid var(--primary); }
        .sidebar-menu a i { width: 20px; text-align: center; }
        .main-content { margin-left: 250px; flex: 1; padding: 20px 30px; min-height: 100vh; }
        .top-nav { background: white; padding: 15px 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .btn-primary { background: var(--primary); border: none; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-outline-primary { color: var(--primary); border-color: var(--primary); }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); color: white; }
        .badge-success { background: #28a745; }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
        .pagination .page-link { color: var(--text-dark); }
        @media (max-width: 768px) { .sidebar { left: -250px; } .sidebar.active { left: 0; } .main-content { margin-left: 0; } }
    </style>
    @stack('styles')
</head>
<body>
    <div class="wrapper">
        <div class="sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Dapur Mulia" height="40" onerror="this.style.display='none'">
                <h5>Dapur Mulia</h5>
                <small style="color:rgba(255,255,255,0.5);font-size:11px;">Admin Panel</small>
            </div>
            <div class="sidebar-menu">
                <div class="menu-title">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="fas fa-box"></i> Produk</a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="fas fa-list"></i> Kategori</a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><i class="fas fa-shopping-cart"></i> Pesanan</a>
                <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}"><i class="fas fa-credit-card"></i> Pembayaran</a>
                <a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Pelanggan</a>
                <div class="menu-title">Lainnya</div>
                <a href="{{ route('admin.reports.sales') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fas fa-chart-bar"></i> Laporan</a>
                <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}"><i class="fas fa-envelope"></i> Pesan</a>
                <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"><i class="fas fa-images"></i> Banner</a>
                <div class="menu-title">Akun</div>
                <a href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </div>
        <div class="main-content">
            <div class="top-nav">
                <div><button class="btn btn-sm btn-outline-primary d-md-none" onclick="document.getElementById('adminSidebar').classList.toggle('active')"><i class="fas fa-bars"></i></button> <span class="fw-bold ms-2">@yield('title', 'Dashboard')</span></div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">{{ auth('admin')->user()->name }}</span>
                    <span class="badge bg-primary">{{ auth('admin')->user()->role }}</span>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary" target="_blank"><i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('error'))<div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @yield('content')
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>

