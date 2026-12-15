<x-layout title="Autori">
    <style>
        .authors-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow-x: auto;
            box-shadow: var(--shadow-md);
        }

        .authors-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .authors-table thead th {
            padding: 0.95rem 1.15rem;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        .authors-table tbody td {
            padding: 1rem 1.15rem;
            font-size: 1.02rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .authors-table tbody tr:last-child td {
            border-bottom: none;
        }

        .authors-table tbody tr {
            transition: background-color 0.14s ease;
        }

        .authors-table tbody tr:hover {
            background: #f8faff;
        }

        .author-link {
            text-decoration: none;
            color: var(--text);
            font-weight: 650;
            transition: color 0.15s ease;
        }

        .author-link:hover {
            color: var(--primary);
        }

        .nationality-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.24rem 0.65rem;
            border-radius: 999px;
            font-size: 0.86rem;
            font-weight: 600;
            text-transform: capitalize;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .books-count-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            padding: 0.22rem 0.6rem;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            background: var(--primary-soft);
            color: var(--primary);
        }

        .books-count-badge.is-zero {
            background: #f1f5f9;
            color: var(--muted);
        }
    </style>

    <div class="authors-card">
        <table class="authors-table">
            <thead>
                <tr>
                    <th>Autore</th>
                    <th>Nazionalità</th>
                    <th>Libri</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($authors as $author)
                @php
                    $count = $author->books_count ?? $author->books->count();
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('authors.show', $author) }}" class="author-link">
                            {{ $author->full_name ?? trim(($author->first_name ?? '') . ' ' . ($author->last_name ?? '')) }}
                        </a>
                    </td>
                    <td>
                        @if (!empty($author->nationality))
                            <span class="nationality-pill">{{ $author->nationality }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="books-count-badge {{ $count === 0 ? 'is-zero' : '' }}">
                            {{ $count }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Nessun autore trovato.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($authors, 'links'))
        <div class="catalog-footer">
            {{ $authors->links('pagination.semplice') }}
        </div>
    @endif
</x-layout>