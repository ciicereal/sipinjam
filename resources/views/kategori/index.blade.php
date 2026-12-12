@extends('layouts.app')

@section('title', 'Kategori Alat')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Data Relasi &middot; Khusus Admin</p>
            <h1 class="page-title">Kategori Alat</h1>
            <p class="page-subtitle">Kelompok peralatan laboratorium. Setiap kategori menaungi banyak peralatan.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('kategori.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                </svg>
                Tambah Kategori
            </a>
        </div>
    </header>

    <div class="alert alert-info" role="note">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 11v5m0-8h.01" stroke-linecap="round"/>
        </svg>
        <span>Halaman ini dilindungi middleware <code>peran:admin</code>. Akun petugas akan dialihkan ke Beranda.</span>
    </div>

    <section class="card">
        @if ($kategori->isEmpty())
            <div class="empty-state">
                <p class="empty-title">Belum ada kategori.</p>
                <p class="empty-text">Tambahkan kategori pertama sebagai wadah peralatan laboratorium.</p>
                <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">Tambah Kategori</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Nama Kategori</th>
                            <th scope="col">Penanggung Jawab</th>
                            <th scope="col">Lokasi Penyimpanan</th>
                            <th scope="col" class="num">Peralatan</th>
                            <th scope="col" class="actions-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategori as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('kategori.show', $item) }}" class="link-row">{{ $item->nama_kategori }}</a>
                                    <span class="cell-muted">{{ \Illuminate\Support\Str::limit($item->keterangan, 60) ?: '-' }}</span>
                                </td>
                                <td>{{ $item->penanggung_jawab }}</td>
                                <td>{{ $item->lokasi_penyimpanan }}</td>
                                <td class="num">{{ $item->peralatan_count }} alat</td>
                                <td class="actions-col">
                                    <div class="row-actions">
                                        <a href="{{ route('kategori.show', $item) }}" class="btn-icon" title="Detail kategori">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M2.5 12s3.5-6.5 9.5-6.5S21.5 12 21.5 12s-3.5 6.5-9.5 6.5S2.5 12 2.5 12Z"/>
                                                <circle cx="12" cy="12" r="2.8"/>
                                            </svg>
                                            <span class="sr-only">Detail {{ $item->nama_kategori }}</span>
                                        </a>
                                        <a href="{{ route('kategori.edit', $item) }}" class="btn-icon" title="Edit kategori">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M4 20h4l10-10-4-4L4 16v4Z" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="m14 6 4 4" stroke-linecap="round"/>
                                            </svg>
                                            <span class="sr-only">Edit {{ $item->nama_kategori }}</span>
                                        </a>
                                        <form action="{{ route('kategori.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus kategori {{ $item->nama_kategori }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon-danger" title="Hapus kategori">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path d="M4 7h16M9 7V5h6v2m-8 0 1 13h8l1-13" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span class="sr-only">Hapus {{ $item->nama_kategori }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $kategori->links('partials.pagination') }}
        @endif
    </section>
@endsection
