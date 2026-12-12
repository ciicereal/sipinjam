@php
    $terpilih = old('kategori_id', $peralatan->kategori_id ?? $kategoriTerakhir ?? '');
@endphp

<form action="{{ $action }}" method="POST" class="form" novalidate>
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    @include('partials.errors')

    <div class="form-grid">
        <div class="field {{ $errors->has('nama_alat') ? 'invalid' : '' }}">
            <label for="nama_alat">Nama Alat <span class="required">*</span></label>
            <input type="text" id="nama_alat" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat ?? '') }}"
                   placeholder="Contoh: Osiloskop Digital" maxlength="100" required>
            @error('nama_alat')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field {{ $errors->has('kode_alat') ? 'invalid' : '' }}">
            <label for="kode_alat">Kode Alat <span class="required">*</span></label>
            <input type="text" id="kode_alat" name="kode_alat" value="{{ old('kode_alat', $peralatan->kode_alat ?? '') }}"
                   placeholder="Contoh: ELK-05" maxlength="20" required>
            <p class="field-hint">Kode harus unik, dipakai sebagai identitas alat di laboratorium.</p>
            @error('kode_alat')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field {{ $errors->has('kategori_id') ? 'invalid' : '' }}">
            <label for="kategori_id">Kategori <span class="required">*</span></label>
            <select id="kategori_id" name="kategori_id" required>
                <option value="">&mdash; Pilih kategori &mdash;</option>
                @foreach ($daftarKategori as $k)
                    <option value="{{ $k->id }}" @selected((string) $terpilih === (string) $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
            @if (! isset($peralatan) && $kategoriTerakhir)
                <p class="field-hint">Terisi otomatis dari kategori terakhir yang Anda pakai pada sesi ini.</p>
            @endif
            @error('kategori_id')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field {{ $errors->has('jumlah_unit') ? 'invalid' : '' }}">
            <label for="jumlah_unit">Jumlah Unit <span class="required">*</span></label>
            <input type="number" id="jumlah_unit" name="jumlah_unit" value="{{ old('jumlah_unit', $peralatan->jumlah_unit ?? 1) }}"
                   min="1" max="500" step="1" required>
            @error('jumlah_unit')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field {{ $errors->has('kondisi') ? 'invalid' : '' }}">
            <label for="kondisi">Kondisi <span class="required">*</span></label>
            <select id="kondisi" name="kondisi" required>
                <option value="">&mdash; Pilih kondisi &mdash;</option>
                @foreach (\App\Models\Peralatan::daftarKondisi() as $kondisi)
                    <option value="{{ $kondisi }}" @selected(old('kondisi', $peralatan->kondisi ?? '') === $kondisi)>{{ $kondisi }}</option>
                @endforeach
            </select>
            @error('kondisi')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
        <a href="{{ route('peralatan.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>
