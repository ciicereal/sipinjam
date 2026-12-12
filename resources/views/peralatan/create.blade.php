@extends('layouts.app')

@section('title', 'Tambah Peralatan')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Data Utama &middot; Tambah</p>
            <h1 class="page-title">Tambah Peralatan</h1>
            <p class="page-subtitle">Daftarkan alat laboratorium baru dan hubungkan dengan kategorinya.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peralatan.index') }}" class="btn btn-ghost">&larr; Kembali ke daftar</a>
        </div>
    </header>

    <section class="card card-form">
        <div class="card-header">
            <div>
                <h2 class="card-title">Formulir Peralatan</h2>
                <p class="card-subtitle">Kolom bertanda <span class="required">*</span> wajib diisi.</p>
            </div>
        </div>

        @include('peralatan._form', [
            'action' => route('peralatan.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Peralatan',
            'peralatan' => null,
        ])
    </section>
@endsection
