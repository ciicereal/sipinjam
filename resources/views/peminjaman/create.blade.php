@extends('layouts.app')

@section('title', 'Catat Peminjaman')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Transaksi &middot; Tambah</p>
            <h1 class="page-title">Catat Peminjaman</h1>
            <p class="page-subtitle">Pilih peralatan, tentukan jumlah pinjam, lalu simpan transaksi.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peminjaman.index') }}" class="btn btn-ghost">&larr; Kembali</a>
        </div>
    </header>

    <div class="detail-grid detail-grid-tight">
        <section class="card card-form">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Formulir Peminjaman</h2>
                    <p class="card-subtitle">Kolom bertanda <span class="required">*</span> wajib diisi.</p>
                </div>
            </div>

            <form action="{{ route('peminjaman.store') }}" method="POST" class="form" novalidate>
                @csrf
                @include('partials.errors')

                <div class="form-grid">
                    <div class="field field-full {{ $errors->has('peralatan_id') ? 'invalid' : '' }}">
                        <label for="peralatan_id">Peralatan <span class="required">*</span></label>
                        <select id="peralatan_id" name="peralatan_id" required
                                data-stok-target="#info-stok">
                            <option value="">&mdash; Pilih peralatan &mdash;</option>
                            @foreach ($daftarPeralatan as $alat)
                                <option value="{{ $alat->id }}"
                                        data-stok="{{ $alat->stokTersedia() }}"
                                        @selected((string) old('peralatan_id', $peralatanTerpilih) === (string) $alat->id)>
                                    {{ $alat->nama_alat }} ({{ $alat->kode_alat }}) &middot; {{ $alat->kategori->nama_kategori ?? '-' }} &middot; stok {{ $alat->stokTersedia() }}
                                </option>
                            @endforeach
                        </select>
                        <p class="field-hint" id="info-stok">Pilih peralatan untuk melihat stok yang tersedia.</p>
                        @error('peralatan_id')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field {{ $errors->has('nama_peminjam') ? 'invalid' : '' }}">
                        <label for="nama_peminjam">Nama Peminjam <span class="required">*</span></label>
                        <input type="text" id="nama_peminjam" name="nama_peminjam"
                               value="{{ old('nama_peminjam') }}" placeholder="Contoh: Budi Santoso" maxlength="80" required>
                        @error('nama_peminjam')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field {{ $errors->has('jumlah') ? 'invalid' : '' }}">
                        <label for="jumlah">Jumlah Pinjam <span class="required">*</span></label>
                        <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', 1) }}"
                               min="1" max="100" step="1" required>
                        @error('jumlah')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field {{ $errors->has('tanggal_pinjam') ? 'invalid' : '' }}">
                        <label for="tanggal_pinjam">Tanggal Pinjam <span class="required">*</span></label>
                        <input type="date" id="tanggal_pinjam" name="tanggal_pinjam"
                               value="{{ old('tanggal_pinjam', now()->toDateString()) }}"
                               max="{{ now()->toDateString() }}" required>
                        @error('tanggal_pinjam')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field field-full {{ $errors->has('keperluan') ? 'invalid' : '' }}">
                        <label for="keperluan">Keperluan</label>
                        <textarea id="keperluan" name="keperluan" rows="3" maxlength="120"
                                  placeholder="Contoh: Praktikum Elektronika Dasar modul 3">{{ old('keperluan') }}</textarea>
                        @error('keperluan')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </section>

        <aside class="detail-side">
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title">Catatan Petugas</h2>
                </div>
                <ul class="rule-list">
                    <li>Status awal transaksi otomatis <strong>Dipinjam</strong>.</li>
                    <li>Jumlah pinjam tidak boleh melebihi stok tersedia.</li>
                    <li>Tanggal pinjam tidak boleh melewati hari ini.</li>
                    <li>Petugas pencatat otomatis diambil dari sesi login: <strong>{{ auth()->user()->name }}</strong>.</li>
                </ul>
            </section>
        </aside>
    </div>

    <script>
        (function () {
            const pilih = document.getElementById('peralatan_id');
            const info = document.getElementById('info-stok');
            if (!pilih || !info) return;

            const perbarui = () => {
                const opsi = pilih.options[pilih.selectedIndex];
                const stok = opsi ? opsi.dataset.stok : null;
                info.textContent = stok !== null && stok !== undefined
                    ? 'Stok tersedia saat ini: ' + stok + ' unit.'
                    : 'Pilih peralatan untuk melihat stok yang tersedia.';
            };

            pilih.addEventListener('change', perbarui);
            perbarui();
        })();
    </script>
@endsection
