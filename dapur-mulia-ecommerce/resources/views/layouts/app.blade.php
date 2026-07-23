<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dapur Mulia - Kue Tradisional & Modern Khas Aceh')</title>
    <meta name="description" content="@yield('meta_description', 'Dapur Mulia - Toko online kue tradisional, kue modern, roti, snack, cemilan, keripik, hampers, dan oleh-oleh khas Aceh. Manisnya Tradisi, Modernnya Penyajian.')">
    <meta name="keywords" content="@yield('meta_keywords', 'dapur mulia, kue tradisional, kue modern, roti, snack, cemilan, keripik, hampers, oleh-oleh aceh, kue aceh, toko kue online')">
    <meta property="og:title" content="@yield('og_title', 'Dapur Mulia - Kue Tradisional & Modern Khas Aceh')">
    <meta property="og:description" content="@yield('og_description', 'Toko online terlengkap untuk kue tradisional, kue modern, roti, snack, cemilan, keripik, hampers, dan oleh-oleh khas Aceh.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.png'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
    <style>
        :root {
            --primary-color: #FF7A00;
            --primary-dark: #E66E00;
            --primary-light: #FF9A3E;
            --secondary-color: #FFFFFF;
            --cream-color: #FFF8F0;
            --soft-gray: #F5F5F5;
            --text-dark: #333333;
            --text-gray: #666666;
            --text-light: #999999;
            --bg-gradient: linear-gradient(135deg, #FF7A00 0%, #FF9A3E 100%);
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 20px rgba(0,0,0,0.12);
            --shadow-lg: 0 8px 40px rgba(0,0,0,0.15);
            --shadow-orange: 0 4px 20px rgba(255,122,0,0.3);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 20px;
            --transition: all 0.3s ease;
        }
    </style>
</head>
<body>
    <div id="app">
        @include('includes.header')

        <main>
            @yield('content')
        </main>

        @include('includes.footer')
        @include('includes.whatsapp-button')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
    
    @if(session('success'))
    <script>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', timer: 3000, showConfirmButton: false });
    </script>
    @endif
    @if(session('error'))
    <script>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session('error') }}', timer: 3000, showConfirmButton: false });
    </script>
    @endif
    @if($errors->any())
    <script>
        Swal.fire({ icon: 'error', title: 'Oops!', text: '{{ $errors->first() }}', timer: 3000, showConfirmButton: false });
    </script>
    @endif
</body>
</html>

