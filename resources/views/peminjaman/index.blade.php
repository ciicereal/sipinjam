@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Transaksi</p>
            <h1 class="page-title">Peminjaman Alat</h1>
            <p class="page-subtitle">Catatan peminjaman beserta status pengembaliannya.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                </svg>
                Catat Peminjaman
            </a>
        </div>
    </header>

    <div class="mini-stat-grid">
        <div class="mini-stat">
            <span class="stat-label">Masih Dipinjam</span>
            <strong>{{ $jumlahAktif }} transaksi</strong>
        </div>
        <div class="mini-stat">
            <span class="stat-label">Sudah Dikembalikan</span>
            <strong>{{ $jumlahSelesai }} transaksi</strong>
        </div>
    </div>

    <section class="card">
        <form action="{{ route('peminjaman.index') }}" method="GET" class="filter-bar">
            <div class="field">
                <label for="status">Filter Status</label>
                <select id="status" name="status" onchange="this.form.submit()">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Peminjaman::daftarStatus() as $opsi)
                        <option value="{{ $opsi }}" @selected($status === $opsi)>{{ $opsi }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-secondary">Terapkan</button>
                @if ($status)
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-ghost">Reset</a>
                @endif
            </div>
        </form>

        @if ($peminjaman->isEmpty())
            <div class="empty-state">
                <p class="empty-title">Belum ada transaksi peminjaman.</p>
                <p class="empty-text">Catat peminjaman pertama untuk mulai menelusuri riwayat alat.</p>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">Catat Peminjaman</a>
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Peminjam</th>
                            <th scope="col">Peralatan</th>
                            <th scope="col" class="num">Jumlah</th>
                            <th scope="col">Tanggal Pinjam</th>
                            <th scope="col">Kembali</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="actions-col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman as $item)
                            <tr>
                                <td class="num">{{ $item->id }}</td>
                                <td>
                                    <span class="cell-strong">{{ $item->nama_peminjam }}</span>
                                    <span class="cell-muted">{{ $item->keperluan ?: 'Tanpa keterangan' }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('peralatan.show', $item->peralatan) }}" class="link-row">
                                        {{ $item->peralatan->nama_alat ?? 'Peralatan dihapus' }}
                                    </a>
                                    <span class="cell-muted">{{ $item->peralatan->kategori->nama_kategori ?? '-' }}</span>
                                </td>
                                <td class="num">{{ $item->jumlah }} unit</td>
                                <td>{{ $item->tanggal_pinjam->translatedFormat('d M Y') }}</td>
                                <td>{{ $item->tanggal_kembali?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td><span class="badge {{ $item->kelasStatus() }}">{{ $item->status }}</span></td>
                                <td class="actions-col">
                                    <div class="row-actions">
                                        <a href="{{ route('peminjaman.edit', $item) }}" class="btn-icon" title="Ubah status peminjaman">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path d="M4 20h4l10-10-4-4L4 16v4Z" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="m14 6 4 4" stroke-linecap="round"/>
                                            </svg>
                                            <span class="sr-only">Ubah peminjaman #{{ $item->id }}</span>
                                        </a>
                                        <form action="{{ route('peminjaman.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Hapus transaksi peminjaman #{{ $item->id }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-icon-danger" title="Hapus transaksi">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <path d="M4 7h16M9 7V5h6v2m-8 0 1 13h8l1-13" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                                <span class="sr-only">Hapus peminjaman #{{ $item->id }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $peminjaman->links('partials.pagination') }}
        @endif
    </section>
@endsection
