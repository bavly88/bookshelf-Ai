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
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            height: 42px;
            text-decoration: none;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.94rem;
            padding: 0 0.85rem;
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
            height: 42px;
            padding: 0 0.85rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.16);
        }

        .author-edit-btn {
            height: 42px;
            padding: 0 1.1rem;
            font-size: 0.95rem;
            text-decoration: none !important;
            box-shadow: var(--shadow-sm);
        }

        .author-delete-btn {
            height: 42px;
            padding: 0 1.05rem;
            font-size: 0.95rem;
            box-shadow: var(--shadow-sm);
        }

        .author-detail-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.65rem;
            box-shadow: var(--shadow-md);
            margin-bottom: 1.6rem;
            display: grid;
            grid-template-columns: 168px 1fr;
            gap: 1.75rem;
            align-items: start;
        }

        .author-photo-box {
            width: 168px;
            aspect-ratio: 3 / 4;
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px dashed #cbd5e1;
            background: linear-gradient(145deg, #f8fafc, #eef2ff);
            color: var(--primary);
            font-size: 2rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            user-select: none;
        }

        .author-photo-box.has-photo {
            border-style: solid;
            border-color: var(--border);
        }

        .author-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .author-meta-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.15rem 1.5rem;
        }

        .author-meta-item {
            padding-bottom: 0.9rem;
            border-bottom: 1px solid #f1f5f9;
            min-width: 0;
        }

        .author-meta-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 0.35rem;
        }

        .author-meta-value {
            font-size: 1rem;
            font-weight: 650;
            color: var(--text);
            word-break: break-word;
        }

        .nationality-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.24rem 0.68rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 650;
            text-transform: capitalize;
            background: var(--primary-soft);
            color: var(--primary);
        }

        .author-bio-box {
            margin-top: 1.15rem;
            padding-top: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .author-bio-text {
            margin: 0;
            color: var(--text);
            font-size: 0.98rem;
            line-height: 1.6;
            white-space: pre-line;
        }

        .author-bio-empty {
            margin: 0;
            color: var(--muted);
            font-size: 0.94rem;
            font-style: italic;
        }

        .author-section-title {
            margin: 0 0 0.85rem;
            font-size: 1.15rem;
            font-weight: 750;
            color: var(--text);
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

        @media (max-width: 780px) {
            .author-meta-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .back-link,
            .author-count-pill,
            .author-edit-btn,
            .author-delete-btn {
                height: 36px;
                font-size: 0.85rem;
                padding: 0 0.8rem;
            }

            .author-detail-card {
                grid-template-columns: 1fr;
                padding: 1.15rem;
                gap: 1.15rem;
            }

            .author-photo-box {
                width: 124px;
            }

            .author-meta-grid {
                grid-template-columns: 1fr;
                gap: 0.85rem;
            }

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
        $currentUser = auth()->user();
        $booksCount = $author->books_count ?? $author->books->count();
        $photoUrl = method_exists($author, 'photoUrl') ? $author->photoUrl() : null;
        $nameParts = preg_split('/\s+/', trim((string) $author->full_name)) ?: [];
        $authorInitials = count($nameParts) >= 2
            ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($nameParts[0], 0, 1) . \Illuminate\Support\Str::substr(end($nameParts), 0, 1))
            : \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim((string) $author->full_name) ?: 'AU', 0, 2));
        $canManageAuthor = $currentUser && $author->isOwnedBy($currentUser);
    @endphp

    <div class="author-top-bar">
        <a href="{{ route('authors.index') }}" class="back-link">&larr; Tutti gli autori</a>
        <div class="author-top-actions">
            <span class="author-count-pill">
                {{ $booksCount }} {{ $booksCount === 1 ? 'libro inserito' : 'libri inseriti' }}
            </span>
            @if ($canManageAuthor)
                <a href="{{ route('authors.edit', $author) }}" class="btn author-edit-btn">Modifica autore</a>
                <form method="POST"
                      action="{{ route('authors.destroy', $author) }}"
                      class="inline"
                      onsubmit="return confirm('Eliminare l\'autore {{ addslashes($author->full_name) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger author-delete-btn">Elimina autore</button>
                </form>
            @endif
        </div>
    </div>

    <div class="author-detail-card">
        <div class="author-photo-box {{ $photoUrl ? 'has-photo' : '' }}" aria-hidden="true">
            @if ($photoUrl)
                <img src="{{ $photoUrl }}"
                     alt="{{ $author->full_name }}"
                     data-fallback="{{ $authorInitials }}"
                     onerror="this.classList.remove('has-photo'); this.parentElement.classList.remove('has-photo'); this.remove(); this.parentElement.textContent = this.dataset.fallback;">
            @else
                {{ $authorInitials }}
            @endif
        </div>

        <div>
            <div class="author-meta-grid">
                <div class="author-meta-item">
                    <div class="author-meta-label">Nome completo</div>
                    <div class="author-meta-value">{{ $author->full_name }}</div>
                </div>

                <div class="author-meta-item">
                    <div class="author-meta-label">Nazionalità</div>
                    <div class="author-meta-value">
                        @if (!empty($author->nationality))
                            <span class="nationality-badge">{{ $author->nationality }}</span>
                        @else
                            <span style="color: var(--muted);">-</span>
                        @endif
                    </div>
                </div>

                <div class="author-meta-item">
                    <div class="author-meta-label">Data di nascita</div>
                    <div class="author-meta-value">
                        @if ($author->birth_date)
                            {{ $author->birth_date->format('d/m/Y') }}
                        @else
                            <span style="color: var(--muted);">-</span>
                        @endif
                    </div>
                </div>

                <div class="author-meta-item">
                    <div class="author-meta-label">Libri inseriti</div>
                    <div class="author-meta-value">{{ $booksCount }}</div>
                </div>

                <div class="author-meta-item">
                    <div class="author-meta-label">Inserito da</div>
                    <div class="author-meta-value">{{ $author->user?->name ?? '-' }}</div>
                </div>
            </div>

            <div class="author-bio-box">
                <div class="author-meta-label">Presentazione</div>
                @if (!empty($author->bio))
                    <p class="author-bio-text">{{ $author->bio }}</p>
                @else
                    <p class="author-bio-empty">Nessuna presentazione inserita per questo autore.</p>
                @endif
            </div>
        </div>
    </div>

    <h2 class="author-section-title">Libri inseriti</h2>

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