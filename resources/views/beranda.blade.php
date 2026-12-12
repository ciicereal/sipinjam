@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Ringkasan</p>
            <h1 class="page-title">Beranda</h1>
            <p class="page-subtitle">
                Selamat datang kembali, <strong>{{ $petugas['nama'] ?? auth()->user()->name }}</strong>.
                @if (! empty($petugas['login_pada']))
                    Sesi login dimulai {{ $petugas['login_pada'] }}.
                @endif
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                </svg>
                Catat Peminjaman
            </a>
            <a href="{{ route('peralatan.index') }}" class="btn btn-ghost">Lihat Peralatan</a>
        </div>
    </header>

    <section class="stat-grid" aria-label="Ringkasan data">
        <article class="stat-card">
            <p class="stat-label">Kategori</p>
            <p class="stat-value">{{ $ringkasan['kategori'] }}</p>
            <p class="stat-note">kelompok alat laboratorium</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Jenis Peralatan</p>
            <p class="stat-value">{{ $ringkasan['peralatan'] }}</p>
            <p class="stat-note">terdaftar di sistem</p>
        </article>
        <article class="stat-card">
            <p class="stat-label">Total Unit</p>
            <p class="stat-value">{{ $ringkasan['unit'] }}</p>
            <p class="stat-note">unit fisik tersedia</p>
        </article>
        <article class="stat-card stat-card-accent">
            <p class="stat-label">Sedang Dipinjam</p>
            <p class="stat-value">{{ $ringkasan['dipinjam'] }}</p>
            <p class="stat-note">unit belum dikembalikan</p>
        </article>
    </section>

    <div class="dashboard-grid">
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Peminjaman Terbaru</h2>
                    <p class="card-subtitle">Lima transaksi terakhir beserta relasi peralatan dan petugas.</p>
                </div>
                <a href="{{ route('peminjaman.index') }}" class="link-more">Semua peminjaman &rarr;</a>
            </div>

            @if ($peminjamanTerbaru->isEmpty())
                <div class="empty-state">
                    <p class="empty-title">Belum ada transaksi peminjaman.</p>
                    <p class="empty-text">Mulai dengan mencatat peminjaman alat pertama.</p>
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">Catat Peminjaman</a>
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Peminjam</th>
                                <th scope="col">Peralatan</th>
                                <th scope="col" class="num">Jumlah</th>
                                <th scope="col">Tanggal Pinjam</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjamanTerbaru as $item)
                                <tr>
                                    <td>
                                        <span class="cell-strong">{{ $item->nama_peminjam }}</span>
                                        <span class="cell-muted">dicatat {{ $item->user->name ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('peralatan.show', $item->peralatan) }}" class="link-row">
                                            {{ $item->peralatan->nama_alat ?? 'Peralatan dihapus' }}
                                        </a>
                                        <span class="cell-muted">{{ $item->peralatan->kategori->nama_kategori ?? '-' }}</span>
                                    </td>
                                    <td class="num">{{ $item->jumlah }} unit</td>
                                    <td>{{ $item->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <span class="badge {{ $item->sedangDipinjam() ? 'badge-warn' : 'badge-success' }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="dashboard-side">
            <section class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Aktivitas Anda</h2>
                        <p class="card-subtitle">Disimpan di session <code>riwayat</code>.</p>
                    </div>
                    <span class="chip">Session</span>
                </div>

                @if (empty($riwayat))
                    <p class="empty-inline">
                        Belum ada aktivitas pada sesi ini. Tambah, ubah, atau hapus data
                        maka riwayatnya akan muncul di sini.
                    </p>
                @else
                    <ol class="timeline">
                        @foreach ($riwayat as $baris)
                            <li class="timeline-item">
                                <span class="timeline-time">{{ $baris['waktu'] }}</span>
                                <span class="timeline-body">
                                    <strong>{{ $baris['aksi'] }}</strong>
                                    <span>{{ $baris['detail'] }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </section>

            <section class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">Stok Menipis</h2>
                        <p class="card-subtitle">Sisa unit &le; 1 setelah peminjaman aktif.</p>
                    </div>
                </div>

                @if ($peralatanMenipis->isEmpty())
                    <p class="empty-inline">Semua peralatan masih memiliki stok aman.</p>
                @else
                    <ul class="simple-list">
                        @foreach ($peralatanMenipis as $alat)
                            <li>
                                <a href="{{ route('peralatan.show', $alat) }}">{{ $alat->nama_alat }}</a>
                                <span class="badge badge-danger">Sisa {{ $alat->stokTersedia() }} / {{ $alat->jumlah_unit }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
