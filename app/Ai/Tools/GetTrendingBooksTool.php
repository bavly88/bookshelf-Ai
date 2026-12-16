<?php

namespace App\Ai\Tools;

use App\Models\Book;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class GetTrendingBooksTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Mostra i libri più apprezzati o più commentati del catalogo con conteggio di like, commenti e link diretto.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'limit' => $schema->integer()->description('Numero massimo di libri da mostrare (default 5, max 15).'),
        ];
    }

    public function handle(Request $request): string
    {
        $input = $request->toArray();
        $limit = max(1, min((int) ($input['limit'] ?? 5), 15));

        $books = Book::query()
            ->with(['authors', 'genre'])
            ->withCount(['likedBy', 'comments'])
            ->orderByDesc('liked_by_count')
            ->orderByDesc('comments_count')
            ->limit($limit)
            ->get();

        if ($books->isEmpty()) {
            return 'Nessun libro presente nel catalogo.';
        }

        return $books->map(function (Book $book, int $index) {
            $pos = $index + 1;
            $authors = $book->authors->map(fn ($a) => "{$a->first_name} {$a->last_name}")->join(', ') ?: 'Sconosciuto';
            $genre = $book->genre?->name ?? 'Non specificato';
            $owner = (int) $book->user_id === $this->userId ? 'Tuo' : "Altro utente (ID {$book->user_id})";

            return "{$pos}. ID: {$book->id} | Link: /books/{$book->id} | Titolo: {$book->title} | Autore/i: {$authors} | Genere: {$genre} | Like: {$book->liked_by_count} | Commenti: {$book->comments_count} | Proprietario: {$owner}";
        })->join("\n");
    }
}