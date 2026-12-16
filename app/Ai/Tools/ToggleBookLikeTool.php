<?php

namespace App\Ai\Tools;

use App\Models\Book;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class ToggleBookLikeTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Aggiunge o rimuove il like dell\'utente loggato su un libro. Passa confirmed=true solo dopo che l\'utente ha confermato esplicitamente.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'book_id' => $schema->integer()->description('ID reale del libro su cui mettere o togliere like.')->required(),
            'confirmed' => $schema->boolean()->description('Imposta a true solo dopo conferma esplicita dell\'utente.'),
        ];
    }

    public function handle(Request $request): string
    {
        $input = $request->toArray();
        $bookId = (int) ($input['book_id'] ?? 0);
        $confirmed = (bool) ($input['confirmed'] ?? false);

        $book = Book::find($bookId);
        if (! $book) {
            return "Libro con ID {$bookId} non trovato.";
        }

        $currentlyLiked = $book->likedBy()->where('users.id', $this->userId)->exists();

        if (! $confirmed) {
            $actionLabel = $currentlyLiked ? 'rimuovere il like' : 'mettere like';

            return "CONFERMA_RICHIESTA | Azione: {$actionLabel} | Libro: {$book->title} (ID: {$book->id}, Link: /books/{$book->id}). Chiedi all'utente di confermare prima di procedere.";
        }

        $book->likedBy()->toggle($this->userId);
        $nowLiked = $book->likedBy()->where('users.id', $this->userId)->exists();
        $totalLikes = $book->likedBy()->count();
        $statusLabel = $nowLiked ? 'aggiunto' : 'rimosso';

        return "Like {$statusLabel} su {$book->title} (ID: {$book->id}, Link: /books/{$book->id}). Totale like attuali: {$totalLikes}.";
    }
}