{{-- Pagination: newer / page x of y / older. --}}
@if ($paginator->hasPages())
    <nav class="flex items-center justify-between border-t-2 border-ink pt-3 text-sm font-semibold" aria-label="Pages">
        @if ($paginator->onFirstPage())
            <span class="text-muted/60">← Newer</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="hover:text-accent">← Newer</a>
        @endif
        <span class="text-muted">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="hover:text-accent">Older →</a>
        @else
            <span class="text-muted/60">Older →</span>
        @endif
    </nav>
@endif
