<x-layout :title="'Modifica: ' . $book->title">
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

        .form-helper-badge {
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--muted);
        }

        .book-form-card {
            max-width: 720px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.65rem;
            box-shadow: var(--shadow-md);
        }

        .book-form-card form > div:not(.form-actions),
        .book-form-card form.stack {
            max-width: 100%;
            display: grid;
            gap: 1.1rem;
        }

        .book-form-card select[multiple] {
            height: auto;
            min-height: 118px;
            padding: 0.55rem 0.7rem;
            line-height: 1.45;
        }

        .book-form-card input[type="file"] {
            height: auto;
            padding: 0.55rem 0.75rem;
            background: #f8fafc;
        }

        .book-form-card input[type="file"]::file-selector-button {
            margin-right: 0.75rem;
            padding: 0.35rem 0.75rem;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--surface);
            color: var(--text);
            font: inherit;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .book-form-card input[type="file"]::file-selector-button:hover {
            background: #e2e8f0;
        }

        .form-hint {
            display: block;
            margin-top: 0.35rem;
            font-size: 0.8rem;
            color: var(--muted);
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
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: var(--text);
        }

        @media (max-width: 640px) {
            .book-form-card {
                padding: 1.15rem;
                margin-bottom: 4.5rem;
            }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .form-actions button[type="submit"],
            .form-actions .btn-cancel {
                width: 100%;
                height: 42px;
            }
        }
    </style>

    <div class="form-top-bar">
        <a href="{{ route('books.show', $book) }}" class="back-link">&larr; Torna al libro</a>
        <span class="form-helper-badge">Modifica i dettagli del volume</span>
    </div>

    <div class="book-form-card">
        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')   {{-- i form conoscono solo GET e POST: aggiunge il campo nascosto _method=PUT --}}

            @include('books._form', ['book' => $book])

            <div>
                <label for="rename_author_name">Rinomina autore selezionato (opzionale)</label>
                <input type="text"
                       id="rename_author_name"
                       name="rename_author_name"
                       value="{{ old('rename_author_name') }}"
                       placeholder="Es. Klara Rossi (aggiorna il primo autore selezionato)">
                @error('rename_author_name')
                    <p class="error">{{ $message }}</p>
                @enderror
                <span class="form-hint">
                    Se compilato, aggiorna direttamente il nome del primo autore selezionato nella lista qui sopra.
                </span>
            </div>

            <div class="form-actions">
                <a href="{{ route('books.show', $book) }}" class="btn-cancel">Annulla</a>
                <button type="submit">Aggiorna</button>
            </div>
        </form>
    </div>
</x-layout>