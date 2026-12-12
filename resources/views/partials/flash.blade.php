@if (session('sukses'))
    <div class="alert alert-success" role="status">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="m5 13 4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>{{ session('sukses') }}</span>
    </div>
@endif

@if (session('gagal'))
    <div class="alert alert-danger" role="alert">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 8v5m0 3h.01" stroke-linecap="round"/>
        </svg>
        <span>{{ session('gagal') }}</span>
    </div>
@endif
