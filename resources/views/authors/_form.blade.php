<div>
    <label for="first_name">Nome o pseudonimo</label>
    <input type="text"
           id="first_name"
           name="first_name"
           value="{{ old('first_name', $author->first_name) }}"
           placeholder="Es. Primo oppure J.K. Rowling"
           autocomplete="given-name"
           @error('first_name') aria-invalid="true" aria-describedby="first_name-error" @enderror>
    @error('first_name')
        <p id="first_name-error" class="error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="last_name">Cognome (opzionale)</label>
    <input type="text"
           id="last_name"
           name="last_name"
           value="{{ old('last_name', $author->last_name) }}"
           placeholder="Es. Levi (lascia vuoto se usi solo il nome o pseudonimo)"
           autocomplete="family-name"
           @error('last_name') aria-invalid="true" aria-describedby="last_name-error" @enderror>
    @error('last_name')
        <p id="last_name-error" class="error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="nationality">Nazionalità</label>
    <input type="text"
           id="nationality"
           name="nationality"
           value="{{ old('nationality', $author->nationality) }}"
           placeholder="Es. Italiana, Britannica, Giapponese"
           @error('nationality') aria-invalid="true" aria-describedby="nationality-error" @enderror>
    @error('nationality')
        <p id="nationality-error" class="error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="birth_date">Data di nascita</label>
    <input type="date"
           id="birth_date"
           name="birth_date"
           value="{{ old('birth_date', optional($author->birth_date)->format('Y-m-d')) }}"
           @error('birth_date') aria-invalid="true" aria-describedby="birth_date-error" @enderror>
    @error('birth_date')
        <p id="birth_date-error" class="error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="bio">Breve presentazione</label>
    <textarea id="bio"
              name="bio"
              rows="4"
              placeholder="Scrivi una breve biografia o nota sull'autore..."
              @error('bio') aria-invalid="true" aria-describedby="bio-error" @enderror>{{ old('bio', $author->bio) }}</textarea>
    @error('bio')
        <p id="bio-error" class="error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="photo">Foto autore (file immagine)</label>
    <input type="file"
           id="photo"
           name="photo"
           accept="image/jpeg,image/png,image/webp"
           @error('photo') aria-invalid="true" aria-describedby="photo-error" @enderror>
    @error('photo')
        <p id="photo-error" class="error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="photo_url">Oppure URL foto (opzionale)</label>
    <input type="text"
           id="photo_url"
           name="photo_url"
           value="{{ old('photo_url', (str_starts_with((string) $author->photo_path, 'http') || str_starts_with((string) $author->photo_path, '/')) ? $author->photo_path : '') }}"
           placeholder="https://..."
           @error('photo_url') aria-invalid="true" aria-describedby="photo_url-error" @enderror>
    @error('photo_url')
        <p id="photo_url-error" class="error">{{ $message }}</p>
    @enderror
</div>