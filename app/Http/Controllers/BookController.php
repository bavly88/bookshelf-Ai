<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Cloudinary\Cloudinary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * | Verbo     | URI                | Metodo  | Nome rotta    |
 * |-----------|--------------------|---------|---------------|
 * | GET       | /books             | index   | books.index   |
 * | GET       | /books/create      | create  | books.create  |
 * | POST      | /books             | store   | books.store   |
 * | GET       | /books/{book}      | show    | books.show    |
 * | GET       | /books/{book}/edit | edit    | books.edit    |
 * | PUT/PATCH | /books/{book}      | update  | books.update  |
 * | DELETE    | /books/{book}      | destroy | books.destroy |
 */
class BookController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $genreId = $request->query('genre');
        $userId = auth()->id();

        $books = Book::query()
            ->with(['authors', 'genre'])
            ->withCount(['likedBy', 'comments'])
            ->when(
                $userId !== null,
                fn ($query) => $query->withExists([
                    'likedBy as is_liked_by_me' => fn ($qLike) => $qLike->where('users.id', $userId),
                ])
            )
            ->search($q)
            ->when($genreId, fn ($query, $id) => $query->where('genre_id', $id))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books'  => $books,
            'genres' => Genre::orderBy('name')->get(),
            'q'      => $q,
        ]);
    }

    public function create(): View
    {
        return view('books.create', [
            'book'    => new Book(),
            'genres'  => Genre::orderBy('name')->get(),
            'authors' => Author::orderBy('last_name')->get(),
        ]);
    }

    public function store(BookRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $this->uploadCoverToCloudinary($request->file('cover')->getRealPath());
        }

        $authorIds = $this->resolveAuthorIds($request, $data['author_ids'] ?? []);

        $book = new Book($data);
        $book->user_id = $request->user()->id;
        $book->cover_path = $data['cover_path'] ?? null;
        $book->save();
        $book->authors()->sync($authorIds);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Libro creato.');
    }

    public function show(Book $book): View
    {
        $book->load(['authors', 'genre', 'user', 'comments.user'])
            ->loadCount(['likedBy', 'comments']);

        $isLikedByMe = auth()->check()
            ? $book->likedBy()->where('users.id', auth()->id())->exists()
            : false;

        return view('books.show', compact('book', 'isLikedByMe'));
    }

    public function edit(Book $book): View
    {
        $this->authorizeOwner($book);

        return view('books.edit', [
            'book'    => $book->load('authors'),
            'genres'  => Genre::orderBy('name')->get(),
            'authors' => Author::orderBy('last_name')->get(),
        ]);
    }

    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $this->authorizeOwner($book);

        $request->validate([
            'rename_author_name' => ['nullable', 'string', 'max:255'],
        ]);

        $data = $request->validated();

        if ($request->hasFile('cover')) {
            $this->deleteExistingCover($book->cover_path);
            $data['cover_path'] = $this->uploadCoverToCloudinary($request->file('cover')->getRealPath());
        }

        $authorIds = $this->resolveAuthorIds($request, $data['author_ids'] ?? []);
        $this->renameSelectedAuthorIfRequested($request, $authorIds);

        $book->fill($data);
        if (array_key_exists('cover_path', $data)) {
            $book->cover_path = $data['cover_path'];
        }
        $book->save();
        $book->authors()->sync($authorIds);

        return redirect()->route('books.show', $book)->with('success', 'Libro aggiornato.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $this->authorizeOwner($book);

        $this->deleteExistingCover($book->cover_path);

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Libro eliminato.');
    }

    private function uploadCoverToCloudinary(string $realPath): string
    {
        $cloudinaryUrl = config('services.cloudinary.url') ?: env('CLOUDINARY_URL');
        $cloudinary = new Cloudinary($cloudinaryUrl);

        $upload = $cloudinary->uploadApi()->upload($realPath, [
            'folder' => 'bookshelf/covers',
        ]);

        return $upload['secure_url'];
    }

    private function deleteExistingCover(?string $coverPath): void
    {
        if (! $coverPath) {
            return;
        }

        if (str_starts_with($coverPath, 'http://') || str_starts_with($coverPath, 'https://')) {
            $publicId = $this->extractCloudinaryPublicId($coverPath);

            if ($publicId) {
                $cloudinaryUrl = config('services.cloudinary.url') ?: env('CLOUDINARY_URL');
                if ($cloudinaryUrl) {
                    (new Cloudinary($cloudinaryUrl))->uploadApi()->destroy($publicId);
                }
            }

            return;
        }

        Storage::disk('public')->delete($coverPath);
    }

    private function extractCloudinaryPublicId(string $url): ?string
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (! $path) {
            return null;
        }

        // Esempio URL: /<cloud_name>/image/upload/v1700000000/bookshelf/covers/abc123.jpg
        if (! preg_match('#/upload/(?:v\d+/)?(.+?)\.[a-zA-Z0-9]+$#', $path, $matches)) {
            return null;
        }

        return $matches[1];
    }

    private function renameSelectedAuthorIfRequested(Request $request, array $authorIds): void
    {
        $rawRename = trim((string) $request->input('rename_author_name', ''));
        if ($rawRename === '' || empty($authorIds)) {
            return;
        }

        $targetAuthorId = (int) $authorIds[0];
        $author = Author::find($targetAuthorId);
        if (! $author) {
            return;
        }

        $parts = preg_split('/\s+/', $rawRename, 2) ?: [];
        $firstName = count($parts) === 2 ? $parts[0] : '';
        $lastName = count($parts) === 2 ? $parts[1] : $parts[0];

        $author->update([
            'first_name' => $firstName,
            'last_name'  => $lastName,
        ]);
    }

    private function resolveAuthorIds(Request $request, array $validatedAuthorIds): array
    {
        $authorIds = collect($validatedAuthorIds)->map(fn ($id) => (int) $id);
        $rawNewAuthor = trim((string) $request->input('new_author', ''));

        if ($rawNewAuthor !== '') {
            $parts = preg_split('/\s+/', $rawNewAuthor, 2);
            $firstName = count($parts) === 2 ? $parts[0] : '';
            $lastName = count($parts) === 2 ? $parts[1] : $parts[0];

            $author = Author::firstOrCreate(
                [
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                ],
                [
                    'user_id' => $request->user()?->id,
                ]
            );

            $authorIds->push((int) $author->id);
        }

        return $authorIds->unique()->values()->all();
    }

    private function authorizeOwner(Book $book): void
    {
        abort_if(
            ! $book->isOwnedBy(auth()->user()),
            403,
            'Non puoi modificare o eliminare un libro inserito da un altro utente.'
        );
    }
}