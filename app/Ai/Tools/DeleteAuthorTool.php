<?php

namespace App\Ai\Tools;

use App\Models\Author;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class DeleteAuthorTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Elimina un autore se non ha libri collegati (oppure scollega solo i libri dell\'utente se richiesto, senza mai eliminare libri di altri utenti).';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'author_id' => $schema->integer()->description('ID numerico dell\'autore da eliminare (ottienilo prima con SearchAuthorsTool).')->required(),
        ];
    }

    public function handle(Request $request): string
    {
        $author = Author::query()->with('books')->find((int) $request['author_id']);

        if (! $author) {
            return 'Autore non trovato.';
        }

        $otherUsersBooksCount = $author->books()->where('user_id', '!=', $this->userId)->count();
        if ($otherUsersBooksCount > 0) {
            return "Impossibile eliminare l'autore {$author->first_name} {$author->last_name}: è collegato a libri di altri utenti.";
        }

        $userBooksCount = $author->books()->where('user_id', $this->userId)->count();
        if ($userBooksCount > 0) {
            return "Impossibile eliminare l'autore {$author->first_name} {$author->last_name} perché ha ancora {$userBooksCount} libro/i nella tua libreria. Elimina prima i suoi libri.";
        }

        $fullName = "{$author->first_name} {$author->last_name}";
        $author->delete();

        return "Autore \"{$fullName}\" eliminato con successo.";
    }
}