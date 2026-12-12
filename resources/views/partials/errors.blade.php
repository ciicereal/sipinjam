@if ($errors->any())
    <div class="alert alert-danger alert-block" role="alert">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 8v5m0 3h.01" stroke-linecap="round"/>
        </svg>
        <div>
            <strong>Data belum bisa disimpan. Periksa {{ $errors->count() }} kolom berikut:</strong>
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
