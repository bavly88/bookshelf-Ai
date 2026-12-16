<?php

namespace App\Ai\Tools;

use App\Models\Book;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class SocialFeedTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Legge dati social: mode="trending" per libri più apprezzati/commentati, mode="liked" per like e consigli dell\'utente, mode="comments" per i commenti di book_id.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'mode' => $schema->string()->description('Valori: trending, liked, comments.')->required(),
            'book_id' => $schema->integer()->description('ID del libro quando mode è comments.'),
            'limit' => $schema->integer()->description('Numero massimo di elementi da mostrare.'),
        ];
    }

    public function handle(Request $request): string
    {
        $input = $request->toArray();
        $mode = trim((string) ($input['mode'] ?? 'trending'));
        $limit = max(1, min((int) ($input['limit'] ?? 5), 15));

        if ($mode === 'liked') {
            return $this->handleLiked($limit);
        }

        if ($mode === 'comments') {
            $bookId = (int) ($input['book_id'] ?? 0);

            return $this->handleComments($bookId, $limit);
        }

        return $this->handleTrending($limit);
    }

    private function handleTrending(int $limit): string
    {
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

            return "{$pos}. ID: {$book->id} | Link: /books/{$book->id} | Titolo: {$book->title} | Autore/i: {$authors} | Genere: {$genre} | Like: {$book->liked_by_count} | Commenti: {$book->comments_count}";
        })->join("\n");
    }

    private function handleLiked(int $limit): string
    {
        $likedBooks = Book::query()
            ->with(['authors', 'genre'])
            ->withCount(['likedBy', 'comments'])
            ->whereHas('likedBy', fn ($q) => $q->where('users.id', $this->userId))
            ->get();

        $likedIds = $likedBooks->pluck('id')->all();
        $likedGenreIds = $likedBooks->pluck('genre_id')->filter()->unique()->values()->all();

        $recommendations = Book::query()
            ->with(['authors', 'genre'])
            ->withCount(['likedBy', 'comments'])
            ->when(! empty($likedIds), fn ($q) => $q->whereNotIn('id', $likedIds))
            ->when(! empty($likedGenreIds), fn ($q) => $q->whereIn('genre_id', $likedGenreIds))
            ->orderByDesc('liked_by_count')
            ->limit($limit)
            ->get();

        if ($recommendations->isEmpty()) {
            $recommendations = Book::query()
                ->with(['authors', 'genre'])
                ->withCount(['likedBy', 'comments'])
                ->when(! empty($likedIds), fn ($q) => $q->whereNotIn('id', $likedIds))
                ->orderByDesc('liked_by_count')
                ->limit($limit)
                ->get();
        }

        $topGenres = $likedBooks->pluck('genre.name')
            ->filter()
            ->countBy()
            ->sortDesc()
            ->keys()
            ->take(3)
            ->join(', ');

        $likedSummary = $likedBooks->isEmpty()
            ? 'Libri piaciuti all\'utente: nessuno.'
            : "Libri piaciuti all'utente ({$likedBooks->count()}): " . $likedBooks->map(
                fn (Book $b) => "{$b->title} (ID {$b->id}, /books/{$b->id})"
            )->join('; ');

        $genresSummary = 'Generi preferiti: ' . ($topGenres !== '' ? $topGenres : 'Nessuno');

        $recsSummary = $recommendations->isEmpty()
            ? 'Suggerimenti: nessuno disponibile.'
            : "Suggerimenti:\n" . $recommendations->map(function (Book $b) {
                $authors = $b->authors->map(fn ($a) => "{$a->first_name} {$a->last_name}")->join(', ') ?: 'Sconosciuto';
                $genre = $b->genre?->name ?? 'Non specificato';

                return "- ID: {$b->id} | Link: /books/{$b->id} | Titolo: {$b->title} | Autore/i: {$authors} | Genere: {$genre} | Like: {$b->liked_by_count} | Commenti: {$b->comments_count}";
            })->join("\n");

        return "{$likedSummary}\n{$genresSummary}\n{$recsSummary}";
    }

    private function handleComments(int $bookId, int $limit): string
    {
        if ($bookId <= 0) {
            return 'Errore: specifica un book_id valido.';
        }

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

            return "- {$authorName}: {$comment->body}";
        })->join("\n");

        return "{$header}\n{$items}";
    }
}