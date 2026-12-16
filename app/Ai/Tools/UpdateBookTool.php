<?php

namespace App\Ai\Tools;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\DB;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class UpdateBookTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Modifica qualsiasi campo di un libro esistente dell\'utente (titolo, genere, autori, ISBN, anno, pagine o copertina) cercandolo per ID o titolo, senza eliminarlo e ricrearlo.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()
                ->description('ID numerico del libro da modificare'),
            'search_title' => $schema->string()
                ->description('Titolo attuale (o parte del titolo) per trovare il libro'),
            'new_title' => $schema->string()
                ->description('Nuovo titolo del libro'),
            'genre' => $schema->string()
                ->description('Nuovo nome del genere (es. Sportivo, Thriller, Fantasy)'),
            'authors' => $schema->array()
                ->items($schema->string())
                ->description('Lista completa degli autori del libro, es. ["Mario Rossi", "Luca Bianchi"]'),
            'isbn' => $schema->string()
                ->description('Nuovo codice ISBN (max 13 caratteri)'),
            'year' => $schema->integer()
                ->description('Nuovo anno di pubblicazione'),
            'pages' => $schema->integer()
                ->description('Nuovo numero di pagine'),
            'cover_url' => $schema->string()
                ->description('URL diretto o percorso di un\'immagine di copertina'),
            'cover_path' => $schema->string()
                ->description('Percorso o URL già noto della copertina'),
        ];
    }

    public function handle(Request $request): string
    {
        $id = $request['id'] ?? null;
        $searchTitle = trim((string) ($request['search_title'] ?? $request['title'] ?? ''));

        $book = null;
        if (! empty($id)) {
            $book = Book::query()
                ->whereKey((int) $id)
                ->where('user_id', $this->userId)
                ->first();
        } elseif ($searchTitle !== '') {
            $escaped = addcslashes(mb_strtolower($searchTitle), '%_\\');
            $book = Book::query()
                ->where('user_id', $this->userId)
                ->whereRaw('LOWER(title) LIKE ?', ['%' . $escaped . '%'])
                ->first();
        }

        if (! $book) {
            return 'Nessun libro trovato tra i tuoi libri con i criteri indicati.';
        }

        $cleanIsbn = null;
        if (array_key_exists('isbn', $request) && $request['isbn'] !== null && trim((string) $request['isbn']) !== '') {
            $cleanIsbn = mb_substr(preg_replace('/[^0-9Xx]/', '', (string) $request['isbn']), 0, 13);
            if ($cleanIsbn !== '' && Book::query()
                ->where('isbn', $cleanIsbn)
                ->where('id', '!=', $book->id)
                ->exists()) {
                return "Impossibile aggiornare: l'ISBN {$cleanIsbn} è già associato a un altro libro.";
            }
        }

        $updatedFields = [];
        $coverNotice = null;

        DB::transaction(function () use ($request, $book, $cleanIsbn, &$updatedFields) {
            if (! empty($request['new_title'])) {
                $book->title = mb_substr(trim((string) $request['new_title']), 0, 200);
                $updatedFields[] = 'titolo';
            }

            if (! empty($request['genre'])) {
                $genreName = mb_substr(trim((string) $request['genre']), 0, 50);
                $genre = Genre::query()
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($genreName)])
                    ->first() ?? Genre::create(['name' => $genreName]);

                $book->genre_id = $genre->id;
                $updatedFields[] = 'genere';
            }

            if ($cleanIsbn !== null && $cleanIsbn !== '') {
                $book->isbn = $cleanIsbn;
                $updatedFields[] = 'ISBN';
            }

            if (array_key_exists('year', $request) && $request['year'] !== null && $request['year'] !== '') {
                $book->year = (int) $request['year'];
                $updatedFields[] = 'anno';
            }

            if (array_key_exists('pages', $request) && $request['pages'] !== null && $request['pages'] !== '') {
                $book->pages = max(1, (int) $request['pages']);
                $updatedFields[] = 'pagine';
            }

            $book->save();

            if (! empty($request['authors']) && is_array($request['authors'])) {
                $authorIds = [];

                foreach ($request['authors'] as $authorInput) {
                    if (is_numeric($authorInput)) {
                        $author = Author::find((int) $authorInput);
                        if ($author) {
                            $authorIds[] = $author->id;
                        }
                        continue;
                    }

                    $fullName = trim((string) $authorInput);
                    if ($fullName === '') {
                        continue;
                    }

                    $parts = preg_split('/\s+/', $fullName, 2);
                    $firstName = mb_substr(trim($parts[0] ?? $fullName), 0, 60);
                    $lastName = mb_substr(trim($parts[1] ?? ''), 0, 60);

                    $query = Author::query();
                    if ($firstName !== '') {
                        $query->whereRaw('LOWER(first_name) = ?', [mb_strtolower($firstName)]);
                    }
                    if ($lastName !== '') {
                        $query->whereRaw('LOWER(last_name) = ?', [mb_strtolower($lastName)]);
                    }

                    $author = $query->first() ?? Author::create([
                        'first_name' => $firstName,
                        'last_name' => $lastName,
                    ]);

                    $authorIds[] = $author->id;
                }

                $book->authors()->sync(array_unique($authorIds));
                $updatedFields[] = 'autori';
            }
        });

        $rawCover = trim((string) ($request['cover_url'] ?? $request['cover_path'] ?? ''));
        if ($rawCover !== '') {
            $coverTool = new SetBookCoverTool($this->userId);
            $coverResult = $coverTool->handle(new Request([
                'book_id' => $book->id,
                'image_source' => $rawCover,
            ]));

            if (str_starts_with($coverResult, 'Copertina aggiornata')) {
                $updatedFields[] = 'copertina';
            } else {
                $coverNotice = $coverResult;
            }
        }

        if (empty($updatedFields) && $coverNotice === null) {
            return sprintf('Nessun campo modificato per "%s" (ID: %d).', $book->title, $book->id);
        }

        $book->refresh()->load(['genre', 'authors', 'user']);

        $authorsList = $book->authors
            ->map(fn ($a) => trim($a->first_name . ' ' . $a->last_name))
            ->filter()
            ->implode(', ');

        $creatorInfo = $book->user
            ? "{$book->user->name} ({$book->user->email}, ID {$book->user->id})"
            : "ID {$book->user_id}";

        $response = sprintf(
            'Aggiornati [%s] per "%s" (ID: %d). Genere: %s | Autori: %s | ISBN: %s | Anno: %s | Pagine: %s | Copertina: %s | Inserito da: %s.',
            ! empty($updatedFields) ? implode(', ', $updatedFields) : 'nessuno',
            $book->title,
            $book->id,
            $book->genre->name ?? 'Nessuno',
            $authorsList !== '' ? $authorsList : 'Nessuno',
            $book->isbn ?? 'N/D',
            $book->year ?? 'N/D',
            $book->pages ?? 'N/D',
            $book->cover_path ?? 'N/D',
            $creatorInfo
        );

        if ($coverNotice !== null) {
            $response .= ' Nota copertina: ' . $coverNotice;
        }

        return $response;
    }
}