@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Stránkování">
        @if ($paginator->onFirstPage())
            <span class="disabled">&laquo; Předchozí</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">&laquo; Předchozí</a>
        @endif
        <span>Strana {{ $paginator->currentPage() }} z {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Další &raquo;</a>
        @else
            <span class="disabled">Další &raquo;</span>
        @endif
    </nav>
@endif
