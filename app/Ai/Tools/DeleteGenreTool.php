<?php

namespace App\Ai\Tools;

use App\Models\Genre;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class DeleteGenreTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Elimina un genere se non ha libri collegati.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'genre_id' => $schema->integer()->description('ID numerico del genere da eliminare.')->required(),
        ];
    }

    public function handle(Request $request): string
    {
        $genre = Genre::query()->withCount('books')->find((int) $request['genre_id']);

        if (! $genre) {
            return 'Genere non trovato.';
        }

        if ($genre->books_count > 0) {
            return "Impossibile eliminare il genere \"{$genre->name}\" perché ha ancora {$genre->books_count} libro/i associato/i.";
        }

        $name = $genre->name;
        $genre->delete();

        return "Genere \"{$name}\" eliminato con successo.";
    }
}