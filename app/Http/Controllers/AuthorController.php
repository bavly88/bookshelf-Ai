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
            ->with('user')
            ->withCount('books')
            ->when($terms !== [], function ($query) use ($terms) {
                foreach ($terms as $term) {
                    $query->where(function ($sub) use ($term) {
                        $sub->where('first_name', 'like', "%{$term}%")
                            ->orWhere('last_name', 'like', "%{$term}%")
                            ->orWhere('nationality', 'like', "%{$term}%");
                    });
                }
            })
            ->orderByRaw("COALESCE(NULLIF(last_name, ''), first_name) ASC")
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
        $data['user_id'] = $request->user()->id;

        $photoPath = $this->resolvePhotoPath($request, null);
        if ($photoPath !== null) {
            $data['photo_path'] = $photoPath;
        }

        $author = Author::create($data);

        return redirect()
            ->route('authors.show', $author)
            ->with('success', 'Autore aggiunto.');
    }

    public function show(Author $author): View
    {
        $author->load(['user', 'books.genre', 'books.authors'])->loadCount('books');

        return view('authors.show', compact('author'));
    }

    public function edit(Request $request, Author $author): View
    {
        $this->authorizeOwner($request, $author);

        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author): RedirectResponse
    {
        $this->authorizeOwner($request, $author);

        $data = $this->validatedData($request);
        $photoPath = $this->resolvePhotoPath($request, $author->photo_path);

        if ($photoPath !== null) {
            $data['photo_path'] = $photoPath;
        }

        $author->update($data);

        return redirect()
            ->route('authors.show', $author)
            ->with('success', 'Autore aggiornato.');
    }

    public function destroy(Request $request, Author $author): RedirectResponse
    {
        $this->authorizeOwner($request, $author);

        DB::transaction(function () use ($author) {
            $author->books()->detach();
            $author->delete();
        });

        return redirect()
            ->route('authors.index')
            ->with('success', 'Autore eliminato.');
    }

    private function authorizeOwner(Request $request, Author $author): void
    {
        if (! $author->isOwnedBy($request->user())) {
            abort(403, 'Puoi modificare o eliminare solo gli autori che hai inserito tu.');
        }
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'first_name'  => ['nullable', 'required_without:last_name', 'string', 'max:120'],
            'last_name'   => ['nullable', 'required_without:first_name', 'string', 'max:120'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'birth_date'  => ['nullable', 'date'],
            'bio'         => ['nullable', 'string', 'max:2000'],
            'photo'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'photo_url'   => ['nullable', 'string', 'max:500'],
        ], [
            'first_name.required_without' => 'Inserisci almeno un nome, un cognome o uno pseudonimo.',
            'last_name.required_without'  => 'Inserisci almeno un nome, un cognome o uno pseudonimo.',
        ]);

        $nationality = trim((string) ($validated['nationality'] ?? ''));
        $bio = trim((string) ($validated['bio'] ?? ''));

        return [
            'first_name'  => trim((string) ($validated['first_name'] ?? '')),
            'last_name'   => trim((string) ($validated['last_name'] ?? '')),
            'nationality' => $nationality !== '' ? $nationality : null,
            'birth_date'  => $validated['birth_date'] ?? null,
            'bio'         => $bio !== '' ? $bio : null,
        ];
    }

    private function resolvePhotoPath(Request $request, ?string $currentPath): ?string
    {
        if ($request->hasFile('photo')) {
            $disk = config('filesystems.default') === 'cloudinary' ? 'cloudinary' : 'public';
            $stored = $request->file('photo')->store('authors', $disk);

            if ($stored) {
                return $stored;
            }
        }

        $url = trim((string) $request->input('photo_url', ''));
        if ($url !== '') {
            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
                return $url;
            }
        }

        return $currentPath;
    }
}