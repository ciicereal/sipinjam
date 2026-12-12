@extends('layouts.app')

@section('title', 'Detail Kategori ' . $kategori->nama_kategori)

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Data Relasi &middot; Detail</p>
            <h1 class="page-title">{{ $kategori->nama_kategori }}</h1>
            <p class="page-subtitle">{{ $kategori->penanggung_jawab }} &middot; {{ $kategori->lokasi_penyimpanan }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-secondary">Edit</a>
            <a href="{{ route('kategori.index') }}" class="btn btn-ghost">&larr; Daftar Kategori</a>
        </div>
    </header>

    <div class="detail-grid detail-grid-tight">
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Informasi Kategori</h2>
            </div>
            <dl class="detail-list">
                <div>
                    <dt>Nama Kategori</dt>
                    <dd>{{ $kategori->nama_kategori }}</dd>
                </div>
                <div>
                    <dt>Penanggung Jawab</dt>
                    <dd>{{ $kategori->penanggung_jawab }}</dd>
                </div>
                <div>
                    <dt>Lokasi Penyimpanan</dt>
                    <dd>{{ $kategori->lokasi_penyimpanan }}</dd>
                </div>
                <div>
                    <dt>Jumlah Peralatan</dt>
                    <dd>{{ $kategori->peralatan->count() }} jenis alat</dd>
                </div>
                <div>
                    <dt>Keterangan</dt>
                    <dd>{{ $kategori->keterangan ?: '-' }}</dd>
                </div>
                <div>
                    <dt>Dibuat</dt>
                    <dd>{{ $kategori->created_at?->translatedFormat('d F Y, H:i') }} WIB</dd>
                </div>
            </dl>
        </section>

        <section class="card card-metric">
            <p class="stat-label">Peralatan Terdaftar</p>
            <p class="stat-value">{{ $kategori->peralatan->count() }}</p>
            <p class="stat-note">jenis alat pada kategori ini</p>
            <p class="stat-label stat-label-spaced">Total Unit</p>
            <p class="stat-value stat-value-sm">{{ $kategori->peralatan->sum('jumlah_unit') }}</p>
            <p class="stat-note">unit fisik tercatat</p>
        </section>
    </div>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Peralatan dalam Kategori Ini</h2>
                <p class="card-subtitle">Daftar hasil relasi <code>hasMany</code> dari model Kategori.</p>
            </div>
            <span class="chip">hasMany</span>
        </div>

        @if ($kategori->peralatan->isEmpty())
            <div class="empty-state">
                <p class="empty-title">Belum ada peralatan pada kategori ini.</p>
                <p class="empty-text">Tambahkan peralatan dan pilih kategori ini pada formulir.</p>
                <a href="{{ route('peralatan.create') }}" class="btn btn-primary btn-sm">Tambah Peralatan</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Nama Alat</th>
                            <th scope="col" class="num">Unit</th>
                            <th scope="col" class="num">Stok</th>
                            <th scope="col">Kondisi</th>
                            <th scope="col" class="num">Peminjaman</th>
                            <th scope="col" class="actions-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategori->peralatan as $alat)
                            <tr>
                                <td><code class="code-chip">{{ $alat->kode_alat }}</code></td>
                                <td><a href="{{ route('peralatan.show', $alat) }}" class="link-row">{{ $alat->nama_alat }}</a></td>
                                <td class="num">{{ $alat->jumlah_unit }}</td>
                                <td class="num">
                                    <span class="stock {{ $alat->stokTersedia() <= 1 ? 'stock-low' : '' }}">{{ $alat->stokTersedia() }}</span>
                                </td>
                                <td><span class="badge {{ $alat->kelasKondisi() }}">{{ $alat->kondisi }}</span></td>
                                <td class="num">{{ $alat->peminjaman_count }} transaksi</td>
                                <td class="actions-col">
                                    <a href="{{ route('peralatan.show', $alat) }}" class="link-more">Detail &rarr;</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
