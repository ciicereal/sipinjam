<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk &middot; SIPINJAM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=EB+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-body">
<div class="login-shell">
    <section class="login-aside">
        <div class="login-aside-content">
            <div class="brand brand-inverse">
                <span class="brand-mark" aria-hidden="true">SI</span>
                <span class="brand-text">
                    <strong>SIPINJAM</strong>
                    <small>Sistem Peminjaman Alat Laboratorium</small>
                </span>
            </div>

            <h1 class="login-headline">Peminjaman alat laboratorium, tercatat rapi di satu tempat.</h1>
            <p class="login-lead">
                Kelola data peralatan per kategori, catat transaksi peminjaman,
                dan pantau stok yang tersedia secara real-time.
            </p>

            <ul class="login-features">
                <li>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m5 13 4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Relasi data kategori &mdash; peralatan &mdash; peminjaman
                </li>
                <li>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m5 13 4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Hak akses terpisah untuk admin dan petugas
                </li>
                <li>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m5 13 4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Riwayat aktivitas tersimpan pada session pengguna
                </li>
            </ul>

            <p class="login-aside-foot">Fakultas Informatika &middot; Praktikum Pemrograman Web</p>
        </div>
    </section>

    <section class="login-main">
        <div class="login-card">
            <p class="eyebrow">Autentikasi</p>
            <h2 class="login-title">Masuk ke akun Anda</h2>
            <p class="login-subtitle">Gunakan email dan kata sandi petugas laboratorium.</p>

            @include('partials.flash')

            <form action="{{ route('login.store') }}" method="POST" class="form login-form">
                @csrf

                <div class="field {{ $errors->has('email') ? 'invalid' : '' }}">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@sipinjam.test"
                        autocomplete="username"
                        required
                        autofocus
                    >
                    @error('email')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field {{ $errors->has('password') ? 'invalid' : '' }}">
                    <label for="password">Kata Sandi</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >
                    @error('password')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="checkbox">
                    <input type="checkbox" name="ingat_saya" value="1" {{ old('ingat_saya') ? 'checked' : '' }}>
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="btn btn-primary btn-block">Masuk</button>
            </form>

            <div class="login-hint">
                <p class="login-hint-title">Akun demo</p>
                <dl>
                    <div><dt>Admin</dt><dd>admin@sipinjam.test / password</dd></div>
                    <div><dt>Petugas</dt><dd>petugas@sipinjam.test / password</dd></div>
                </dl>
            </div>
        </div>
    </section>
</div>
</body>
</html>
