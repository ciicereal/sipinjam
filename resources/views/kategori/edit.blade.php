@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Data Relasi &middot; Edit</p>
            <h1 class="page-title">Edit Kategori</h1>
            <p class="page-subtitle">{{ $kategori->nama_kategori }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('kategori.show', $kategori) }}" class="btn btn-ghost">Detail</a>
            <a href="{{ route('kategori.index') }}" class="btn btn-ghost">&larr; Kembali</a>
        </div>
    </header>

    <section class="card card-form">
        <div class="card-header">
            <div>
                <h2 class="card-title">Formulir Kategori</h2>
                <p class="card-subtitle">Perbarui data lalu simpan perubahan.</p>
            </div>
        </div>

        @include('kategori._form', [
            'action' => route('kategori.update', $kategori),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </section>
@endsection
