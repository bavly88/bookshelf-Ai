<x-layout title="Libri">
    <style>
        .catalog-toolbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(148, 163, 184, 0.35);
            border-radius: var(--radius-lg);
            padding: 1rem 1.15rem;
            box-shadow: 0 10px 25px -12px rgba(15, 23, 42, 0.14);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .catalog-search {
            flex: 1 1 260px;
            min-width: 200px;
        }

        .catalog-genre {
            min-width: 190px;
        }

        .books-grid {
            position: relative;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 1.35rem;
            padding: 1.4rem;
            border-radius: 20px;
            background:
                radial-gradient(650px circle at 10% 10%, rgba(37, 99, 235, 0.08), transparent 55%),
                radial-gradient(650px circle at 90% 85%, rgba(79, 70, 229, 0.08), transparent 55%),
                rgba(255, 255, 255, 0.45);
            border: 1px solid rgba(148, 163, 184, 0.28);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.7), 0 12px 30px -18px rgba(15, 23, 42, 0.16);
        }

        .book-card {
            position: relative;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.34);
            border-radius: var(--radius-lg);
            padding: 1.15rem;
            box-shadow: 0 6px 18px -8px rgba(15, 23, 42, 0.10), 0 1px 2px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .book-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #2563eb, #6366f1, #0ea5e9);
            opacity: 0;
            transition: opacity 0.18s ease;
        }

        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 32px -12px rgba(37, 99, 235, 0.18), 0 4px 12px -4px rgba(15, 23, 42, 0.08);
            border-color: rgba(37, 99, 235, 0.42);
        }

        .book-card:hover::before {
            opacity: 1;
        }

        .book-card-top {
            display: grid;
            grid-template-columns: 76px 1fr;
            gap: 1rem;
            align-items: start;
        }

        .book-card-cover {
            width: 76px;
            aspect-ratio: 2 / 3;
            border-radius: var(--radius-sm);
            overflow: hidden;
            border: 1px solid #cbd5e1;
            background: linear-gradient(145deg, #e0e7ff, #f8fafc);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            color: var(--primary);
            box-shadow: 0 4px 10px -4px rgba(15, 23, 42, 0.15);
            user-select: none;
        }

        .book-card-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .book-card-title {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 750;
            line-height: 1.3;
            letter-spacing: -0.015em;
        }

        .book-card-title a {
            color: var(--text);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .book-card-title a:hover {
            color: var(--primary);
        }

        .book-card-authors {
            margin: 0.3rem 0 0;
            font-size: 0.9rem;
            color: var(--muted);
            font-weight: 500;
        }

        .book-card-meta {
            margin-top: 0.55rem;
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .card-genre-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.62rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 650;
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #c7d2fe;
        }

        .card-year-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: #f1f5f9;
            color: var(--muted);
            font-variant-numeric: tabular-nums;
        }

        .book-card-footer {
            padding-top: 0.85rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .card-social-actions {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .card-like-btn {
            height: 32px;
            padding: 0 0.72rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            background: #f8fafc;
            color: #475569;
            border: 1px solid var(--border);
        }

        .card-like-btn:hover,
        button.card-like-btn.is-liked,
        button.card-like-btn.is-liked:hover {
            background: #ffe4e6;
            color: #be123c;
            border-color: #fda4af;
            transform: none;
        }

        .card-comments-link {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            height: 32px;
            padding: 0 0.72rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            background: #eef2ff;
            color: #3730a3;
            border: 1px solid #e0e7ff;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .card-comments-link:hover {
            background: #e0e7ff;
            color: #1e1b4b;
        }

        .card-right-actions {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            flex-wrap: wrap;
        }

        .card-edit-link {
            height: 30px;
            padding: 0 0.65rem;
            border-radius: var(--radius-sm);
            background: var(--primary);
            color: #ffffff !important;
            font-size: 0.78rem;
            font-weight: 650;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.15s ease;
        }

        .card-edit-link:hover,
        .card-edit-link:focus,
        .card-edit-link:visited {
            background: var(--primary-hover);
            color: #ffffff !important;
            text-decoration: none !important;
        }

        .card-delete-btn {
            height: 30px;
            padding: 0 0.65rem;
            font-size: 0.78rem;
            line-height: 1;
        }

        .card-open-link {
            font-size: 0.84rem;
            font-weight: 650;
            color: var(--primary);
            text-decoration: none;
        }

        .card-open-link:hover {
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .catalog-empty {
            background: rgba(255, 255, 255, 0.92);
            border: 1px dashed #94a3b8;
            border-radius: var(--radius-lg);
            padding: 2.25rem 1.5rem;
            text-align: center;
            color: var(--muted);
        }

        @media (max-width: 600px) {
            .books-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
                padding: 0.9rem;
                border-radius: 16px;
                padding-bottom: 4.5rem;
            }

            .book-card {
                padding: 1rem;
                gap: 0.85rem;
            }

            .book-card-top {
                grid-template-columns: 64px 1fr;
                gap: 0.85rem;
            }

            .book-card-cover {
                width: 64px;
            }

            .catalog-toolbar {
                padding: 0.85rem;
                gap: 0.6rem;
            }

            .catalog-search {
                flex: 1 1 100%;
                min-width: 0;
            }

            .catalog-genre {
                flex: 1 1 auto;
                min-width: 0;
            }

            .catalog-toolbar button[type="submit"],
            .catalog-toolbar .btn-secondary {
                flex: 0 0 auto;
            }
        }
    </style>

    @php
        $selectedGenre = $genreId ?? request('genre', '');
        $likedIds = collect($likedBookIds ?? [])->map(fn ($id) => (int) $id)->all();
        $currentUser = auth()->user();
    @endphp

    <form method="GET" action="{{ route('books.index') }}" class="catalog-toolbar">
        <input type="search"
               name="q"
               value="{{ $q ?? request('q', '') }}"
               class="catalog-search"
               placeholder="Cerca per titolo o autore...">

        <select name="genre" class="catalog-genre" aria-label="Filtra per genere">
            <option value="">Tutti i generi</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre->id }}" @selected((string) $selectedGenre === (string) $genre->id)>
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cerca</button>

        @if (! empty($q) || ! empty($selectedGenre))
            <a href="{{ route('books.index') }}" class="btn-secondary" style="text-decoration: none;">Reset</a>
        @endif
    </form>

    @if ($books->isEmpty())
        <div class="catalog-empty">
            <p style="margin: 0 0 0.75rem; font-weight: 600; color: var(--text);">Nessun libro trovato con questi filtri.</p>
            <a href="{{ route('books.index') }}" class="btn-secondary" style="text-decoration: none;">Mostra tutti i libri</a>
        </div>
    @else
        <div class="books-grid">
            @foreach ($books as $book)
                @php
                    $cover = $book->coverUrl();
                    $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($book->title), 0, 2));
                    $likesCount = $book->liked_by_count ?? 0;
                    $commentsCount = $book->comments_count ?? 0;
                    $isLiked = (bool) ($book->is_liked_by_me ?? false)
                        || (bool) ($book->is_liked ?? false)
                        || in_array((int) $book->id, $likedIds, true);
                    $canManageBook = $currentUser && $book->isOwnedBy($currentUser);
                @endphp

                <article class="book-card">
                    <div class="book-card-top">
                        <a href="{{ route('books.show', $book) }}" class="book-card-cover" tabindex="-1">
                            @if ($cover)
                                <img src="{{ $cover }}"
                                     alt="Copertina di {{ $book->title }}"
                                     onerror="this.remove(); this.parentElement.textContent = '{{ $initials }}';">
                            @else
                                <span>{{ $initials }}</span>
                            @endif
                        </a>

                        <div>
                            <h2 class="book-card-title">
                                <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                            </h2>

                            <p class="book-card-authors">
                                @forelse ($book->authors as $author)
                                    {{ $author->full_name }}@if (! $loop->last), @endif
                                @empty
                                    Autore sconosciuto
                                @endforelse
                            </p>

                            <div class="book-card-meta">
                                @if ($book->genre?->name)
                                    <span class="card-genre-pill">{{ $book->genre->name }}</span>
                                @endif
                                @if ($book->year)
                                    <span class="card-year-pill">{{ $book->year }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="book-card-footer">
                        <div class="card-social-actions">
                            @auth
                                <form method="POST" action="{{ route('books.like', $book) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="card-like-btn {{ $isLiked ? 'is-liked' : '' }}">
                                        <span>{{ $isLiked ? '♥' : '♡' }}</span>
                                        <span>{{ $likesCount }}</span>
                                    </button>
                                </form>
                            @else
                                <span class="card-like-btn" style="cursor: default;">♡ {{ $likesCount }}</span>
                            @endauth

                            <a href="{{ route('books.show', $book) }}#comments-heading" class="card-comments-link">
                                <span>💬</span>
                                <span>{{ $commentsCount }}</span>
                            </a>
                        </div>

                        <div class="card-right-actions">
                            @if ($canManageBook)
                                <a href="{{ route('books.edit', $book) }}" class="card-edit-link">Modifica</a>
                                <form method="POST"
                                      action="{{ route('books.destroy', $book) }}"
                                      class="inline"
                                      onsubmit="return confirm('Eliminare il libro {{ addslashes($book->title) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger card-delete-btn">Elimina</button>
                                </form>
                            @endif

                            <a href="{{ route('books.show', $book) }}" class="card-open-link">Dettagli &rarr;</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if (method_exists($books, 'links'))
            {{ $books->withQueryString()->links('pagination.semplice') }}
        @endif
    @endif
</x-layout>