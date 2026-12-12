@extends('layouts.app')

@section('title', 'Ubah Peminjaman #' . $peminjaman->id)

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Transaksi &middot; Edit</p>
            <h1 class="page-title">Ubah Peminjaman #{{ $peminjaman->id }}</h1>
            <p class="page-subtitle">{{ $peminjaman->nama_peminjam }} &middot; {{ $peminjaman->peralatan->nama_alat ?? '-' }}</p>
        </div>
        <div class="page-actions">
            @if ($peminjaman->peralatan)
                <a href="{{ route('peralatan.show', $peminjaman->peralatan) }}" class="btn btn-ghost">Detail Alat</a>
            @endif
            <a href="{{ route('peminjaman.index') }}" class="btn btn-ghost">&larr; Kembali</a>
        </div>
    </header>

    <div class="detail-grid detail-grid-tight">
        <section class="card card-form">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Formulir Pengembalian</h2>
                    <p class="card-subtitle">Perbarui status peminjaman dan tanggal pengembalian.</p>
                </div>
            </div>

            <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST" class="form" novalidate>
                @csrf
                @method('PUT')
                @include('partials.errors')

                <div class="form-grid">
                    <div class="field {{ $errors->has('status') ? 'invalid' : '' }}">
                        <label for="status">Status <span class="required">*</span></label>
                        <select id="status" name="status" required>
                            @foreach (\App\Models\Peminjaman::daftarStatus() as $opsi)
                                <option value="{{ $opsi }}" @selected(old('status', $peminjaman->status) === $opsi)>{{ $opsi }}</option>
                            @endforeach
                        </select>
                        <p class="field-hint">Pilih <strong>Dikembalikan</strong> bila alat sudah kembali ke laboratorium.</p>
                        @error('status')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field {{ $errors->has('tanggal_kembali') ? 'invalid' : '' }}">
                        <label for="tanggal_kembali">Tanggal Kembali</label>
                        <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                               value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali?->toDateString()) }}"
                               min="{{ $peminjaman->tanggal_pinjam->toDateString() }}">
                        <p class="field-hint">Kosongkan untuk memakai tanggal hari ini saat status diubah menjadi Dikembalikan.</p>
                        @error('tanggal_kembali')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field field-full {{ $errors->has('keperluan') ? 'invalid' : '' }}">
                        <label for="keperluan">Keperluan</label>
                        <textarea id="keperluan" name="keperluan" rows="3" maxlength="120">{{ old('keperluan', $peminjaman->keperluan) }}</textarea>
                        @error('keperluan')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </section>

        <aside class="detail-side">
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Ringkasan Transaksi</h2>
                </div>
                <dl class="detail-list detail-list-compact">
                    <div>
                        <dt>Peminjam</dt>
                        <dd>{{ $peminjaman->nama_peminjam }}</dd>
                    </div>
                    <div>
                        <dt>Peralatan</dt>
                        <dd>{{ $peminjaman->peralatan->nama_alat ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Kategori</dt>
                        <dd>{{ $peminjaman->peralatan->kategori->nama_kategori ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Jumlah</dt>
                        <dd>{{ $peminjaman->jumlah }} unit</dd>
                    </div>
                    <div>
                        <dt>Tanggal Pinjam</dt>
                        <dd>{{ $peminjaman->tanggal_pinjam->translatedFormat('d F Y') }}</dd>
                    </div>
                    <div>
                        <dt>Status Saat Ini</dt>
                        <dd><span class="badge {{ $peminjaman->kelasStatus() }}">{{ $peminjaman->status }}</span></dd>
                    </div>
                    <div>
                        <dt>Dicatat Oleh</dt>
                        <dd>{{ $peminjaman->user->name ?? '-' }}</dd>
                    </div>
                </dl>
            </section>
        </aside>
    </div>
@endsection
