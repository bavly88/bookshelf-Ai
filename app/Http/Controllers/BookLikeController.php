<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookLikeController extends Controller
{
    public function toggle(Request $request, Book $book): RedirectResponse
    {
        DB::transaction(function () use ($request, $book): void {
            $request->user()->likedBooks()->toggle($book->id);
        });

        return back()->with('success', 'Preferenza aggiornata.');
    }
}