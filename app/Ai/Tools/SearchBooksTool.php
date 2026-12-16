<?php

namespace App\Ai\Tools;

use App\Models\Book;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class SearchBooksTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Cerca e visualizza i libri presenti nel catalogo filtrando opzionalmente per titolo, autore, genere o intervallo di anni, indicando chi ha inserito ciascun libro e se appartiene all\'utente loggato.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->description('Testo da cercare nel titolo del libro o nel cognome dell\'autore. Lascia vuoto per elencare i libri.'),
            'genre' => $schema->string()->description('Nome del genere letterario da filtrare (es. Thriller, Romanzo, Fantascienza).'),
            'year_from' => $schema->integer()->description('Anno di pubblicazione minimo.'),
            'year_to' => $schema->integer()->description('Anno di pubblicazione massimo.'),
        ];
    }

    public function handle(Request $request): string
    {
        $input = $request->toArray();

        $query = Book::query()
            ->with(['authors', 'genre', 'user']);

        if (! empty($input['query'])) {
            $term = trim((string) $input['query']);
            if ($term !== '') {
                $query->where(fn ($q) => $q->search($term));
            }
        }

        if (! empty($input['genre'])) {
            $genreName = trim((string) $input['genre']);
            if ($genreName !== '') {
                $query->whereHas('genre', fn ($q) => $q->where('name', 'like', "%{$genreName}%"));
            }
        }

        if (! empty($input['year_from']) && ! empty($input['year_to'])) {
            $query->publishedBetween((int) $input['year_from'], (int) $input['year_to']);
        } elseif (! empty($input['year_from'])) {
            $query->where('year', '>=', (int) $input['year_from']);
        } elseif (! empty($input['year_to'])) {
            $query->where('year', '<=', (int) $input['year_to']);
        }

        $books = $query->orderBy('title')->limit(50)->get();

        if ($books->isEmpty()) {
            return 'Nessun libro trovato con i criteri specificati.';
        }

        return $books->map(function (Book $book) {
            $authors = $book->authors->map(fn ($a) => "{$a->first_name} {$a->last_name}")->join(', ') ?: 'Sconosciuto';
            $genre = $book->genre?->name ?? 'Non specificato';
            $year = $book->year ?? 'N/D';
            $pages = $book->pages ?? 'N/D';
            $isbn = $book->isbn ?? 'N/D';
            $long = $book->is_long ? 'Sì (>400 pag.)' : 'No';
            $creatorName = $book->user?->name ?? 'Sconosciuto';
            $creatorEmail = $book->user?->email ?? 'N/D';
            $ownership = (int) $book->user_id === $this->userId ? 'Tuo' : 'Altro utente';

            return "ID: {$book->id} | Titolo: {$book->title} | Autore/i: {$authors} | Genere: {$genre} | Anno: {$year} | Pagine: {$pages} | Lungo: {$long} | ISBN: {$isbn} | Inserito da: {$creatorName} ({$creatorEmail}, ID {$book->user_id}) | Proprietà: {$ownership}";
        })->join("\n");
    }
}