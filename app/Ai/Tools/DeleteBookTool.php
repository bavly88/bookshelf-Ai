<?php

namespace App\Ai\Tools;

use App\Models\Book;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class DeleteBookTool implements Tool
{
    public function __construct(
        protected int $userId,
    ) {}

    public function description(): string
    {
        return 'Elimina un libro appartenente all\'utente loggato tramite il suo ID. Se ci sono prestiti associati nello storico, blocca l\'eliminazione in sicurezza.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'book_id' => $schema->integer()->description('ID numerico del libro da eliminare (ottienilo prima con SearchBooksTool).')->required(),
        ];
    }

    public function handle(Request $request): string
    {
        $book = Book::query()
            ->where('user_id', $this->userId)
            ->find((int) $request['book_id']);

        if (! $book) {
            return 'Libro non trovato nella tua libreria o non hai i permessi per eliminarlo.';
        }

        if ($book->loans()->exists()) {
            return "Impossibile eliminare \"{$book->title}\" (ID: {$book->id}) perché ha uno storico prestiti registrato.";
        }

        $title = $book->title;
        $book->authors()->detach();
        $book->delete();

        return "Libro \"{$title}\" eliminato definitivamente dalla tua libreria.";
    }
}