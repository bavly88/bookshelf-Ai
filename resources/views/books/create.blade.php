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

        .book-form-card {
            max-width: 680px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.6rem;
            box-shadow: var(--shadow-md);
        }

        .book-form-card form.stack {
            max-width: 100%;
            gap: 1.05rem;
        }

        .book-form-card select[multiple] {
            height: auto;
            min-height: 112px;
            padding: 0.5rem 0.65rem;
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
            justify-content: flex-end;
            margin-top: 0.35rem;
            padding-top: 1rem;
            border-top: 1px solid #f1f5f9;
        }

        .book-form-actions button[type="submit"] {
            min-width: 140px;
        }

        @media (max-width: 640px) {
            .book-form-card {
                padding: 1.15rem;
            }

            .book-form-actions button[type="submit"] {
                width: 100%;
            }
        }
    </style>

    <div class="book-top-bar">
        <a href="{{ route('books.index') }}" class="back-link">&larr; Torna all'elenco</a>
    </div>

    <div class="book-form-card">
        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="stack">
            @include('books._form')
            <div class="book-form-actions">
                <button type="submit">Salva</button>
            </div>
        </form>
    </div>
</x-layout>