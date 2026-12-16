<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/*
 * Mass assignment: solo questi campi si possono riempire con
 * Book::create($array) o $book->update($array).
 * user_id e cover_path NON ci sono: li impostiamo noi nel controller.
 * (Forma equivalente, molto diffusa nei tutorial: protected $fillable = [...];)
 */
#[Fillable(['title', 'isbn', 'year', 'pages', 'genre_id'])]
class Book extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'year'  => 'integer',
            'pages' => 'integer',
        ];
    }

    public function isOwnedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($this->user_id === null) {
            return false;
        }

        return (int) $this->user_id === (int) $user->id;
    }

    public function coverUrl(): ?string
    {
        if (! $this->cover_path) {
            return null;
        }

        if (str_starts_with($this->cover_path, 'http://') || str_starts_with($this->cover_path, 'https://')) {
            return $this->cover_path;
        }

        return Storage::disk('public')->url($this->cover_path);
    }

    // ---------------- Relazioni ----------------

    // 1-N, lato "molti": il libro appartiene a un genere
    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // N-N
    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class);
    }

    // 1-N: un libro può avere molti prestiti
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // N-N: utenti a cui piace il libro
    public function likedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'book_likes')->withTimestamps();
    }

    // 1-N: commenti sul libro
    public function comments(): HasMany
    {
        return $this->hasMany(BookComment::class)->latest();
    }

    // ---------------- Accessor ----------------

    /*
     * Uso: $book->is_long
     * Restituisce true se il libro ha più di 400 pagine.
     */
    protected function isLong(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => ($attributes['pages'] ?? 0) > 400,
        );
    }

    // ---------------- Query scope ----------------

    /* Uso: Book::search('calvino')->get()
     * Cerca nel titolo e nel cognome degli autori.
     * (Forma equivalente nelle versioni precedenti: public function scopeSearch(...))
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        if (blank($term)) {
            return;
        }

        $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhereHas('authors', fn (Builder $a) => $a->where('last_name', 'like', "%{$term}%"));
        });
    }

    /*
     * Uso: Book::publishedBetween(1960, 1970)->pluck('title')
     * Filtra i libri pubblicati tra $from e $to (estremi inclusi).
     */
    #[Scope]
    protected function publishedBetween(Builder $query, int $from, int $to): void
    {
        $query->whereBetween('year', [$from, $to]);
    }
}