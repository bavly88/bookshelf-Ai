<?php

namespace App\Ai\Tools;

use App\Models\Book;
use App\Models\BookComment;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class SocialActionTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Esegue azioni social su un libro: action="like" per mettere/togliere like, action="comment" per pubblicare un commento. Usa confirmed=true solo dopo conferma esplicita dell\'utente.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'action' => $schema->string()->description('Valori: like, comment.')->required(),
            'book_id' => $schema->integer()->description('ID reale del libro.')->required(),
            'comment_body' => $schema->string()->description('Testo del commento quando action è comment.'),
            'confirmed' => $schema->boolean()->description('True solo dopo conferma esplicita dell\'utente.'),
        ];
    }

    public function handle(Request $request): string
    {
        $input = $request->toArray();
        $action = trim((string) ($input['action'] ?? ''));
        $bookId = (int) ($input['book_id'] ?? 0);
        $confirmed = filter_var($input['confirmed'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($bookId <= 0) {
            return 'Errore: ID del libro non valido.';
        }

        $book = Book::query()->find($bookId);
        if (! $book) {
            return "Libro con ID {$bookId} non trovato.";
        }

        if ($action === 'like') {
            $currentlyLiked = $book->likedBy()->where('users.id', $this->userId)->exists();

            if (! $confirmed) {
                $verb = $currentlyLiked ? 'rimuovere il like' : 'mettere like';

                return "CONFERMA_RICHIESTA | Azione: {$verb} | Libro: {$book->title} (ID: {$book->id}, Link: /books/{$book->id}). Chiedi conferma all'utente prima di procedere.";
            }

            $book->likedBy()->toggle($this->userId);
            $nowLiked = $book->likedBy()->where('users.id', $this->userId)->exists();
            $totalLikes = $book->likedBy()->count();
            $status = $nowLiked ? 'aggiunto' : 'rimosso';

            return "Like {$status} su {$book->title} (ID: {$book->id}, Link: /books/{$book->id}). Totale like: {$totalLikes}.";
        }

        if ($action === 'comment') {
            $body = trim((string) ($input['comment_body'] ?? ''));
            if ($body === '') {
                return 'Errore: il testo del commento non può essere vuoto.';
            }

            if (! $confirmed) {
                return "CONFERMA_RICHIESTA | Azione: pubblica commento | Libro: {$book->title} (ID: {$book->id}, Link: /books/{$book->id}) | Testo: \"{$body}\". Mostra l'anteprima e chiedi conferma prima di pubblicare.";
            }

            $comment = BookComment::create([
                'book_id' => $book->id,
                'user_id' => $this->userId,
                'body' => $body,
            ]);

            return "Commento pubblicato (ID: {$comment->id}) su {$book->title} (ID: {$book->id}, Link: /books/{$book->id}): \"{$comment->body}\".";
        }

        return 'Errore: azione non valida. Usa "like" oppure "comment".';
    }
}