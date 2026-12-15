{{-- Paginazione in HTML semplice, senza Tailwind ne' Bootstrap.
     Laravel 13 non include piu' le viste "default" e "simple-default". --}}
@if ($paginator->hasPages())
    <nav class="pager-bar" aria-label="Paginazione">
        @if ($paginator->onFirstPage())
            <span class="pager-btn is-disabled" aria-disabled="true">&laquo; Precedente</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pager-btn">&laquo; Precedente</a>
        @endif

        @if (method_exists($paginator, 'lastPage'))
            <span class="pager-status">
                Pagina <strong>{{ $paginator->currentPage() }}</strong> di <strong>{{ $paginator->lastPage() }}</strong>
            </span>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pager-btn">Successiva &raquo;</a>
        @else
            <span class="pager-btn is-disabled" aria-disabled="true">Successiva &raquo;</span>
        @endif
    </nav>
@endif