<x-layout title="Autori">
    <style>
        .authors-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .authors-toolbar-hint {
            font-size: 0.88rem;
            color: var(--muted);
            font-weight: 500;
        }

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
            padding: 0.9rem 1.15rem;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .authors-table tbody td {
            padding: 0.95rem 1.15rem;
            font-size: 0.98rem;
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

        .author-cell {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            min-width: 0;
        }

        .author-mini-avatar {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid rgba(37, 99, 235, 0.18);
            font-size: 0.76rem;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            user-select: none;
        }

        .author-link {
            text-decoration: none;
            color: var(--text);
            font-weight: 700;
            transition: color 0.15s ease;
            word-break: break-word;
        }

        .author-link:hover {
            color: var(--primary);
        }

        .nationality-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.22rem 0.62rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 600;
            text-transform: capitalize;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .books-count-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            padding: 0.22rem 0.6rem;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            background: var(--primary-soft);
            color: var(--primary);
            white-space: nowrap;
        }

        .books-count-badge.is-zero {
            background: #f1f5f9;
            color: var(--muted);
        }

        .row-actions {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.45rem;
            white-space: nowrap;
        }

        .btn-edit-sm {
            height: 34px;
            padding: 0 0.85rem;
            border-radius: var(--radius-sm);
            background: var(--primary);
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.84rem;
            line-height: 1;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
            flex-shrink: 0;
            transition: transform 0.12s ease, background-color 0.16s ease;
        }

        .btn-edit-sm:hover,
        .btn-edit-sm:focus,
        .btn-edit-sm:visited {
            background: var(--primary-hover);
            color: #ffffff !important;
            text-decoration: none !important;
        }

        .btn-delete-sm {
            height: 34px;
            padding: 0 0.8rem;
            font-size: 0.84rem;
            line-height: 1;
        }

        .authors-empty {
            padding: 1.5rem 1.15rem !important;
            text-align: center;
            color: var(--muted);
        }

        .catalog-footer {
            margin-top: 1.25rem;
        }

        @media (max-width: 640px) {
            .authors-card {
                border-radius: var(--radius-md);
            }

            .authors-table thead th {
                padding: 0.75rem 0.8rem;
                font-size: 0.72rem;
            }

            .authors-table tbody td {
                padding: 0.8rem;
                font-size: 0.92rem;
            }

            .author-cell {
                gap: 0.55rem;
            }

            .author-mini-avatar {
                width: 28px;
                height: 28px;
                font-size: 0.7rem;
            }

            .nationality-pill {
                padding: 0.18rem 0.5rem;
                font-size: 0.76rem;
            }

            .catalog-footer {
                padding-bottom: 4.5rem;
            }
        }
    </style>

    @php
        $currentUser = auth()->user();
    @endphp

    @auth
        <div class="authors-toolbar">
            <span class="authors-toolbar-hint">Gestisci gli autori presenti nel catalogo</span>
            <a href="{{ route('authors.create') }}" class="btn">+ Nuovo autore</a>
        </div>
    @endauth

    <div class="authors-card">
        <table class="authors-table">
            <thead>
                <tr>
                    <th>Autore</th>
                    <th>Nazionalità</th>
                    <th>Libri</th>
                    @auth
                        <th style="text-align: right;">Azioni</th>
                    @endauth
                </tr>
            </thead>
            <tbody>
            @forelse ($authors as $author)
                @php
                    $displayName = trim((string) ($author->full_name ?? trim(($author->first_name ?? '') . ' ' . ($author->last_name ?? ''))));
                    $parts = preg_split('/\s+/', $displayName) ?: [];
                    $initials = count($parts) >= 2
                        ? \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($parts[0], 0, 1) . \Illuminate\Support\Str::substr(end($parts), 0, 1))
                        : \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($displayName ?: 'AU', 0, 2));
                    $count = (int) ($author->books_count ?? $author->books->count());
                    $canManageAuthor = $currentUser && $author->isOwnedBy($currentUser);
                @endphp
                <tr>
                    <td>
                        <div class="author-cell">
                            <span class="author-mini-avatar" aria-hidden="true">{{ $initials }}</span>
                            <a href="{{ route('authors.show', $author) }}" class="author-link">
                                {{ $displayName ?: 'Autore sconosciuto' }}
                            </a>
                        </div>
                    </td>
                    <td>
                        @if (!empty($author->nationality))
                            <span class="nationality-pill">{{ $author->nationality }}</span>
                        @else
                            <span style="color: var(--muted);">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="books-count-badge {{ $count === 0 ? 'is-zero' : '' }}">
                            {{ $count }}
                        </span>
                    </td>
                    @auth
                        <td style="text-align: right;">
                            @if ($canManageAuthor)
                                <div class="row-actions">
                                    <a href="{{ route('authors.edit', $author) }}" class="btn-edit-sm">Modifica</a>
                                    <form method="POST"
                                          action="{{ route('authors.destroy', $author) }}"
                                          class="inline"
                                          onsubmit="return confirm('Eliminare l\'autore {{ addslashes($displayName) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-delete-sm">Elimina</button>
                                    </form>
                                </div>
                            @else
                                <span style="color: var(--muted); font-size: 0.85rem;">-</span>
                            @endif
                        </td>
                    @endauth
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->check() ? 4 : 3 }}" class="authors-empty">Nessun autore trovato.</td>
                </tr>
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