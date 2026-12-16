@if ($paginator->hasPages())
    <style>
        .bs-pagination {
            margin-top: 2rem;
            padding: 0.75rem 1.05rem;
            background: var(--surface, #ffffff);
            border: 1px solid var(--border, #e2e8f0);
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .bs-pagination-controls {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .bs-pagination a.bs-page-btn,
        .bs-pagination span.bs-page-btn,
        .bs-pagination a.bs-page-num,
        .bs-pagination span.bs-page-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            min-width: 38px;
            height: 38px;
            padding: 0 0.9rem;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 650;
            line-height: 1;
            text-decoration: none;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #1e293b;
            font-variant-numeric: tabular-nums;
            transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease;
        }

        .bs-pagination a.bs-page-btn:hover,
        .bs-pagination a.bs-page-num:hover {
            background: #eef2ff;
            border-color: #c7d2fe;
            color: #3730a3;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(55, 48, 163, 0.1);
        }

        .bs-pagination span.bs-page-num.is-active {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .bs-pagination span.bs-page-btn.is-disabled {
            opacity: 0.42;
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
            pointer-events: none;
        }

        .bs-pagination .bs-page-dots {
            padding: 0 0.25rem;
            color: #94a3b8;
            font-weight: 700;
        }

        .bs-pagination .bs-pagination-page {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            height: 34px;
            padding: 0 0.85rem;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.84rem;
            font-weight: 600;
            color: #64748b;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .bs-pagination .bs-pagination-page strong {
            color: #0f172a;
            font-weight: 700;
        }

        @media (max-width: 560px) {
            .bs-pagination {
                justify-content: center;
            }
        }
    </style>

    <nav class="bs-pagination" role="navigation" aria-label="Paginazione libri">
        <div class="bs-pagination-controls">
            @if ($paginator->onFirstPage())
                <span class="bs-page-btn is-disabled" aria-disabled="true">&larr; Precedente</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="bs-page-btn" rel="prev">&larr; Precedente</a>
            @endif

            @if (isset($elements) && is_array($elements))
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="bs-page-dots">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="bs-page-num is-active" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="bs-page-num">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="bs-page-btn" rel="next">Successiva &rarr;</a>
            @else
                <span class="bs-page-btn is-disabled" aria-disabled="true">Successiva &rarr;</span>
            @endif
        </div>

        @if (method_exists($paginator, 'lastPage'))
            <span class="bs-pagination-page">
                <span>Pagina</span>
                <strong>{{ $paginator->currentPage() }}</strong>
                <span>di</span>
                <strong>{{ $paginator->lastPage() }}</strong>
            </span>
        @endif
    </nav>
@endif