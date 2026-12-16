<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $terms = preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $authors = Author::query()
            ->withCount('books')
            ->when($terms !== [], function ($query) use ($terms) {
                foreach ($terms as $term) {
                    $query->where(function ($sub) use ($term) {
                        $sub->where('first_name', 'like', "%{$term}%")
                            ->orWhere('last_name', 'like', "%{$term}%");
                    });
                }
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(12)
            ->withQueryString();

        return view('authors.index', compact('authors', 'q'));
    }

    public function create(): View
    {
        return view('authors.create', [
            'author' => new Author(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $author = Author::create($data);

        return redirect()
            ->route('authors.show', $author)
            ->with('success', 'Autore aggiunto.');
    }

    public function show(Author $author): View
    {
        $author->load(['books.genre', 'books.authors'])->loadCount('books');

        return view('authors.show', compact('author'));
    }

    public function edit(Author $author): View
    {
        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author): RedirectResponse
    {
        $data = $this->validatedData($request);

        $author->update($data);

        return redirect()
            ->route('authors.show', $author)
            ->with('success', 'Autore aggiornato.');
    }

    public function destroy(Author $author): RedirectResponse
    {
        DB::transaction(function () use ($author) {
            $author->books()->detach();
            $author->delete();
        });

        return redirect()
            ->route('authors.index')
            ->with('success', 'Autore eliminato.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'first_name' => ['nullable', 'string', 'max:120'],
            'last_name'  => ['required', 'string', 'max:120'],
        ]);

        return [
            'first_name' => trim((string) ($validated['first_name'] ?? '')),
            'last_name'  => trim((string) $validated['last_name']),
        ];
    }
}