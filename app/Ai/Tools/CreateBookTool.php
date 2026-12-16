<?php

namespace App\Ai\Tools;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class CreateBookTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Crea un nuovo libro nella libreria dell\'utente loggato, compilando automaticamente i dettagli (anno, pagine, ISBN, genere) e collegando uno o più autori (creandoli se non esistono).';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->description('Titolo completo del libro (obbligatorio, max 200 caratteri).')->required(),
            'authors' => $schema->array()->items(
                $schema->object([
                    'first_name' => $schema->string()->description('Nome dell\'autore.')->required(),
                    'last_name' => $schema->string()->description('Cognome dell\'autore.')->required(),
                    'nationality' => $schema->string()->description('Nazionalità dell\'autore (es. italiana, inglese).'),
                    'birth_year' => $schema->integer()->description('Anno di nascita dell\'autore.'),
                ])
            )->description('Elenco degli autori del libro.')->required(),
            'genre' => $schema->string()->description('Nome del genere letterario (es. Thriller, Romanzo, Fantasy, Saggistica).'),
            'year' => $schema->integer()->description('Anno di pubblicazione del libro.'),
            'pages' => $schema->integer()->description('Numero di pagine del libro.'),
            'isbn' => $schema->string()->description('Codice ISBN-10 o ISBN-13 senza trattini (max 13 caratteri).'),
        ];
    }

    public function handle(Request $request): string
    {
        $title = mb_substr(trim((string) $request['title']), 0, 200);
        $isbn = ! empty($request['isbn'])
            ? mb_substr(preg_replace('/[^0-9Xx]/', '', (string) $request['isbn']), 0, 13)
            : null;

        if ($isbn && Book::where('isbn', $isbn)->exists()) {
            return "Impossibile creare il libro: esiste già un libro registrato con ISBN {$isbn}.";
        }

        return DB::transaction(function () use ($request, $title, $isbn) {
            $genreId = null;
            $genreName = 'Non specificato';

            if (! empty($request['genre'])) {
                $cleanGenre = mb_substr(trim((string) $request['genre']), 0, 50);
                $genre = Genre::query()
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($cleanGenre)])
                    ->first() ?? Genre::create(['name' => $cleanGenre]);

                $genreId = $genre->id;
                $genreName = $genre->name;
            }

            $book = new Book([
                'title' => $title,
                'isbn' => $isbn ?: null,
                'year' => ! empty($request['year']) ? (int) $request['year'] : null,
                'pages' => ! empty($request['pages']) ? (int) $request['pages'] : null,
                'genre_id' => $genreId,
            ]);
            $book->user_id = $this->userId;
            $book->save();

            $authorIds = [];
            $authorNames = [];

            foreach ($request['authors'] ?? [] as $authorData) {
                $firstName = mb_substr(trim((string) ($authorData['first_name'] ?? '')), 0, 60);
                $lastName = mb_substr(trim((string) ($authorData['last_name'] ?? '')), 0, 60);

                if ($firstName === '' || $lastName === '') {
                    continue;
                }

                $author = Author::query()
                    ->whereRaw('LOWER(first_name) = ?', [mb_strtolower($firstName)])
                    ->whereRaw('LOWER(last_name) = ?', [mb_strtolower($lastName)])
                    ->first();

                if (! $author) {
                    $author = Author::create([
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                        'nationality' => ! empty($authorData['nationality'])
                            ? mb_substr(trim((string) $authorData['nationality']), 0, 40)
                            : null,
                        'birth_year' => ! empty($authorData['birth_year'])
                            ? (int) $authorData['birth_year']
                            : null,
                    ]);
                }

                $authorIds[] = $author->id;
                $authorNames[] = "{$author->first_name} {$author->last_name}";
            }

            if (! empty($authorIds)) {
                $book->authors()->sync($authorIds);
            }

            $creator = User::query()->find($this->userId);
            $creatorInfo = $creator
                ? "{$creator->name} ({$creator->email}, ID {$creator->id})"
                : "ID {$this->userId}";

            return "Libro creato con successo (ID: {$book->id}) | Titolo: {$book->title} | Autore/i: "
                . (implode(', ', $authorNames) ?: 'Nessuno')
                . " | Genere: {$genreName} | Anno: " . ($book->year ?? 'N/D')
                . " | Pagine: " . ($book->pages ?? 'N/D')
                . " | ISBN: " . ($book->isbn ?? 'N/D')
                . " | Inserito da: {$creatorInfo}";
        });
    }
}