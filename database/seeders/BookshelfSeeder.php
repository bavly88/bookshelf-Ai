<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookshelfSeeder extends Seeder
{
    public function run(): void
    {
        $ownerId = User::query()->where('email', 'demo@example.com')->value('id');
        if (! $ownerId) {
            return;
        }

        $genreNames = ['Romanzo', 'Racconti', 'Saggio', 'Giallo', 'Poesia'];
        $genres = [];
        foreach ($genreNames as $name) {
            $genres[$name] = Genre::query()->firstOrCreate(['name' => $name]);
        }

        $authorDefinitions = [
            'calvino'   => ['Italo', 'Calvino', 'italiana', 1923],
            'morante'   => ['Elsa', 'Morante', 'italiana', 1912],
            'levi'      => ['Primo', 'Levi', 'italiana', 1919],
            'eco'       => ['Umberto', 'Eco', 'italiana', 1932],
            'ginzburg'  => ['Natalia', 'Ginzburg', 'italiana', 1916],
            'sciascia'  => ['Leonardo', 'Sciascia', 'italiana', 1921],
            'fruttero'  => ['Carlo', 'Fruttero', 'italiana', 1926],
            'lucentini' => ['Franco', 'Lucentini', 'italiana', 1920],
            'woolf'     => ['Virginia', 'Woolf', 'britannica', 1882],
        ];

        $authors = [];
        foreach ($authorDefinitions as $key => [$firstName, $lastName, $nationality, $birthYear]) {
            $authors[$key] = Author::query()->firstOrCreate(
                [
                    'first_name' => $firstName,
                    'last_name'  => $lastName,
                ],
                [
                    'nationality' => $nationality,
                    'birth_year'  => $birthYear,
                ]
            );
        }

        // [titolo, anno, pagine, genere, [autori]]
        $books = [
            ['Il barone rampante', 1957, 270, 'Romanzo', ['calvino']],
            ["Le città invisibili", 1972, 168, 'Romanzo', ['calvino']],
            ['Marcovaldo', 1963, 160, 'Racconti', ['calvino']],
            ['La storia', 1974, 660, 'Romanzo', ['morante']],
            ["L'isola di Arturo", 1957, 400, 'Romanzo', ['morante']],
            ['Il sistema periodico', 1975, 240, 'Racconti', ['levi']],
            ["Se questo è un uomo", 1947, 220, 'Saggio', ['levi']],
            ['Il nome della rosa', 1980, 503, 'Giallo', ['eco']],
            ['Il pendolo di Foucault', 1988, 509, 'Romanzo', ['eco']],
            ['Lessico famigliare', 1963, 230, 'Romanzo', ['ginzburg']],
            ['Il giorno della civetta', 1961, 130, 'Giallo', ['sciascia']],
            ['A ciascuno il suo', 1966, 160, 'Giallo', ['sciascia']],
            ['La donna della domenica', 1972, 450, 'Giallo', ['fruttero', 'lucentini']],
            ['Gita al faro', 1927, 230, 'Romanzo', ['woolf']],
            ["Una stanza tutta per sé", 1929, 160, 'Saggio', ['woolf']],
        ];

        foreach ($books as [$title, $year, $pages, $genre, $authorKeys]) {
            $book = Book::query()->firstOrNew([
                'user_id' => $ownerId,
                'title'   => $title,
            ]);

            if (! $book->exists) {
                $book->year     = $year;
                $book->pages    = $pages;
                $book->genre_id = $genres[$genre]->id;
                $book->save();
            }

            $authorIds = collect($authorKeys)
                ->map(fn ($k) => $authors[$k]->id)
                ->all();

            $book->authors()->syncWithoutDetaching($authorIds);
        }
    }
}