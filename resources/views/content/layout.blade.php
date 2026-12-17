<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · GarmentIYUS</title>
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/garment.css') }}">
    <script defer src="{{ asset('js/garment.js') }}"></script>
</head>
<body class="@yield('page')">
<header>
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="">Garment<span>IYUS</span></a>
    <nav>
        <a href="{{ route('home') }}#informasi">Informasi</a>
        @if(request()->routeIs('orders.create','orders.edit','orders.show'))
            <a href="#kontak">Contact Us</a>
        @else
            <a href="{{ route('catalog') }}">Kategori</a>
        @endif
        @can('admin')<a href="{{ route('dashboard') }}">Admin</a>@endcan
    </nav>
    <form action="{{ route('catalog') }}" class="search" role="search">
        <button aria-label="Cari"><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="m15 15 7 7"/></svg></button>
        <input type="search" name="q" value="{{ $query ?? '' }}" maxlength="80" aria-label="Cari produk" placeholder="Search....">
    </form>
    <a class="icon" href="{{ route('orders.index') }}" aria-label="Keranjang">
        <svg viewBox="0 0 24 24"><path d="M1 3h3l3 14h13M5 6h17l-2 8H7"/><circle cx="8" cy="21" r="1.3"/><circle cx="19" cy="21" r="1.3"/></svg>
    </a>
    <details class="account">
        <summary class="icon" aria-label="Akun"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="11"/><circle cx="12" cy="9" r="4"/><path d="M5 20c0-8 14-8 14 0"/></svg></summary>
        <div>
            @auth
                <strong>{{ auth()->user()->name }}</strong>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('orders.index') }}">Pesanan</a>
                @unless(auth()->user()->hasVerifiedEmail())
                    <form method="post" action="{{ route('verification.send') }}">@csrf<button>Verifikasi email</button></form>
                @endunless
                <form method="post" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
            @else
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </details>
</header>
@yield('content')
@if(!View::hasSection('hideFooter'))
<footer id="kontak">
    <div>
        <section><b>TENTANG KAMI</b><a href="{{ route('home') }}#informasi">About Us</a><a href="{{ route('home') }}#produk">Portofolio</a></section>
        <section><b>LAYANAN</b><a href="{{ route('catalog') }}">Cara Pemesanan</a><a href="{{ route('orders.index') }}">Lacak Pemesanan</a><a href="mailto:{{ config('services.shop.email') }}">Bantuan</a></section>
        <section><b>KONTAK</b><a href="mailto:{{ config('services.shop.email') }}">✉ {{ config('services.shop.email') }}</a></section>
        <section><b>TEMUKAN KAMI</b><a href="{{ route('home') }}#testimoni">Testimoni</a><a href="{{ route('catalog') }}">Galeri Produk</a></section>
    </div>
    <small>© 2021 Garmentiyus Company, All-rights Reserved</small>
</footer>
@endif
</body>
</html>
