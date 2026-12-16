<x-layout :title="'Modifica autore: ' . $author->full_name">
    <style>
        .form-top-bar {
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

        .book-form-card {
            max-width: 720px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.65rem;
            box-shadow: var(--shadow-md);
        }

        .book-form-card form > div:not(.form-actions) {
            max-width: 100%;
            display: grid;
            gap: 1.1rem;
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.65rem;
            margin-top: 1.25rem;
            padding-top: 1.05rem;
            border-top: 1px solid #f1f5f9;
        }

        .form-actions button[type="submit"] {
            min-width: 135px;
        }

        .btn-cancel {
            height: 42px;
            padding: 0 1.05rem;
            border-radius: var(--radius-sm);
            background: var(--surface-soft);
            color: #334155;
            border: 1px solid var(--border);
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .danger-zone {
            max-width: 720px;
            margin-top: 1.25rem;
            padding: 1.15rem 1.4rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .danger-zone-text {
            font-size: 0.9rem;
            color: #7f1d1d;
        }

        .danger-zone-text strong {
            display: block;
            font-size: 0.95rem;
            margin-bottom: 0.15rem;
        }
    </style>

    <div class="form-top-bar">
        <a href="{{ route('authors.show', $author) }}" class="back-link">&larr; Torna all'autore</a>
    </div>

    <div class="book-form-card">
        <form method="POST" action="{{ route('authors.update', $author) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('authors._form', ['author' => $author])

            <div class="form-actions">
                <a href="{{ route('authors.show', $author) }}" class="btn-cancel">Annulla</a>
                <button type="submit">Aggiorna autore</button>
            </div>
        </form>
    </div>

    <div class="danger-zone">
        <div class="danger-zone-text">
            <strong>Elimina autore</strong>
            L'autore verrà rimosso dal catalogo (i suoi libri resteranno salvati senza questo autore).
        </div>
        <form method="POST"
              action="{{ route('authors.destroy', $author) }}"
              class="inline"
              onsubmit="return confirm('Sei sicuro di voler eliminare {{ addslashes($author->full_name) }}?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger">Elimina autore</button>
        </form>
    </div>
</x-layout>