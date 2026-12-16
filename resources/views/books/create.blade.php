<x-layout title="Nuovo libro">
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

        .book-form-card form.stack {
            max-width: 100%;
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

        .book-form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.65rem;
            margin-top: 0.35rem;
            padding-top: 1.05rem;
            border-top: 1px solid #f1f5f9;
        }

        .book-form-actions button[type="submit"] {
            min-width: 145px;
        }

        @media (max-width: 640px) {
            .book-form-card {
                padding: 1.15rem;
                margin-bottom: 4.5rem;
            }

            .book-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .book-form-actions button[type="submit"],
            .book-form-actions .btn-secondary {
                width: 100%;
                height: 42px;
            }
        }
    </style>

    <div class="book-top-bar">
        <a href="{{ route('books.index') }}" class="back-link">&larr; Torna all'elenco</a>
        <span class="form-helper-badge">Aggiungi un nuovo volume al catalogo</span>
    </div>

    <div class="book-form-card">
        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="stack">
            @csrf
            @include('books._form')

            <div class="book-form-actions">
                <a href="{{ route('books.index') }}" class="btn-secondary" style="text-decoration: none;">Annulla</a>
                <button type="submit">Salva libro</button>
            </div>
        </form>
    </div>
</x-layout>