<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();

        $myBooks = Book::query()
            ->where('user_id', $user->id)
            ->with(['authors', 'genre'])
            ->withCount(['likedBy', 'comments'])
            ->latest()
            ->get();

        $totalBooksAdded = $myBooks->count();
        $totalLikesReceived = (int) $myBooks->sum('liked_by_count');
        $totalCommentsReceived = (int) $myBooks->sum('comments_count');

        $likedBooks = $user->likedBooks()
            ->with(['authors', 'user'])
            ->withCount(['likedBy', 'comments'])
            ->latest('book_likes.created_at')
            ->get();

        $myComments = $user->bookComments()
            ->with(['book.authors'])
            ->latest()
            ->take(10)
            ->get();

        return view('profile.show', [
            'user'                  => $user,
            'myBooks'               => $myBooks,
            'totalBooksAdded'       => $totalBooksAdded,
            'totalLikesReceived'    => $totalLikesReceived,
            'totalCommentsReceived' => $totalCommentsReceived,
            'likedBooks'            => $likedBooks,
            'myComments'            => $myComments,
        ]);
    }
}