<?php

namespace App\Ai\Tools;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class UpdateBookTool implements Tool
{
    public function description(): string
    {
        return 'Modifica qualsiasi informazione di un libro esistente cercandolo per ID o titolo: titolo, genere, autori, ISBN, anno, pagine o copertina (URL/percorso).';
    }

    public function handle(Request $request): string
    {
        $id = $request['id'] ?? null;
        $searchTitle = trim((string) ($request['search_title'] ?? $request['title'] ?? ''));

        $book = null;
        if ($id) {
            $book = Book::find((int) $id);
        } elseif ($searchTitle !== '') {
            $book = Book::where('title', 'LIKE', '%' . $searchTitle . '%')->first();
        }

        if (! $book) {
            return 'Nessun libro trovato con i criteri indicati.';
        }

        $updatedFields = [];

        // 1. Titolo
        if (! empty($request['new_title'])) {
            $book->title = trim((string) $request['new_title']);
            $updatedFields[] = 'titolo';
        }

        // 2. Genere (relazione genre_id -> genres.name)
        if (! empty($request['genre'])) {
            $genreName = trim((string) $request['genre']);
            $genre = Genre::firstOrCreate(['name' => $genreName]);
            $book->genre_id = $genre->id;
            $updatedFields[] = 'genere';
        }

        // 3. ISBN (13 caratteri max nel tuo DB, nullable unique)
        if (array_key_exists('isbn', $request) && $request['isbn'] !== null && $request['isbn'] !== '') {
            $cleanIsbn = preg_replace('/[^0-9Xx]/', '', (string) $request['isbn']);
            $book->isbn = substr((string) $cleanIsbn, 0, 13);
            $updatedFields[] = 'ISBN';
        }

        // 4. Anno
        if (array_key_exists('year', $request) && $request['year'] !== null && $request['year'] !== '') {
            $book->year = (int) $request['year'];
            $updatedFields[] = 'anno';
        }

        // 5. Pagine
        if (array_key_exists('pages', $request) && $request['pages'] !== null && $request['pages'] !== '') {
            $book->pages = max(1, (int) $request['pages']);
            $updatedFields[] = 'pagine';
        }

        // 6. Copertina (URL diretto o percorso locale / storage)
        if (! empty($request['cover_url']) || ! empty($request['cover_path'])) {
            $rawCover = trim((string) ($request['cover_url'] ?? $request['cover_path']));
            $savedPath = $this->resolveCoverPath($rawCover, (int) $book->id);

            if ($savedPath === null) {
                return 'Impossibile aggiornare la copertina: inserisci un URL immagine valido o un percorso valido.';
            }

            $book->cover_path = $savedPath;
            $updatedFields[] = 'copertina';
        }

        $book->save();

        // 7. Autori (relazione many-to-many author_book tramite first_name / last_name o ID)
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
                $firstName = $parts[0] ?? $fullName;
                $lastName = $parts[1] ?? '';

                $author = Author::firstOrCreate([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                ]);

                $authorIds[] = $author->id;
            }

            if (! empty($authorIds)) {
                $book->authors()->sync(array_unique($authorIds));
                $updatedFields[] = 'autori';
            }
        }

        $book->load(['genre', 'authors']);

        $authorsList = $book->authors
            ->map(fn ($a) => trim($a->first_name . ' ' . $a->last_name))
            ->filter()
            ->implode(', ');

        if (empty($updatedFields)) {
            return sprintf('Nessun campo modificato per "%s" (ID: %d).', $book->title, $book->id);
        }

        return sprintf(
            'Aggiornati [%s] per "%s" (ID: %d). Genere: %s | Autori: %s | ISBN: %s | Anno: %s | Pagine: %s | Copertina: %s.',
            implode(', ', $updatedFields),
            $book->title,
            $book->id,
            $book->genre->name ?? 'Nessuno',
            $authorsList !== '' ? $authorsList : 'Nessuno',
            $book->isbn ?? 'N/D',
            $book->year ?? 'N/D',
            $book->pages ?? 'N/D',
            $book->cover_path ?? 'N/D'
        );
    }

    private function resolveCoverPath(string $value, int $bookId): ?string
    {
        if (preg_match('/^https?:\/\//i', $value)) {
            // Evita URL proxy tipo search.brave.com che non sono immagini dirette
            if (str_contains($value, 'imgs.search.brave.com')) {
                return null;
            }

            try {
                $response = \Illuminate\Support\Facades\Http::timeout(8)->get($value);
                if (! $response->successful()) {
                    return null;
                }

                $mime = (string) $response->header('Content-Type');
                if (! str_starts_with($mime, 'image/')) {
                    return null;
                }

                $ext = match (true) {
                    str_contains($mime, 'png') => 'png',
                    str_contains($mime, 'webp') => 'webp',
                    str_contains($mime, 'gif') => 'gif',
                    default => 'jpg',
                };

                $filename = 'covers/book-' . $bookId . '-' . Str::random(8) . '.' . $ext;
                Storage::disk('public')->put($filename, $response->body());

                return $filename;
            } catch (\Throwable) {
                return null;
            }
        }

        return ltrim($value, '/');
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'id' => $schema->integer()->description('ID numerico del libro da modificare'),
            'search_title' => $schema->string()->description('Titolo attuale (o parte del titolo) per trovare il libro'),
            'new_title' => $schema->string()->description('Nuovo titolo del libro'),
            'genre' => $schema->string()->description('Nuovo nome del genere (es. Sportivo, Thriller, Fantasy)'),
            'authors' => $schema->array()
                ->items($schema->string())
                ->description('Lista completa degli autori del libro, es. ["Mario Rossi", "Luca Bianchi"]'),
            'isbn' => $schema->string()->description('Nuovo codice ISBN (max 13 caratteri)'),
            'year' => $schema->integer()->description('Nuovo anno di pubblicazione'),
            'pages' => $schema->integer()->description('Nuovo numero di pagine'),
            'cover_url' => $schema->string()->description('URL diretto di un\'immagine di copertina (.jpg, .png, .webp)'),
            'cover_path' => $schema->string()->description('Percorso già esistente della copertina nello storage'),
        ];
    }
}