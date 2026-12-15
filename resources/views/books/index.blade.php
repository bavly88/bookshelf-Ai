<x-layout title="Libri">
    <style>
        .catalog-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
            background: var(--surface);
            padding: 0.9rem 1rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            margin-bottom: 1.35rem;
            box-shadow: var(--shadow-sm);
        }

        .catalog-search {
            flex: 1 1 260px;
            font-size: 0.98rem;
        }

        .catalog-select {
            min-width: 170px;
            font-size: 0.98rem;
        }

        .catalog-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow-x: auto;
            box-shadow: var(--shadow-md);
        }

        .catalog-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .catalog-table thead th {
            padding: 0.95rem 1.15rem;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        .catalog-table tbody td {
            padding: 1rem 1.15rem;
            font-size: 1.02rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .catalog-table tbody tr:last-child td {
            border-bottom: none;
        }

        .catalog-table tbody tr {
            transition: background-color 0.14s ease;
        }

        .catalog-table tbody tr:hover {
            background: #f8faff;
        }

        .cover-thumb {
            width: 48px;
            height: 68px;
            object-fit: cover;
            object-position: top center;
            border-radius: 6px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            display: block;
            flex-shrink: 0;
            background: var(--surface-soft);
        }

        .cover-placeholder {
            width: 48px;
            height: 68px;
            border-radius: 6px;
            background: var(--surface-soft);
            border: 1px dashed #cbd5e1;
            color: var(--muted);
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            user-select: none;
        }

        .book-title-link {
            text-decoration: none;
            color: var(--text);
            font-weight: 650;
            transition: color 0.15s ease;
        }

        .book-title-link:hover {
            color: var(--primary);
        }

        .book-authors {
            color: #334155;
            font-weight: 450;
        }

        .genre-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            font-size: 0.86rem;
            font-weight: 600;
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #e0e7ff;
        }

        .year-col {
            font-variant-numeric: tabular-nums;
            color: var(--muted);
            font-weight: 600;
            white-space: nowrap;
        }

        /* Paginazione moderna */
        .catalog-footer {
            margin-top: 1.25rem;
        }

        .pager-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 0.65rem 0.9rem;
            box-shadow: var(--shadow-sm);
        }

        .pager-status {
            font-size: 0.92rem;
            color: var(--muted);
            font-variant-numeric: tabular-nums;
        }

        .pager-status strong {
            color: var(--text);
        }

        .pager-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            height: 36px;
            padding: 0 0.9rem;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            color: var(--text);
            background: #f8fafc;
            border: 1px solid var(--border);
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        a.pager-btn:hover {
            color: var(--primary);
            border-color: #bfdbfe;
            background: var(--primary-soft);
        }

        .pager-btn.is-disabled {
            opacity: 0.42;
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>

    <form method="GET" action="{{ route('books.index') }}" class="catalog-toolbar">
        <input type="search" name="q" value="{{ $q }}"
               class="catalog-search"
               placeholder="Cerca per titolo o cognome dell'autore...">

        <select name="genre" class="catalog-select" aria-label="Filtra per genere">
            <option value="">Tutti i generi</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre->id }}" @selected((string) request('genre') === (string) $genre->id)>
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cerca</button>
    </form>

    <div class="catalog-card">
        <table class="catalog-table">
            <thead>
                <tr>
                    <th>Copertina</th>
                    <th>Titolo</th>
                    <th>Autori</th>
                    <th>Genere</th>
                    <th>Anno</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($books as $book)
                @php
                    $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($book->title, 0, 2));
                @endphp
                <tr>
                    <td>
                        @if ($book->coverUrl())
                            <img src="{{ $book->coverUrl() }}"
                                 alt="Copertina di {{ $book->title }}"
                                 class="cover-thumb"
                                 loading="lazy"
                                 onerror="this.replaceWith(Object.assign(document.createElement('span'), { className: 'cover-placeholder', textContent: @js($initials) }))">
                        @else
                            <span class="cover-placeholder" aria-hidden="true">{{ $initials }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('books.show', $book) }}" class="book-title-link">
                            {{ $book->title }}
                        </a>
                    </td>
                    <td class="book-authors">
                        {{ $book->authors->pluck('full_name')->join(', ') }}
                    </td>
                    <td>
                        @if ($book->genre?->name)
                            <span class="genre-pill">{{ $book->genre->name }}</span>
                        @endif
                    </td>
                    <td class="year-col">{{ $book->year }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Nessun libro trovato.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="catalog-footer">
        {{ $books->links('pagination.semplice') }}
    </div>
</x-layout>