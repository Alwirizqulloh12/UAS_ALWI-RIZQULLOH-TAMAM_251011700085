<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UNPAM ESPORT')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0b1424; color: white; font-family: Arial, sans-serif; }
        .navbar { background: #07101e; padding: 18px 0; }
        .brand { font-weight: 800; font-size: 23px; color: white; }
        .brand span { color: #f2c14e; }
        .nav-link-publik { color: #cbd5e1; text-decoration: none; padding: 6px 4px; }
        .nav-link-publik:hover, .nav-link-publik.active { color: #f2c14e; }
        .hero { padding: 70px 20px; background: linear-gradient(120deg, #102c50, #0b1424); border-bottom: 3px solid #c62828; }
        .hero h1 { font-size: 44px; font-weight: 900; }
        .hero h1 span, .section-title span { color: #f2c14e; }
        .hero p, .muted { color: #cbd5e1; }
        .section-title { border-left: 5px solid #f2c14e; padding-left: 12px; font-weight: bold; }
        .search-box { background: #17263a; border: 1px solid #34445c; color: white; }
        .search-box::placeholder { color: #aab5c4; }
        .search-box:focus { background: #17263a; color: white; border-color: #f2c14e; box-shadow: none; }
        .card-gelap { background: #17263a; border: 1px solid #34445c; border-radius: 12px; overflow: hidden; height: 100%; color: white; }
        .card-gelap img { width: 100%; height: 200px; object-fit: cover; }
        .card-gelap .card-body { padding: 20px; }
        .card-gelap h5 { color: #f2c14e; font-weight: bold; }
        .card-gelap a { color: inherit; text-decoration: none; }
        .card-gelap a:hover h5 { text-decoration: underline; }
        .info { color: #cbd5e1; font-size: 14px; margin-bottom: 4px; }
        .game-badge { background: #c62828; color: white; }
        .skor { font-size: 26px; font-weight: 900; color: #f2c14e; }
        footer { background: #07101e; color: #aab5c4; padding: 25px; margin-top: 60px; text-align: center; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="{{ route('public.beranda') }}" class="brand text-decoration-none d-flex align-items-center gap-2">
            @if(file_exists(public_path('images/logo-unpam.png')))
                <img src="{{ asset('images/logo-unpam.png') }}" alt="Logo UNPAM" height="44">
            @endif
            <span>UNPAM <span class="text-warning">ESPORT</span></span>
        </a>
        <div class="d-flex flex-wrap gap-3 align-items-center">
            <a href="{{ route('public.beranda') }}" class="nav-link-publik {{ request()->routeIs('public.beranda') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('public.jadwal') }}" class="nav-link-publik {{ request()->routeIs('public.jadwal') ? 'active' : '' }}">Jadwal Pertandingan</a>
            <a href="{{ route('public.berita.index') }}" class="nav-link-publik {{ request()->routeIs('public.berita.*') ? 'active' : '' }}">Berita</a>
            <a href="{{ route('public.tim') }}" class="nav-link-publik {{ request()->routeIs('public.tim') ? 'active' : '' }}">Tim & Pemain</a>
            <a href="{{ route('login') }}" class="btn btn-warning btn-sm">Login Admin</a>
        </div>
    </div>
</nav>

@yield('content')

<footer>
    &copy; {{ date('Y') }} UNPAM ESPORT — Universitas Pamulang
</footer>

@stack('scripts')
</body>
</html>
