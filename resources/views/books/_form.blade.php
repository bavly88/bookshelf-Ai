{{-- Campi comuni a create ed edit, inclusi con @include('books._form') --}}
@csrf

@if ($errors->any())
    <div class="errors">
        <p>Controlla i campi inseriti:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label>Titolo
    <input type="text" name="title" value="{{ old('title', $book->title) }}">
    @error('title') <span class="error">{{ $message }}</span> @enderror
</label>

<label>Autori (Ctrl/Cmd per sceglierne piu' di uno)
    @php
        $selected = old('author_ids', $book->exists ? $book->authors->pluck('id')->all() : []);
    @endphp
    <select name="author_ids[]" multiple size="6">
        @foreach ($authors as $author)
            <option value="{{ $author->id }}" @selected(in_array($author->id, $selected))>
                {{ $author->last_name }}, {{ $author->first_name }}
            </option>
        @endforeach
    </select>
    @error('author_ids') <span class="error">{{ $message }}</span> @enderror
</label>

<label>Genere
    <select name="genre_id">
        <option value="">-- nessuno --</option>
        @foreach ($genres as $genre)
            <option value="{{ $genre->id }}" @selected(old('genre_id', $book->genre_id) == $genre->id)>
                {{ $genre->name }}
            </option>
        @endforeach
    </select>
    @error('genre_id') <span class="error">{{ $message }}</span> @enderror
</label>

{{-- Anno, pagine e ISBN: esercizio 11.1 --}}

<label>Anno
    <input type="number" name="year" value="{{ old('year', $book->year) }}">
    @error('year') <span class="error">{{ $message }}</span> @enderror
</label>

<label>Pagine
    <input type="number" name="pages" value="{{ old('pages', $book->pages) }}">
    @error('pages') <span class="error">{{ $message }}</span> @enderror
</label>

<label>ISBN
    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}">
    @error('isbn') <span class="error">{{ $message }}</span> @enderror
</label>

{{-- Copertina: Extra capitolo 11 --}}

<label>Copertina
    <input type="file" name="cover" accept="image/*">
    @error('cover') <span class="error">{{ $message }}</span> @enderror
</label>

@if ($book->exists && $book->coverUrl())
    <p>Copertina attuale:</p>
    <img src="{{ $book->coverUrl() }}" alt="Copertina di {{ $book->title }}" style="max-width: 120px;">
@endif