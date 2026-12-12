@extends('layouts.app')

@section('title', 'Detail ' . $peralatan->nama_alat)

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Data Utama &middot; Detail</p>
            <h1 class="page-title">{{ $peralatan->nama_alat }}</h1>
            <p class="page-subtitle">
                <code class="code-chip">{{ $peralatan->kode_alat }}</code>
                <span class="badge {{ $peralatan->kelasKondisi() }}">{{ $peralatan->kondisi }}</span>
            </p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peminjaman.create', ['peralatan' => $peralatan->id]) }}" class="btn btn-primary">Catat Peminjaman</a>
            <a href="{{ route('peralatan.edit', $peralatan) }}" class="btn btn-secondary">Edit</a>
            <a href="{{ route('peralatan.index') }}" class="btn btn-ghost">&larr; Daftar</a>
        </div>
    </header>

    <div class="detail-grid">
        <section class="card">
            <div class="card-header">
                <h2 class="card-title">Informasi Peralatan</h2>
            </div>
            <dl class="detail-list">
                <div>
                    <dt>Kode Alat</dt>
                    <dd><code class="code-chip">{{ $peralatan->kode_alat }}</code></dd>
                </div>
                <div>
                    <dt>Nama Alat</dt>
                    <dd>{{ $peralatan->nama_alat }}</dd>
                </div>
                <div>
                    <dt>Kategori</dt>
                    <dd>{{ $peralatan->kategori->nama_kategori ?? '-' }}</dd>
                </div>
                <div>
                    <dt>Kondisi</dt>
                    <dd><span class="badge {{ $peralatan->kelasKondisi() }}">{{ $peralatan->kondisi }}</span></dd>
                </div>
                <div>
                    <dt>Total Unit</dt>
                    <dd>{{ $peralatan->jumlah_unit }} unit</dd>
                </div>
                <div>
                    <dt>Sedang Dipinjam</dt>
                    <dd>{{ $peralatan->jumlahDipinjam() }} unit</dd>
                </div>
                <div>
                    <dt>Stok Tersedia</dt>
                    <dd>
                        <span class="stock {{ $peralatan->stokTersedia() <= 1 ? 'stock-low' : '' }}">
                            {{ $peralatan->stokTersedia() }} unit
                        </span>
                    </dd>
                </div>
                <div>
                    <dt>Terdaftar</dt>
                    <dd>{{ $peralatan->created_at?->translatedFormat('d F Y, H:i') }} WIB</dd>
                </div>
                <div>
                    <dt>Terakhir Diubah</dt>
                    <dd>{{ $peralatan->updated_at?->translatedFormat('d F Y, H:i') }} WIB</dd>
                </div>
            </dl>
        </section>

        <aside class="detail-side">
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Relasi Kategori</h2>
                    <span class="chip">belongsTo</span>
                </div>
                @if ($peralatan->kategori)
                    <p class="side-name">{{ $peralatan->kategori->nama_kategori }}</p>
                    <dl class="detail-list detail-list-compact">
                        <div>
                            <dt>Penanggung Jawab</dt>
                            <dd>{{ $peralatan->kategori->penanggung_jawab }}</dd>
                        </div>
                        <div>
                            <dt>Lokasi</dt>
                            <dd>{{ $peralatan->kategori->lokasi_penyimpanan }}</dd>
                        </div>
                        <div>
                            <dt>Keterangan</dt>
                            <dd>{{ $peralatan->kategori->keterangan ?: '-' }}</dd>
                        </div>
                    </dl>
                    @if (auth()->user()?->adalahAdmin())
                        <a href="{{ route('kategori.show', $peralatan->kategori) }}" class="link-more">Buka kategori &rarr;</a>
                    @endif
                @else
                    <p class="empty-inline">Kategori tidak ditemukan.</p>
                @endif
            </section>

            <section class="card card-metric">
                <p class="stat-label">Stok Tersedia</p>
                <p class="stat-value">{{ $peralatan->stokTersedia() }}</p>
                <p class="stat-note">dari {{ $peralatan->jumlah_unit }} unit terdaftar</p>
                <div class="meter" role="img" aria-label="Pemakaian stok {{ $peralatan->jumlah_unit ? round($peralatan->jumlahDipinjam() / $peralatan->jumlah_unit * 100) : 0 }} persen">
                    {{-- bar pemakaian stok --}}
                    <span style="width: {{ $peralatan->jumlah_unit ? min(100, round($peralatan->jumlahDipinjam() / $peralatan->jumlah_unit * 100)) : 0 }}%"></span>
                </div>
                <p class="stat-note">{{ $peralatan->jumlahDipinjam() }} unit sedang dipinjam</p>
            </section>
        </aside>
    </div>

    <section class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Riwayat Peminjaman</h2>
                <p class="card-subtitle">Data relasi one-to-many dari tabel peminjaman ({{ $peralatan->peminjaman->count() }} transaksi).</p>
            </div>
            <span class="chip">hasMany</span>
        </div>

        @if ($peralatan->peminjaman->isEmpty())
            <div class="empty-state">
                <p class="empty-title">Belum ada peminjaman untuk alat ini.</p>
                <p class="empty-text">Catat peminjaman agar riwayat alat terlihat lengkap.</p>
                <a href="{{ route('peminjaman.create', ['peralatan' => $peralatan->id]) }}" class="btn btn-primary btn-sm">Catat Peminjaman</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Peminjam</th>
                            <th scope="col" class="num">Jumlah</th>
                            <th scope="col">Tanggal Pinjam</th>
                            <th scope="col">Tanggal Kembali</th>
                            <th scope="col">Status</th>
                            <th scope="col">Dicatat Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peralatan->peminjaman as $riwayat)
                            <tr>
                                <td class="num">{{ $riwayat->id }}</td>
                                <td>
                                    <span class="cell-strong">{{ $riwayat->nama_peminjam }}</span>
                                    <span class="cell-muted">{{ $riwayat->keperluan ?: '-' }}</span>
                                </td>
                                <td class="num">{{ $riwayat->jumlah }} unit</td>
                                <td>{{ $riwayat->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                                <td>{{ $riwayat->tanggal_kembali?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td><span class="badge {{ $riwayat->kelasStatus() }}">{{ $riwayat->status }}</span></td>
                                <td>{{ $riwayat->user->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
