@extends('layouts.app')

@section('title', 'Edit Peralatan')

@section('content')
    <header class="page-header">
        <div>
            <p class="eyebrow">Data Utama &middot; Edit</p>
            <h1 class="page-title">Edit Peralatan</h1>
            <p class="page-subtitle">{{ $peralatan->nama_alat }} &mdash; kode {{ $peralatan->kode_alat }}.</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('peralatan.show', $peralatan) }}" class="btn btn-ghost">Detail</a>
            <a href="{{ route('peralatan.index') }}" class="btn btn-ghost">&larr; Kembali ke daftar</a>
        </div>
    </header>

    <section class="card card-form">
        <div class="card-header">
            <div>
                <h2 class="card-title">Formulir Peralatan</h2>
                <p class="card-subtitle">Perbarui data lalu simpan perubahan.</p>
            </div>
        </div>

        @include('peralatan._form', [
            'action' => route('peralatan.update', $peralatan),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
            'peralatan' => $peralatan,
            'kategoriTerakhir' => null,
        ])
    </section>
@endsection
