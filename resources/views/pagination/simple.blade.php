@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="page-btn disabled">&lsaquo; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="page-btn">&lsaquo; Sebelumnya</a>
        @endif

        <span class="page-info">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="page-btn">Berikutnya &rsaquo;</a>
        @else
            <span class="page-btn disabled">Berikutnya &rsaquo;</span>
        @endif
    </nav>
@endif
