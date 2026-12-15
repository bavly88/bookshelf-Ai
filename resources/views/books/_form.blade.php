@php
    $bookModel = $book ?? null;
    $selectedAuthors = collect(old('author_ids', $bookModel?->authors?->pluck('id')->all() ?? []))
        ->map(fn ($id) => (string) $id)
        ->all();
    $selectedGenre = (string) old('genre_id', $bookModel?->genre_id ?? '');
    $currentCover = $bookModel?->coverUrl();
    $titleForInitials = old('title', $bookModel?->title ?? 'LB');
    $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim($titleForInitials) ?: 'LB', 0, 2));
@endphp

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
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 1.65rem;
        box-shadow: var(--shadow-md);
        max-width: 860px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.1rem 1.25rem;
    }

    .field-group {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .field-group.is-full {
        grid-column: 1 / -1;
    }

    .field-label {
        font-size: 0.9rem;
        font-weight: 700;
        color: #1e293b;
    }

    .field-hint {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--muted);
    }

    .form-grid input[type="text"],
    .form-grid input[type="number"],
    .form-grid select {
        width: 100%;
        height: 44px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: #f8fafc;
        color: var(--text);
        font-size: 0.96rem;
    }

    .form-grid input[type="text"]:focus,
    .form-grid input[type="number"]:focus,
    .form-grid select:focus {
        background: var(--surface);
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-soft);
    }

    .form-grid select[multiple] {
        height: auto;
        min-height: 112px;
        padding: 0.45rem;
    }

    .form-grid select[multiple] option {
        padding: 0.4rem 0.65rem;
        border-radius: 6px;
        margin-bottom: 2px;
    }

    .form-grid select[multiple] option:checked {
        background: var(--primary);
        color: #ffffff;
    }

    .cover-uploader {
        display: grid;
        grid-template-columns: 108px 1fr;
        gap: 1.15rem;
        align-items: center;
        padding: 1rem;
        border-radius: var(--radius-md);
        background: #f8fafc;
        border: 1px solid var(--border);
    }

    .cover-preview-box {
        width: 108px;
        aspect-ratio: 2 / 3;
        border-radius: var(--radius-sm);
        overflow: hidden;
        border: 1px solid var(--border);
        background: var(--surface-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .cover-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
    }

    .cover-preview-placeholder {
        font-size: 1rem;
        font-weight: 800;
        color: var(--muted);
        user-select: none;
    }

    .file-dropzone {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 0.45rem;
        min-height: 120px;
        padding: 1rem 1.15rem;
        border-radius: var(--radius-md);
        border: 1.5px dashed #cbd5e1;
        background: var(--surface);
        cursor: pointer;
        transition: border-color 0.16s ease, background-color 0.16s ease;
    }

    .file-dropzone:hover,
    .file-dropzone.is-dragover {
        border-color: var(--primary);
        background: rgba(37, 99, 235, 0.04);
    }

    .file-dropzone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .dropzone-main {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }

    .dropzone-cta {
        display: inline-flex;
        align-items: center;
        height: 34px;
        padding: 0 0.85rem;
        border-radius: var(--radius-sm);
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 0.86rem;
        font-weight: 700;
    }

    .dropzone-filename {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text);
        word-break: break-all;
    }

    .dropzone-sub {
        font-size: 0.82rem;
        color: var(--muted);
    }

    .form-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid #f1f5f9;
    }

    .btn-cancel {
        height: 42px;
        padding: 0 1.05rem;
        border-radius: var(--radius-sm);
        background: var(--surface-soft);
        color: #334155;
        border: 1px solid var(--border);
        font-weight: 600;
        font-size: 0.95rem;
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

    @media (max-width: 680px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .cover-uploader {
            grid-template-columns: 1fr;
            justify-items: start;
        }
    }
</style>

@if ($errors->any())
    <div class="error" style="margin-bottom: 1rem;">
        Controlla i campi evidenziati prima di salvare.
    </div>
@endif

<div class="form-grid">
    <div class="field-group is-full">
        <label for="title" class="field-label">Titolo</label>
        <input id="title" name="title" type="text" value="{{ old('title', $bookModel?->title ?? '') }}" required>
        @error('title') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group is-full">
        <label for="author_ids" class="field-label">
            Autori <span class="field-hint">(Ctrl / Cmd per selezionarne più di uno)</span>
        </label>
        <select id="author_ids" name="author_ids[]" multiple>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" @selected(in_array((string) $author->id, $selectedAuthors, true))>
                    {{ $author->full_name }}
                </option>
            @endforeach
        </select>
        @error('author_ids') <p class="error">{{ $message }}</p> @enderror
        @error('author_ids.*') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group is-full">
        <label for="new_author" class="field-label">
            Oppure scrivi un nuovo autore <span class="field-hint">(opzionale — es. Nome Cognome)</span>
        </label>
        <input id="new_author" name="new_author" type="text"
               value="{{ old('new_author') }}"
               placeholder="Es. Mario Rossi">
        @error('new_author') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group">
        <label for="genre_id" class="field-label">Genere</label>
        <select id="genre_id" name="genre_id">
            <option value="">Nessun genere</option>
            @foreach ($genres as $genre)
                <option value="{{ $genre->id }}" @selected($selectedGenre === (string) $genre->id)>
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>
        @error('genre_id') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group">
        <label for="year" class="field-label">Anno</label>
        <input id="year" name="year" type="number" value="{{ old('year', $bookModel?->year ?? '') }}">
        @error('year') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group">
        <label for="pages" class="field-label">Pagine</label>
        <input id="pages" name="pages" type="number" value="{{ old('pages', $bookModel?->pages ?? '') }}">
        @error('pages') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group">
        <label for="isbn" class="field-label">ISBN</label>
        <input id="isbn" name="isbn" type="text" value="{{ old('isbn', $bookModel?->isbn ?? '') }}">
        @error('isbn') <p class="error">{{ $message }}</p> @enderror
    </div>

    <div class="field-group is-full">
        <span class="field-label">Copertina</span>
        <div class="cover-uploader">
            <div class="cover-preview-box" id="cover-preview-box">
                @if ($currentCover)
                    <img src="{{ $currentCover }}"
                         alt="Anteprima copertina di {{ $titleForInitials }}"
                         id="cover-preview-img"
                         onerror="this.remove(); document.getElementById('cover-preview-box').innerHTML = '<span class=\'cover-preview-placeholder\'>{{ $initials }}</span>';">
                @else
                    <span class="cover-preview-placeholder">{{ $initials }}</span>
                @endif
            </div>

            <label class="file-dropzone" id="cover-dropzone" for="cover">
                <input id="cover" name="cover" type="file" accept="image/*">
                <div class="dropzone-main">
                    <span class="dropzone-cta">Carica immagine</span>
                    <span class="dropzone-filename" id="cover-filename">Trascina qui una copertina o clicca per sceglierla</span>
                </div>
                <span class="dropzone-sub">JPG, PNG o WEBP — formato consigliato verticale 2:3</span>
            </label>
        </div>
        @error('cover') <p class="error">{{ $message }}</p> @enderror
    </div>
</div>

<script>
    (() => {
        const input = document.getElementById('cover');
        const dropzone = document.getElementById('cover-dropzone');
        const filenameEl = document.getElementById('cover-filename');
        const previewBox = document.getElementById('cover-preview-box');

        if (!input || !dropzone || !filenameEl || !previewBox) return;

        function updatePreview(file) {
            if (!file) return;
            filenameEl.textContent = file.name;

            const reader = new FileReader();
            reader.onload = (ev) => {
                previewBox.innerHTML = '';
                const img = document.createElement('img');
                img.src = ev.target.result;
                img.alt = 'Anteprima nuova copertina';
                previewBox.appendChild(img);
            };
            reader.readAsDataURL(file);
        }

        input.addEventListener('change', () => {
            if (input.files && input.files[0]) {
                updatePreview(input.files[0]);
            }
        });

        ['dragenter', 'dragover'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach((eventName) => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            const files = e.dataTransfer?.files;
            if (!files || !files.length) return;
            input.files = files;
            updatePreview(files[0]);
        });
    })();
</script>