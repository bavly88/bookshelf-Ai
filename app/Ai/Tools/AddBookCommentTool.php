<?php

namespace App\Ai\Tools;

use App\Models\Book;
use App\Models\BookComment;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class AddBookCommentTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Pubblica un commento dell\'utente loggato su un libro. Passa confirmed=true solo dopo aver mostrato l\'anteprima e ricevuto conferma esplicita.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'book_id' => $schema->integer()->description('ID reale del libro da commentare.')->required(),
            'body' => $schema->string()->description('Testo del commento da pubblicare.')->required(),
            'confirmed' => $schema->boolean()->description('Imposta a true solo dopo conferma esplicita dell\'utente.'),
        ];
    }

    public function handle(Request $request): string
    {
        $input = $request->toArray();
        $bookId = (int) ($input['book_id'] ?? 0);
        $body = trim((string) ($input['body'] ?? ''));
        $confirmed = (bool) ($input['confirmed'] ?? false);

        $book = Book::find($bookId);
        if (! $book) {
            return "Libro con ID {$bookId} non trovato.";
        }

        if ($body === '') {
            return 'Errore: il testo del commento non può essere vuoto.';
        }

        if (! $confirmed) {
            return "CONFERMA_RICHIESTA | Azione: pubblica commento | Libro: {$book->title} (ID: {$book->id}, Link: /books/{$book->id}) | Testo: \"{$body}\". Mostra questa anteprima all'utente e chiedi conferma prima di pubblicare.";
        }

        $comment = BookComment::create([
            'book_id' => $book->id,
            'user_id' => $this->userId,
            'body' => $body,
        ]);

        return "Commento pubblicato (ID commento: {$comment->id}) su {$book->title} (ID: {$book->id}, Link: /books/{$book->id}): \"{$comment->body}\".";
    }
}