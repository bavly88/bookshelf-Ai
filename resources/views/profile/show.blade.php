<x-layout title="Mio profilo" :hide-title="true">
<style>
    .profile-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .profile-identity {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        min-width: 0;
    }

    .profile-avatar {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: var(--primary-soft, #dbeafe);
        color: var(--primary, #2563eb);
        font-weight: 800;
        font-size: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #bfdbfe;
        flex-shrink: 0;
    }

    .profile-title {
        margin: 0;
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--text, #0f172a);
        line-height: 1.2;
    }

    .profile-subtitle {
        margin: 0.2rem 0 0;
        font-size: 0.88rem;
        color: var(--muted, #64748b);
        word-break: break-word;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--surface, #ffffff);
        border: 1px solid var(--border, #e2e8f0);
        border-radius: var(--radius-lg, 14px);
        padding: 1.15rem 1.25rem;
        box-shadow: var(--shadow-sm, 0 1px 2px rgba(0, 0, 0, 0.04));
    }

    .stat-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--muted, #64748b);
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .stat-value {
        margin-top: 0.35rem;
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--text, #0f172a);
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .profile-section {
        margin-bottom: 2.25rem;
    }

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin: 0 0 1rem;
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--text, #0f172a);
        font-variant-numeric: tabular-nums;
    }

    .my-books-list {
        display: grid;
        gap: 0.9rem;
    }

    .my-book-card {
        display: grid;
        grid-template-columns: 64px 1fr auto;
        gap: 1rem;
        align-items: center;
        background: var(--surface, #ffffff);
        border: 1px solid var(--border, #e2e8f0);
        border-radius: var(--radius-md, 10px);
        padding: 0.85rem 1rem;
        box-shadow: var(--shadow-sm, 0 1px 2px rgba(0, 0, 0, 0.04));
    }

    .my-book-cover {
        width: 64px;
        aspect-ratio: 2 / 3;
        border-radius: 6px;
        overflow: hidden;
        background: var(--surface-soft, #f1f5f9);
        border: 1px solid var(--border, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.85rem;
        color: var(--muted, #64748b);
        flex-shrink: 0;
    }

    .my-book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
    }

    .my-book-title {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
    }

    .my-book-title a {
        color: var(--text, #0f172a);
        text-decoration: none;
    }

    .my-book-title a:hover {
        color: var(--primary, #2563eb);
    }

    .my-book-meta {
        margin: 0.2rem 0 0.45rem;
        font-size: 0.86rem;
        color: var(--muted, #64748b);
    }

    .social-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        font-variant-numeric: tabular-nums;
    }

    .social-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.22rem 0.62rem;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .social-badge--likes {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #be123c;
    }

    .social-badge--comments {
        background: #eef2ff;
        border: 1px solid #e0e7ff;
        color: #3730a3;
    }

    .my-book-actions {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .btn-ghost-sm {
        display: inline-flex;
        align-items: center;
        height: 34px;
        padding: 0 0.75rem;
        border-radius: 7px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid var(--border, #e2e8f0);
        background: #f8fafc;
        color: #1e293b;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }

    .btn-ghost-sm:hover {
        background: var(--primary-soft, #dbeafe);
        color: var(--primary, #2563eb);
        border-color: #bfdbfe;
    }

    .activity-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.25rem;
    }

    .activity-card {
        background: var(--surface, #ffffff);
        border: 1px solid var(--border, #e2e8f0);
        border-radius: var(--radius-lg, 14px);
        padding: 1.15rem;
        box-shadow: var(--shadow-sm, 0 1px 2px rgba(0, 0, 0, 0.04));
    }

    .activity-item {
        padding: 0.7rem 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .activity-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .activity-item:first-child {
        padding-top: 0;
    }

    .empty-box {
        padding: 1.25rem;
        border-radius: var(--radius-md, 10px);
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        color: var(--muted, #64748b);
        font-size: 0.92rem;
    }

    @media (max-width: 720px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.7rem;
            margin-bottom: 1.5rem;
        }

        .stats-grid .stat-card:last-child {
            grid-column: 1 / -1;
        }

        .stat-card {
            padding: 0.9rem 1rem;
        }

        .stat-value {
            font-size: 1.45rem;
        }

        .activity-grid {
            grid-template-columns: 1fr;
            padding-bottom: 4.5rem;
        }

        .my-book-card {
            grid-template-columns: 56px 1fr;
            padding: 0.8rem;
        }

        .my-book-cover {
            width: 56px;
        }

        .my-book-actions {
            grid-column: 1 / -1;
        }

        .profile-header > .btn {
            width: 100%;
        }
    }
</style>

@php
    $profileName = trim((string) $user->name);
    $nameParts = preg_split('/\s+/', $profileName) ?: [];
    $profileInitials = count($nameParts) >= 2
        ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($nameParts[0], 0, 1) . \Illuminate\Support\Str::substr(end($nameParts), 0, 1))
        : \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($profileName, 0, 2));
@endphp

<div class="profile-header">
    <div class="profile-identity">
        <div class="profile-avatar">
            {{ $profileInitials }}
        </div>
        <div>
            <h1 class="profile-title">{{ $user->name }}</h1>
            <p class="profile-subtitle">
                {{ $user->email }}
                @if ($user->created_at)
                    · Membro dal {{ $user->created_at->format('d/m/Y') }}
                @endif
            </p>
        </div>
    </div>

    <a href="{{ route('books.create') }}" class="btn">+ Aggiungi libro</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Libri aggiunti</div>
        <div class="stat-value">{{ $totalBooksAdded }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Mi piace ricevuti</div>
        <div class="stat-value">{{ $totalLikesReceived }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Commenti ricevuti</div>
        <div class="stat-value">{{ $totalCommentsReceived }}</div>
    </div>
</div>

<section class="profile-section">
    <h2 class="section-heading">I miei libri ({{ $totalBooksAdded }})</h2>

    @if ($myBooks->isEmpty())
        <div class="empty-box">
            Non hai ancora aggiunto nessun libro. <a href="{{ route('books.create') }}">Inserisci il tuo primo libro</a>.
        </div>
    @else
        <div class="my-books-list">
            @foreach ($myBooks as $book)
                @php
                    $cover = $book->coverUrl();
                    $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($book->title), 0, 2));
                    $bookLikes = (int) ($book->liked_by_count ?? 0);
                    $bookComments = (int) ($book->comments_count ?? 0);
                @endphp
                <article class="my-book-card">
                    <div class="my-book-cover">
                        @if ($cover)
                            <img src="{{ $cover }}"
                                 alt="Copertina di {{ $book->title }}"
                                 onerror="this.remove(); this.parentElement.textContent = '{{ $initials }}';">
                        @else
                            <span>{{ $initials }}</span>
                        @endif
                    </div>

                    <div>
                        <h3 class="my-book-title">
                            <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a>
                        </h3>
                        <p class="my-book-meta">
                            {{ $book->authors->pluck('full_name')->join(', ') ?: 'Autore sconosciuto' }}
                            @if ($book->genre?->name)
                                · {{ $book->genre->name }}
                            @endif
                            @if ($book->year)
                                · {{ $book->year }}
                            @endif
                        </p>
                        <div class="social-badges">
                            <span class="social-badge social-badge--likes">
                                ♥ {{ $bookLikes }} mi piace
                            </span>
                            <span class="social-badge social-badge--comments">
                                💬 {{ $bookComments }} {{ $bookComments === 1 ? 'commento' : 'commenti' }}
                            </span>
                        </div>
                    </div>

                    <div class="my-book-actions">
                        <a href="{{ route('books.show', $book) }}" class="btn-ghost-sm">Apri e commenta</a>
                        <a href="{{ route('books.edit', $book) }}" class="btn-ghost-sm">Modifica</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<div class="activity-grid">
    <section class="activity-card">
        <h2 class="section-heading">Libri che ti piacciono ({{ $likedBooks->count() }})</h2>

        @forelse ($likedBooks as $likedBook)
            <div class="activity-item">
                <a href="{{ route('books.show', $likedBook) }}" style="font-weight: 700; text-decoration: none; color: var(--text, #0f172a);">
                    {{ $likedBook->title }}
                </a>
                <div style="font-size: 0.84rem; color: var(--muted, #64748b); margin-top: 0.15rem; font-variant-numeric: tabular-nums;">
                    {{ $likedBook->authors->pluck('full_name')->join(', ') ?: 'Autore sconosciuto' }}
                    · ♥ {{ $likedBook->liked_by_count ?? 0 }} · 💬 {{ $likedBook->comments_count ?? 0 }}
                </div>
            </div>
        @empty
            <p class="empty-box" style="margin: 0;">Non hai ancora messo "Mi piace" a nessun libro.</p>
        @endforelse
    </section>

    <section class="activity-card">
        <h2 class="section-heading">I tuoi ultimi commenti</h2>

        @forelse ($myComments as $comment)
            <div class="activity-item">
                <div style="font-size: 0.84rem; color: var(--muted, #64748b);">
                    Su
                    <a href="{{ route('books.show', $comment->book) }}" style="font-weight: 700; color: var(--primary, #2563eb); text-decoration: none;">
                        {{ $comment->book->title }}
                    </a>
                    @if ($comment->created_at)
                        · {{ $comment->created_at->diffForHumans() }}
                    @endif
                </div>
                <p style="margin: 0.3rem 0 0; font-size: 0.92rem; color: var(--text, #0f172a); word-break: break-word;">
                    {{ \Illuminate\Support\Str::limit($comment->body, 140) }}
                </p>
            </div>
        @empty
            <p class="empty-box" style="margin: 0;">Non hai ancora pubblicato nessun commento.</p>
        @endforelse
    </section>
</div>
</x-layout>