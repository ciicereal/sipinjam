@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Data Relasi &middot; Tambah</p>
            <h1 class="page-title">Tambah Kategori</h1>
            <p class="page-subtitle">Buat wadah baru untuk mengelompokkan peralatan laboratorium.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('kategori.index') }}" class="btn btn-ghost">&larr; Kembali</a>
        </div>
    </header>

    <section class="card card-form">
        <div class="card-header">
            <div>
                <h2 class="card-title">Formulir Kategori</h2>
                <p class="card-subtitle">Kolom bertanda <span class="required">*</span> wajib diisi.</p>
            </div>
        </div>

        @include('kategori._form', [
            'action' => route('kategori.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Kategori',
        ])
    </section>
@endsection
