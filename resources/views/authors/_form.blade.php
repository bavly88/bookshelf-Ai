<div>
    <label for="first_name">Nome (opzionale)</label>
    <input type="text"
           id="first_name"
           name="first_name"
           value="{{ old('first_name', $author->first_name) }}"
           placeholder="Es. Primo"
           autocomplete="given-name"
           @error('first_name') aria-invalid="true" aria-describedby="first_name-error" @enderror>
    @error('first_name')
        <p id="first_name-error" class="error">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="last_name">Cognome o nome d'arte *</label>
    <input type="text"
           id="last_name"
           name="last_name"
           value="{{ old('last_name', $author->last_name) }}"
           placeholder="Es. Levi oppure Klara"
           autocomplete="family-name"
           required
           @error('last_name') aria-invalid="true" aria-describedby="last_name-error" @enderror>
    @error('last_name')
        <p id="last_name-error" class="error">{{ $message }}</p>
    @enderror
</div>