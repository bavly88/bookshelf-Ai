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

        .author-top-actions {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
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
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.16);
        }

        .author-edit-btn {
            height: 36px;
            padding: 0 0.85rem;
            font-size: 0.88rem;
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
            padding: 0.95rem 1.25rem;
            text-decoration: none;
            color: var(--text);
        }

        .author-book-main {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
        }

        .author-book-thumb {
            width: 38px;
            height: 54px;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid var(--border);
            background: linear-gradient(145deg, #eef2ff, #f8fafc);
            color: var(--primary);
            font-size: 0.78rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            user-select: none;
        }

        .author-book-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .author-book-info {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
            min-width: 0;
        }

        .author-book-title {
            font-weight: 700;
            font-size: 1rem;
            color: var(--text);
            transition: color 0.15s ease;
            word-break: break-word;
        }

        .author-book-link:hover .author-book-title {
            color: var(--primary);
        }

        .author-book-genre {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--muted);
        }

        .author-book-meta {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-shrink: 0;
        }

        .author-book-year {
            font-variant-numeric: tabular-nums;
            font-size: 0.82rem;
            font-weight: 650;
            color: var(--muted);
            background: var(--surface-soft);
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            white-space: nowrap;
        }

        .author-book-arrow {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--primary);
            white-space: nowrap;
        }

        .author-books-empty {
            padding: 1.5rem 1.25rem;
            margin: 0;
            color: var(--muted);
            text-align: center;
        }

        @media (max-width: 640px) {
            .author-books-card {
                margin-bottom: 4.5rem;
            }

            .author-book-link {
                padding: 0.85rem 1rem;
                gap: 0.65rem;
            }

            .author-book-thumb {
                width: 34px;
                height: 48px;
            }

            .author-book-title {
                font-size: 0.95rem;
            }

            .author-book-meta {
                gap: 0.45rem;
            }

            .author-book-arrow {
                display: none;
            }
        }
    </style>

    @php
        $booksCount = $author->books_count ?? $author->books->count();
    @endphp

    <div class="author-top-bar">
        <a href="{{ route('authors.index') }}" class="back-link">&larr; Tutti gli autori</a>
        <div class="author-top-actions">
            <span class="author-count-pill">
                {{ $booksCount }} {{ $booksCount === 1 ? 'libro' : 'libri' }}
            </span>
            @auth
                <a href="{{ route('authors.edit', $author) }}" class="btn author-edit-btn">Modifica autore</a>
            @endauth
        </div>
    </div>

    <div class="author-books-card">
        <ul class="author-books-list">
            @forelse ($author->books as $book)
                @php
                    $coverUrl = method_exists($book, 'coverUrl') ? $book->coverUrl() : null;
                    $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($book->title), 0, 2));
                @endphp
                <li class="author-book-item">
                    <a href="{{ route('books.show', $book) }}" class="author-book-link">
                        <div class="author-book-main">
                            <span class="author-book-thumb" aria-hidden="true">
                                @if ($coverUrl)
                                    <img src="{{ $coverUrl }}"
                                         alt=""
                                         data-fallback="{{ $initials }}"
                                         onerror="this.remove(); this.parentElement.textContent = this.dataset.fallback;">
                                @else
                                    {{ $initials }}
                                @endif
                            </span>
                            <div class="author-book-info">
                                <span class="author-book-title">{{ $book->title }}</span>
                                @if ($book->genre?->name)
                                    <span class="author-book-genre">{{ $book->genre->name }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="author-book-meta">
                            @if ($book->year)
                                <span class="author-book-year">{{ $book->year }}</span>
                            @endif
                            <span class="author-book-arrow">Dettagli &rarr;</span>
                        </div>
                    </a>
                </li>
            @empty
                <li class="author-books-empty">Nessun libro associato a questo autore.</li>
            @endforelse
        </ul>
    </div>
</x-layout>