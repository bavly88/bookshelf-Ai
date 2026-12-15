<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Loan>
 */
class LoanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $loanedAt = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'user_id'     => User::inRandomOrder()->value('id') ?? User::factory(),
            'book_id'     => Book::inRandomOrder()->value('id') ?? Book::factory(),
            'loaned_at'   => $loanedAt,
            'returned_at' => fake()->boolean(70)
                ? fake()->dateTimeBetween($loanedAt, 'now')
                : null,
        ];
    }
}