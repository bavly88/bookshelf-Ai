<?php

namespace App\Ai\Tools;

use App\Models\Author;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class SearchAuthorsTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Cerca e visualizza gli autori presenti nel catalogo e i relativi libri posseduti dall\'utente loggato.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()->description('Nome o cognome dell\'autore da cercare. Lascia vuoto per mostrare gli autori collegati ai libri dell\'utente.'),
            'nationality' => $schema->string()->description('Nazionalità dell\'autore da filtrare (es. italiana, inglese).'),
            'include_all_catalog' => $schema->boolean()->description('Se true, cerca tra tutti gli autori del database anche se non hanno ancora libri dell\'utente.'),
        ];
    }

    public function handle(Request $request): string
    {
        $includeAll = (bool) ($request['include_all_catalog'] ?? false);

        $query = Author::query()
            ->with(['books' => fn ($q) => $q->where('user_id', $this->userId)]);

        if (! $includeAll) {
            $query->whereHas('books', fn ($q) => $q->where('user_id', $this->userId));
        }

        if (! empty($request['query'])) {
            $term = $request['query'];
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%");
            });
        }

        if (! empty($request['nationality'])) {
            $query->where('nationality', 'like', '%' . $request['nationality'] . '%');
        }

        $authors = $query->orderBy('last_name')->limit(50)->get();

        if ($authors->isEmpty()) {
            return 'Nessun autore trovato.';
        }

        return $authors->map(function (Author $author) {
            $userBooks = $author->books->pluck('title')->join(', ') ?: 'Nessun libro nella tua libreria';
            $nationality = $author->nationality ?? 'N/D';
            $birthYear = $author->birth_year ?? 'N/D';

            return "ID: {$author->id} | Nome: {$author->first_name} {$author->last_name} | Nazionalità: {$nationality} | Anno nascita: {$birthYear} | I tuoi libri: {$userBooks}";
        })->join("\n");
    }
}