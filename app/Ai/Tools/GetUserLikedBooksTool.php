<?php

namespace App\Ai\Tools;

use App\Models\Book;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class GetUserLikedBooksTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Recupera i libri a cui l\'utente loggato ha messo like, i generi più frequenti tra i suoi preferiti e suggerisce libri simili del catalogo.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'limit' => $schema->integer()->description('Numero massimo di libri consigliati da restituire (default 4, max 10).'),
        ];
    }

    public function handle(Request $request): string
    {
        $input = $request->toArray();
        $limit = max(1, min((int) ($input['limit'] ?? 4), 10));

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
                fn (Book $b) => "{$b->title} (ID {$b->id}, /books/{$b->id}, Genere: " . ($b->genre?->name ?? 'N/D') . ')'
            )->join('; ');

        $genresSummary = 'Generi preferiti dai like: ' . ($topGenres !== '' ? $topGenres : 'Nessuno');

        $recsSummary = $recommendations->isEmpty()
            ? 'Suggerimenti: nessuno disponibile.'
            : "Suggerimenti dal catalogo:\n" . $recommendations->map(function (Book $b) {
                $authors = $b->authors->map(fn ($a) => "{$a->first_name} {$a->last_name}")->join(', ') ?: 'Sconosciuto';
                $genre = $b->genre?->name ?? 'Non specificato';

                return "- ID: {$b->id} | Link: /books/{$b->id} | Titolo: {$b->title} | Autore/i: {$authors} | Genere: {$genre} | Like: {$b->liked_by_count} | Commenti: {$b->comments_count}";
            })->join("\n");

        return "{$likedSummary}\n{$genresSummary}\n{$recsSummary}";
    }
}