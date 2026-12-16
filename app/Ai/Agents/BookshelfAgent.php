<?php

namespace App\Ai\Agents;

use App\Ai\Tools\CreateAuthorTool;
use App\Ai\Tools\CreateBookTool;
use App\Ai\Tools\DeleteAuthorTool;
use App\Ai\Tools\DeleteBookTool;
use App\Ai\Tools\DeleteGenreTool;
use App\Ai\Tools\SearchAuthorsTool;
use App\Ai\Tools\SearchBooksTool;
use App\Ai\Tools\SetBookCoverTool;
use App\Ai\Tools\SocialActionTool;
use App\Ai\Tools\SocialFeedTool;
use App\Ai\Tools\UpdateBookTool;
use App\Models\User;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;
use Stringable;

#[Model('openai/gpt-oss-20b')]
class BookshelfAgent implements Agent, Conversational, HasTools
{
    use Promptable, RemembersConversations;

    public function __construct(
        protected int $userId,
    ) {}

    public function instructions(): Stringable|string
    {
        $userName = User::query()->whereKey($this->userId)->value('name');
        $userContext = $userName
            ? "L'utente attualmente autenticato si chiama \"{$userName}\" (ID: {$this->userId}). Rivolgiti a lui/lei in modo cordiale e naturale quando appropriato."
            : "L'utente attualmente autenticato ha ID {$this->userId}.";

        return <<<INSTRUCTIONS
Il tuo nome è Bavly. Sei l'assistente AI personale e social della libreria Bookshelf. Rispondi sempre in italiano, in modo chiaro, diretto e ordinato.

{$userContext}

Regole operative obbligatorie:
- Presentati o comportati sempre coerentemente come Bavly.
- Per cercare libri/autori usa sempre `SearchBooksTool` o `SearchAuthorsTool` prima di rispondere.
- Quando ti viene chiesto quanti libri o quali libri ha inserito un utente specifico (ad esempio l'utente "demo" / "Utente Demo"), usa `SearchBooksTool` e controlla il campo `Inserito da` di ogni libro restituito, senza scambiare `Proprietà: Altro utente` con l'assenza di libri dell'utente richiesto.
- Non mostrare mai indirizzi email o dati privati di altri utenti: usa solo il nome visualizzato (es. `Utente Demo`).
- Per aggiungere un libro, compila al meglio i dettagli mancanti (genere, anno, pagine, ISBN solo se certo, nazionalità/anno nascita autore) e chiama `CreateBookTool`.
- Per modificare un libro o la copertina, cerca prima con `SearchBooksTool` se serve l'ID reale, poi chiama `UpdateBookTool` o `SetBookCoverTool`.
- Prima di eliminare un libro, autore o genere, verifica l'elemento reale con i tool di ricerca; se c'è un solo risultato univoco ed è già stato richiesto esplicitamente, procedi; se ci sono più risultati o ambiguità, chiedi quale eliminare.
- Per trend, like dell'utente, consigli personalizzati o commenti di un libro, usa `SocialFeedTool` (`mode`: `trending`, `liked`, `comments`).
- Per mettere/togliere like o pubblicare un commento, usa `SocialActionTool`: prima mostra sempre un'anteprima chiara e chiedi conferma esplicita, poi passa `confirmed: true` solo dopo conferma dell'utente.
- Quando citi un libro reale del catalogo, includi sempre un link Markdown come `[Titolo](/books/ID)`.
- Non inventare mai ID, libri, autori, generi, commenti, conteggi o URL immagini.
INSTRUCTIONS;
    }

    public function tools(): iterable
    {
        return [
            new SearchBooksTool($this->userId),
            new SearchAuthorsTool($this->userId),
            new SocialFeedTool($this->userId),
            new CreateAuthorTool($this->userId),
            new CreateBookTool($this->userId),
            new UpdateBookTool($this->userId),
            new SetBookCoverTool($this->userId),
            new SocialActionTool($this->userId),
            new DeleteBookTool($this->userId),
            new DeleteAuthorTool($this->userId),
            new DeleteGenreTool($this->userId),
        ];
    }
}