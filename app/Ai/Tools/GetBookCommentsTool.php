<?php

namespace App\Ai\Tools;

use App\Models\Book;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class GetBookCommentsTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Legge i commenti reali di un libro tramite book_id per riassumerli o proporre spunti di discussione.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'book_id' => $schema->integer()->description('ID reale del libro di cui leggere i commenti.')->required(),
            'limit' => $schema->integer()->description('Numero massimo di commenti da recuperare (default 15, max 30).'),
        ];
    }

    public function handle(Request $request): string
    {
        $input = $request->toArray();
        $bookId = (int) ($input['book_id'] ?? 0);
        $limit = max(1, min((int) ($input['limit'] ?? 15), 30));

        $book = Book::with(['authors', 'genre'])
            ->withCount(['likedBy', 'comments'])
            ->find($bookId);

        if (! $book) {
            return "Libro con ID {$bookId} non trovato.";
        }

        $comments = $book->comments()
            ->with('user:id,name')
            ->latest()
            ->limit($limit)
            ->get();

        $header = "Libro: {$book->title} (ID: {$book->id}, Link: /books/{$book->id}) | Like: {$book->liked_by_count} | Commenti totali: {$book->comments_count}";

        if ($comments->isEmpty()) {
            return "{$header}\nNessun commento presente su questo libro.";
        }

        $items = $comments->map(function ($comment) {
            $authorName = $comment->user?->name ?? 'Utente';
            $when = $comment->created_at?->diffForHumans() ?? '';
            $timePart = $when !== '' ? " ({$when})" : '';

            return "- {$authorName}{$timePart}: {$comment->body}";
        })->join("\n");

        return "{$header}\n{$items}";
    }
}