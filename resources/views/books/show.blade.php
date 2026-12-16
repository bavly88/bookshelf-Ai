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

        .book-cover-wrap {
            display: flex;
            justify-content: center;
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
            background: linear-gradient(145deg, #eef2ff, #f8fafc);
            border: 1px dashed #cbd5e1;
            color: var(--primary);
            font-size: 1.5rem;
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

        .social-bar {
            margin-top: 1.25rem;
            padding-top: 1.1rem;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .social-stats-inline {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
            color: var(--muted);
            font-size: 0.92rem;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .btn-like {
            height: 38px;
            padding: 0 0.95rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 700;
            background: #f8fafc;
            color: #475569;
            border: 1px solid var(--border);
        }

        .btn-like:hover,
        button.btn-like.is-liked,
        button.btn-like.is-liked:hover {
            background: #ffe4e6;
            color: #be123c;
            border-color: #fda4af;
            transform: none;
        }

        .comments-card {
            margin-top: 1.5rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-sm);
        }

        .comments-title {
            margin: 0 0 1rem;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--text);
            font-variant-numeric: tabular-nums;
        }

        .comment-form {
            display: grid;
            gap: 0.65rem;
            margin-bottom: 1.5rem;
        }

        .comment-form textarea {
            width: 100%;
            min-height: 92px;
            resize: vertical;
        }

        .comment-form-footer {
            display: flex;
            justify-content: flex-end;
        }

        .comment-list {
            display: grid;
            gap: 0.85rem;
        }

        .comment-item {
            padding: 0.9rem 1rem;
            border-radius: var(--radius-md);
            background: #f8fafc;
            border: 1px solid var(--border);
        }

        .comment-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.45rem;
            font-size: 0.86rem;
        }

        .comment-author {
            font-weight: 700;
            color: var(--text);
        }

        .comment-date {
            color: var(--muted);
        }

        .comment-body {
            margin: 0;
            font-size: 0.95rem;
            color: var(--text);
            white-space: pre-line;
            word-break: break-word;
        }

        .comment-delete-btn {
            height: 28px;
            padding: 0 0.65rem;
            font-size: 0.78rem;
            background: transparent;
            color: var(--danger);
            border: 1px solid #fecaca;
        }

        .comment-delete-btn:hover {
            background: #fef2f2;
            color: #b91c1c;
            transform: none;
        }

        @media (max-width: 640px) {
            .book-detail-card,
            .comments-card {
                padding: 1.1rem;
                gap: 1.15rem;
            }

            .book-detail-card {
                grid-template-columns: 1fr;
            }

            .book-cover-wrap img.book-cover-lg,
            .book-cover-placeholder {
                width: 148px;
            }

            .comment-form-footer button[type="submit"] {
                width: 100%;
            }
        }
    </style>

    @php
        $coverUrl = $book->coverUrl();
        $hasCover = (bool) $coverUrl;
        $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($book->title), 0, 2));
        $likesCount = (int) ($book->liked_by_count ?? $book->likedBy()->count());
        $commentsCount = (int) ($book->comments_count ?? $book->comments->count());
        $likedByMe = (bool) ($isLikedByMe ?? $book->is_liked_by_me ?? false);
        $commentsLabel = $commentsCount === 1 ? 'commento' : 'commenti';
        $currentUser = auth()->user();
    @endphp

    <div class="book-top-bar">
        <a href="{{ route('books.index') }}" class="back-link">&larr; Torna all'elenco</a>

        {{-- Pulsanti visibili solo al proprietario o all'amministratore.
             Il controllo vero e' nel controller: nascondere un pulsante non protegge niente. --}}
        @if ($currentUser && $book->isOwnedBy($currentUser))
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
    </div>

    <div class="book-detail-card">
        <div class="book-cover-wrap">
            @if ($hasCover)
                <img src="{{ $coverUrl }}"
                     alt="Copertina di {{ $book->title }}"
                     class="book-cover-lg"
                     onerror="this.remove(); const p = this.parentElement.querySelector('.book-cover-placeholder'); if (p) p.style.display = 'flex';">
                <span class="book-cover-placeholder" style="display: none;" aria-hidden="true">{{ $initials }}</span>
            @else
                <span class="book-cover-placeholder" aria-hidden="true">{{ $initials }}</span>
            @endif
        </div>

        <div>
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

            <div class="social-bar">
                <div class="social-stats-inline">
                    <span>♥ {{ $likesCount }} {{ $likesCount === 1 ? 'mi piace' : 'mi piace' }}</span>
                    <span>·</span>
                    <a href="#comments-heading" style="color: inherit; text-decoration: none;">
                        💬 {{ $commentsCount }} {{ $commentsLabel }}
                    </a>
                </div>

                @auth
                    <form method="POST" action="{{ route('books.like', $book) }}" class="inline">
                        @csrf
                        <button type="submit" class="btn-like {{ $likedByMe ? 'is-liked' : '' }}">
                            <span>{{ $likedByMe ? '♥ Ti piace' : '♡ Mi piace' }}</span>
                            <span>({{ $likesCount }})</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary" style="text-decoration: none;">
                        Accedi per mettere mi piace o commentare
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <section class="comments-card" aria-labelledby="comments-heading">
        <h2 id="comments-heading" class="comments-title">Commenti ({{ $commentsCount }})</h2>

        @auth
            <form method="POST" action="{{ route('books.comments.store', $book) }}" class="comment-form">
                @csrf
                <label for="comment-body">Scrivi un commento su questo libro</label>
                <textarea id="comment-body"
                          name="body"
                          maxlength="1000"
                          placeholder="Cosa ne pensi di questo libro? Lascia un commento..."
                          required>{{ old('body') }}</textarea>
                @error('body')
                    <p class="error">{{ $message }}</p>
                @enderror
                <div class="comment-form-footer">
                    <button type="submit">Pubblica commento</button>
                </div>
            </form>
        @endauth

        <div class="comment-list">
            @forelse ($book->comments as $comment)
                <article class="comment-item">
                    <div class="comment-head">
                        <div>
                            <span class="comment-author">{{ $comment->user?->name ?? 'Utente' }}</span>
                            @if ($comment->created_at)
                                <span class="comment-date">· {{ $comment->created_at->diffForHumans() }}</span>
                            @endif
                        </div>

                        @if ($currentUser)
                            @php
                                $canDeleteComment = $currentUser->isAdmin()
                                    || (int) $comment->user_id === (int) $currentUser->id
                                    || (int) $book->user_id === (int) $currentUser->id;
                            @endphp

                            @if ($canDeleteComment)
                                <form method="POST"
                                      action="{{ route('comments.destroy', $comment) }}"
                                      class="inline"
                                      onsubmit="return confirm('Eliminare questo commento?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="comment-delete-btn">Elimina</button>
                                </form>
                            @endif
                        @endif
                    </div>
                    <p class="comment-body">{{ $comment->body }}</p>
                </article>
            @empty
                <p class="book-meta-value is-muted" style="margin: 0;">
                    Nessun commento ancora. @auth Scrivi il primo qui sopra! @endauth
                </p>
            @endforelse
        </div>
    </section>
</x-layout>