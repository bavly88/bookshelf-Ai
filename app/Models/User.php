<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_admin'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    // ---------------- Relazioni ----------------

    // 1-N: un utente può avere molti prestiti
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    // 1-N: libri inseriti dall'utente
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    // 1-N: autori inseriti dall'utente
    public function authors(): HasMany
    {
        return $this->hasMany(Author::class);
    }

    // N-N: libri a cui l'utente ha messo like
    public function likedBooks(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'book_likes')->withTimestamps();
    }

    // 1-N: commenti scritti dall'utente
    public function bookComments(): HasMany
    {
        return $this->hasMany(BookComment::class);
    }
}