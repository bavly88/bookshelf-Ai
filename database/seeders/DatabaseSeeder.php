<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Utente di prova idempotente per il login (password: password)
        User::query()->firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Utente Demo',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $this->call(AdminUserSeeder::class);

        // Esegui BookshelfSeeder solo se non già popolato o se esplicitamente richiesto
        if (Book::query()->count() === 0) {
            $this->call(BookshelfSeeder::class);
        }

        // Dati finti per paginazione: disattivati di default se SEED_FAKE_DATA non è attivo
        if (filter_var(env('SEED_FAKE_DATA', false), FILTER_VALIDATE_BOOL)) {
            Author::factory(5)
                ->has(Book::factory(3))
                ->create();

            Loan::factory(20)->create();
        }
    }
}