<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Borrowing>
 */
class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->numerify('20##-#####'),
            'borrowed_at' => now()->subDays(2)->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'returned_at' => null,
        ];
    }

    // Not returned, due date still in the future
    public function borrowed(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(2)->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
            'returned_at' => null,
        ]);
    }

    // Not returned, due date already passed
    public function overdue(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(20)->toDateString(),
            'due_date' => now()->subDays(6)->toDateString(),
            'returned_at' => null,
        ]);
    }

    // Already returned
    public function returned(): static
    {
        return $this->state(fn () => [
            'borrowed_at' => now()->subDays(25)->toDateString(),
            'due_date' => now()->subDays(11)->toDateString(),
            'returned_at' => now()->subDays(13)->toDateString(),
        ]);
    }
}