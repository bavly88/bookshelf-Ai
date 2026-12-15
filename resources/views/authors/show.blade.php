<x-layout :title="$author->full_name">
    <style>
        .author-top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.35rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.94rem;
            padding: 0.45rem 0.75rem;
            border-radius: var(--radius-sm);
            background: var(--surface);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            transition: color 0.15s ease, border-color 0.15s ease, background-color 0.15s ease;
        }

        .back-link:hover {
            color: var(--primary);
            border-color: #bfdbfe;
            background: var(--primary-soft);
        }

        .author-count-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.28rem 0.72rem;
            border-radius: 999px;
            font-size: 0.86rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            background: var(--primary-soft);
            color: var(--primary);
        }

        .author-books-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .author-books-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .author-book-item {
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.14s ease;
        }

        .author-book-item:last-child {
            border-bottom: none;
        }

        .author-book-item:hover {
            background: #f8faff;
        }

        .author-book-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
            text-decoration: none;
            color: var(--text);
        }

        .author-book-title {
            font-weight: 650;
            font-size: 1.02rem;
            color: var(--text);
            transition: color 0.15s ease;
        }

        .author-book-link:hover .author-book-title {
            color: var(--primary);
        }

        .author-book-year {
            font-variant-numeric: tabular-nums;
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--muted);
            white-space: nowrap;
        }

        .author-books-empty {
            padding: 1.25rem;
            margin: 0;
            color: var(--muted);
        }
    </style>

    <div class="author-top-bar">
        <a href="{{ route('authors.index') }}" class="back-link">&larr; Tutti gli autori</a>
        <span class="author-count-pill">
            {{ $author->books->count() }} {{ $author->books->count() === 1 ? 'libro' : 'libri' }}
        </span>
    </div>

    <div class="author-books-card">
        <ul class="author-books-list">
            @forelse ($author->books as $book)
                <li class="author-book-item">
                    <a href="{{ route('books.show', $book) }}" class="author-book-link">
                        <span class="author-book-title">{{ $book->title }}</span>
                        @if ($book->year)
                            <span class="author-book-year">({{ $book->year }})</span>
                        @endif
                    </a>
                </li>
            @empty
                <li class="author-books-empty">Nessun libro.</li>
            @endforelse
        </ul>
    </div>
</x-layout>