@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        <p class="pagination-info">
            Menampilkan {{ $paginator->firstItem() }}&ndash;{{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} data
        </p>

        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-link is-disabled">&lsaquo; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-link" rel="prev">&lsaquo; Sebelumnya</a>
            @endif

            @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $halaman => $url)
                @if ($halaman === $paginator->currentPage())
                    <span class="page-link is-active" aria-current="page">{{ $halaman }}</span>
                @else
                    <a href="{{ $url }}" class="page-link">{{ $halaman }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-link" rel="next">Berikutnya &rsaquo;</a>
            @else
                <span class="page-link is-disabled">Berikutnya &rsaquo;</span>
            @endif
        </div>
    </nav>
@endif
