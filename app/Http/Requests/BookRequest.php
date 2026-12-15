<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

// Creato con: php artisan make:request BookRequest
// Le stesse regole servono per creare e per modificare un libro.
class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;   // il comando scrive false: con false ogni invio risponde 403
    }

    public function rules(): array
    {
        // In modifica la rotta contiene il libro: serve per ignorarlo nel controllo unique
        $book = $this->route('book');

        return [
            'title'        => ['required', 'string', 'max:200'],
            'isbn'         => [
                'nullable', 'digits:13',
                Rule::unique('books', 'isbn')->ignore($book?->id),
            ],
            'year'         => ['nullable', 'integer', 'min:1450', 'max:' . date('Y')],
            'pages'        => ['nullable', 'integer', 'min:1'],
            'genre_id'     => ['nullable', 'exists:genres,id'],
            'author_ids'   => ['nullable', 'array'],
            'author_ids.*' => ['integer', 'exists:authors,id'],
            'new_author'   => ['nullable', 'string', 'max:150'],
            'cover'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $selectedIds = collect($this->input('author_ids', []))
                ->filter(fn ($id) => filled($id));
            $newAuthor = trim((string) $this->input('new_author', ''));

            if ($selectedIds->isEmpty() && $newAuthor === '') {
                $validator->errors()->add(
                    'author_ids',
                    'Scegli almeno un autore dalla lista oppure scrivi un nuovo autore.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'Il titolo è obbligatorio.',
            'isbn.unique'         => 'ISBN già presente.',
            'isbn.digits'         => 'L\'ISBN deve essere di 13 cifre.',
            'year.max'            => 'L\'anno non può superare l\'anno corrente.',
            'genre_id.exists'     => 'Il genere selezionato non esiste.',
            'author_ids.required' => 'Scegli almeno un autore.',
            'new_author.max'      => 'Il nome del nuovo autore non può superare i 150 caratteri.',
            'cover.image'         => 'Il file della copertina deve essere un\'immagine.',
            'cover.mimes'         => 'La copertina deve essere in formato JPG, JPEG, PNG o WebP.',
            'cover.max'           => 'La copertina non può superare i 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title'      => 'titolo',
            'year'       => 'anno',
            'pages'      => 'pagine',
            'genre_id'   => 'genere',
            'new_author' => 'nuovo autore',
            'cover'      => 'copertina',
        ];
    }
}