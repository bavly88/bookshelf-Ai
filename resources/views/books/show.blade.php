<x-layout :title="$book->title">
    <style>
        .book-top-bar {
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

        .book-owner-actions {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .book-detail-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 1.75rem;
            align-items: start;
        }

        .book-cover-wrap img.book-cover-lg {
            width: 190px;
            max-width: 100%;
            aspect-ratio: 2 / 3;
            object-fit: cover;
            object-position: top center;
            border-radius: var(--radius-md);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            display: block;
            flex-shrink: 0;
            background: var(--surface-soft);
        }

        .book-cover-placeholder {
            width: 190px;
            max-width: 100%;
            aspect-ratio: 2 / 3;
            border-radius: var(--radius-md);
            background: var(--surface-soft);
            border: 1px dashed #cbd5e1;
            color: var(--muted);
            font-size: 1.4rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            user-select: none;
        }

        .book-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem 1.5rem;
        }

        .book-meta-item {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .book-meta-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
        }

        .book-meta-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text);
        }

        .book-meta-value.is-muted {
            color: var(--muted);
            font-weight: 500;
        }

        .book-meta-value.is-num {
            font-variant-numeric: tabular-nums;
        }

        .author-inline-link {
            text-decoration: none;
            color: var(--primary);
            font-weight: 650;
            transition: color 0.15s ease;
        }

        .author-inline-link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .genre-pill {
            display: inline-flex;
            align-items: center;
            width: fit-content;
            padding: 0.25rem 0.68rem;
            border-radius: 999px;
            font-size: 0.86rem;
            font-weight: 600;
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #e0e7ff;
        }

        @media (max-width: 640px) {
            .book-detail-card {
                grid-template-columns: 1fr;
                padding: 1.15rem;
                gap: 1.25rem;
            }
        }
    </style>

    @php
        $hasCover = (bool) $book->coverUrl();
        $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($book->title, 0, 2));
    @endphp

    <div class="book-top-bar">
        <a href="{{ route('books.index') }}" class="back-link">&larr; Torna all'elenco</a>

        {{-- Pulsanti visibili solo al proprietario. Il controllo vero e' nel controller:
             nascondere un pulsante non protegge niente. --}}
        @auth
            @if ((int) $book->user_id === (int) auth()->id())
                <div class="book-owner-actions">
                    <a class="btn" href="{{ route('books.edit', $book) }}">Modifica</a>

                    {{-- Eliminare con un form, non con un link: una GET non deve modificare dati --}}
                    <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline"
                          onsubmit="return confirm('Eliminare il libro?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Elimina</button>
                    </form>
                </div>
            @endif
        @endauth
    </div>

    <div class="book-detail-card">
        <div class="book-cover-wrap">
            @if ($hasCover)
                <img src="{{ $book->coverUrl() }}"
                     alt="Copertina di {{ $book->title }}"
                     class="book-cover-lg"
                     onerror="this.remove(); const p = this.parentElement.querySelector('.book-cover-placeholder'); if (p) p.style.display = 'flex';">
                <span class="book-cover-placeholder" style="display: none;" aria-hidden="true">{{ $initials }}</span>
            @else
                <span class="book-cover-placeholder" aria-hidden="true">{{ $initials }}</span>
            @endif
        </div>

        <div class="book-meta-grid">
            <div class="book-meta-item">
                <span class="book-meta-label">Autori</span>
                <span class="book-meta-value">
                    @forelse ($book->authors as $author)
                        <a href="{{ route('authors.show', $author) }}" class="author-inline-link">{{ $author->full_name }}</a>@if (! $loop->last), @endif
                    @empty
                        <span class="is-muted">-</span>
                    @endforelse
                </span>
            </div>

            <div class="book-meta-item">
                <span class="book-meta-label">Genere</span>
                @if ($book->genre?->name)
                    <span class="genre-pill">{{ $book->genre->name }}</span>
                @else
                    <span class="book-meta-value is-muted">-</span>
                @endif
            </div>

            <div class="book-meta-item">
                <span class="book-meta-label">Anno</span>
                <span class="book-meta-value is-num {{ empty($book->year) ? 'is-muted' : '' }}">
                    {{ $book->year ?? '-' }}
                </span>
            </div>

            <div class="book-meta-item">
                <span class="book-meta-label">Pagine</span>
                <span class="book-meta-value is-num {{ empty($book->pages) ? 'is-muted' : '' }}">
                    {{ $book->pages ?? '-' }}
                </span>
            </div>

            <div class="book-meta-item">
                <span class="book-meta-label">ISBN</span>
                <span class="book-meta-value is-num {{ empty($book->isbn) ? 'is-muted' : '' }}">
                    {{ $book->isbn ?? '-' }}
                </span>
            </div>

            <div class="book-meta-item">
                <span class="book-meta-label">Inserito da</span>
                <span class="book-meta-value {{ empty($book->user?->name) ? 'is-muted' : '' }}">
                    {{ $book->user?->name ?? '-' }}
                </span>
            </div>
        </div>
    </div>
</x-layout>