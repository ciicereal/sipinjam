@extends('layouts.app')

@section('title', 'Daftar Peralatan')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Data Utama</p>
            <h1 class="page-title">Peralatan Laboratorium</h1>
            <p class="page-subtitle">Seluruh alat yang terdaftar beserta kategori dan stok yang tersedia.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peralatan.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                </svg>
                Tambah Peralatan
            </a>
        </div>
    </header>

    <section class="card">
        <form action="{{ route('peralatan.index') }}" method="GET" class="filter-bar">
            <div class="field field-grow">
                <label for="cari">Cari Peralatan</label>
                <input type="search" id="cari" name="cari" value="{{ $cari }}" placeholder="Nama atau kode alat, contoh: ELK-01">
            </div>
            <div class="field">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $k)
                        <option value="{{ $k->id }}" @selected($kategoriId === $k->id)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-secondary">Terapkan</button>
                @if ($cari || $kategoriId)
                    <a href="{{ route('peralatan.index') }}" class="btn btn-ghost">Reset</a>
                @endif
            </div>
        </form>

        @if ($peralatan->isEmpty())
            <div class="empty-state">
                <p class="empty-title">Tidak ada peralatan yang cocok.</p>
                <p class="empty-text">Ubah kata kunci pencarian atau tambahkan peralatan baru.</p>
                <a href="{{ route('peralatan.create') }}" class="btn btn-primary btn-sm">Tambah Peralatan</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Nama Alat</th>
                            <th scope="col">Kategori</th>
                            <th scope="col" class="num">Unit</th>
                            <th scope="col" class="num">Stok</th>
                            <th scope="col">Kondisi</th>
                            <th scope="col" class="num">Peminjaman</th>
                            <th scope="col" class="actions-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peralatan as $alat)
                            <tr>
                                <td><code class="code-chip">{{ $alat->kode_alat }}</code></td>
                                <td>
                                    <a href="{{ route('peralatan.show', $alat) }}" class="link-row">{{ $alat->nama_alat }}</a>
                                </td>
                                <td>{{ $alat->kategori->nama_kategori ?? '-' }}</td>
                                <td class="num">{{ $alat->jumlah_unit }}</td>
                                <td class="num">
                                    <span class="stock {{ $alat->stokTersedia() <= 1 ? 'stock-low' : '' }}">
                                        {{ $alat->stokTersedia() }}
                                    </span>
                                </td>
                                <td><span class="badge {{ $alat->kelasKondisi() }}">{{ $alat->kondisi }}</span></td>
                                <td class="num">{{ $alat->peminjaman_count }} transaksi</td>
                                <td class="actions-col">
                                    <div class="row-actions">
                                        <a href="{{ route('peralatan.show', $alat) }}" class="btn-icon" title="Detail peralatan">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"/>
                                                <circle cx="12" cy="12" r="2.8"/>
                                            </svg>
                                            <span class="sr-only">Detail {{ $alat->nama_alat }}</span>
                                        </a>
                                        <a href="{{ route('peralatan.edit', $alat) }}" class="btn-icon" title="Edit peralatan">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M4 20h4l10-10-4-4L4 16v4Z" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="m14 6 4 4" stroke-linecap="round"/>
                                            </svg>
                                            <span class="sr-only">Edit {{ $alat->nama_alat }}</span>
                                        </a>
                                        <form action="{{ route('peralatan.destroy', $alat) }}" method="POST"
                                              onsubmit="return confirm('Hapus peralatan {{ $alat->nama_alat }}? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon-danger" title="Hapus peralatan">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path d="M4 7h16M9 7V5h6v2m-8 0 1 13h8l1-13" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span class="sr-only">Hapus {{ $alat->nama_alat }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $peralatan->links('partials.pagination') }}
        @endif
    </section>
@endsection
