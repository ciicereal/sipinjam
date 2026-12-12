<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') &middot; SIPINJAM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<header class="topbar">
    <div class="container topbar-inner">
        <a href="{{ route('beranda') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">SI</span>
            <span class="brand-text">
                <strong>SIPINJAM</strong>
                <small>Sistem Peminjaman Alat Laboratorium</small>
            </span>
        </a>

        <nav class="nav" aria-label="Navigasi utama">
            <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}">Beranda</a>
            <a href="{{ route('peralatan.index') }}" class="nav-link {{ request()->routeIs('peralatan.*') ? 'is-active' : '' }}">Peralatan</a>
            <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'is-active' : '' }}">Peminjaman</a>
            @if (auth()->user()?->adalahAdmin())
                <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'is-active' : '' }}">Kategori</a>
            @endif
        </nav>

        <div class="topbar-user">
            <div class="user-chip">
                <span class="user-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}</span>
                <span class="user-meta">
                    <strong>{{ auth()->user()->name ?? 'Petugas' }}</strong>
                    <small>Peran: {{ auth()->user()->peran ?? '-' }}</small>
                </span>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M15 12H3m0 0 3.5-3.5M3 12l3.5 3.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 5.5V4a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1h-9a1 1 0 0 1-1-1v-1.5" stroke-linecap="round"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>

<main id="konten" class="container page">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container site-footer-inner">
        <span>SIPINJAM &mdash; Tugas Praktikum Pemrograman Web</span>
        <span>Laravel &middot; MySQL &middot; Eloquent One-to-Many</span>
    </div>
</footer>
</body>
</html>
