@php
    $kategori = $kategori ?? null;
@endphp

<form action="{{ $action }}" method="POST" class="form" novalidate>
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    @include('partials.errors')

    <div class="form-grid">
        <div class="field {{ $errors->has('nama_kategori') ? 'invalid' : '' }}">
            <label for="nama_kategori">Nama Kategori <span class="required">*</span></label>
            <input type="text" id="nama_kategori" name="nama_kategori"
                   value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
                   placeholder="Contoh: Alat Ukur" maxlength="60" required>
            @error('nama_kategori')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field {{ $errors->has('penanggung_jawab') ? 'invalid' : '' }}">
            <label for="penanggung_jawab">Penanggung Jawab <span class="required">*</span></label>
            <input type="text" id="penanggung_jawab" name="penanggung_jawab"
                   value="{{ old('penanggung_jawab', $kategori->penanggung_jawab ?? '') }}"
                   placeholder="Contoh: Lab. Elektronika Dasar" maxlength="80" required>
            @error('penanggung_jawab')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field {{ $errors->has('lokasi_penyimpanan') ? 'invalid' : '' }}">
            <label for="lokasi_penyimpanan">Lokasi Penyimpanan <span class="required">*</span></label>
            <input type="text" id="lokasi_penyimpanan" name="lokasi_penyimpanan"
                   value="{{ old('lokasi_penyimpanan', $kategori->lokasi_penyimpanan ?? '') }}"
                   placeholder="Contoh: Lemari A1 - Gedung TULT 03" maxlength="80" required>
            @error('lokasi_penyimpanan')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field field-full {{ $errors->has('keterangan') ? 'invalid' : '' }}">
            <label for="keterangan">Keterangan</label>
            <textarea id="keterangan" name="keterangan" rows="3" maxlength="255"
                      placeholder="Deskripsi singkat isi kategori (opsional)">{{ old('keterangan', $kategori->keterangan ?? '') }}</textarea>
            @error('keterangan')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>
