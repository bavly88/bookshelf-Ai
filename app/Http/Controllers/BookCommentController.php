<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookCommentController extends Controller
{
    public function store(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:1000'],
        ], [
            'body.required' => 'Scrivi un commento prima di inviare.',
            'body.min'      => 'Il commento deve avere almeno 2 caratteri.',
            'body.max'      => 'Il commento non può superare i 1000 caratteri.',
        ]);

        $cleanBody = trim($validated['body']);

        if (mb_strlen($cleanBody) < 2) {
            return back()
                ->withErrors(['body' => 'Il commento deve avere almeno 2 caratteri.'])
                ->withInput();
        }

        $book->comments()->create([
            'user_id' => $request->user()->id,
            'body'    => $cleanBody,
        ]);

        return back()->with('success', 'Commento pubblicato.');
    }

    public function destroy(Request $request, BookComment $comment): RedirectResponse
    {
        // Carica il libro associato al commento se non è già stato caricato
        $comment->loadMissing('book');

        $user = $request->user();
        $userId = (int) $user->id;
        $isAdmin = $user->isAdmin();
        $isCommentAuthor = (int) $comment->user_id === $userId;
        $isBookOwner = (int) ($comment->book?->user_id ?? 0) === $userId;

        // Se non è admin, né l'autore del commento, né il proprietario del libro, blocca con 403
        abort_if(
            ! $isAdmin && ! $isCommentAuthor && ! $isBookOwner,
            403,
            'Non hai i permessi per eliminare questo commento.'
        );

        $comment->delete();

        return back()->with('success', 'Commento eliminato.');
    }
}