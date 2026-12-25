<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => Str::title(fake()->words(3, true)),
            'author' => fake()->name(),
            'isbn' => fake()->unique()->isbn13(),
            'category' => fake()->randomElement(['Fiction', 'Science', 'IT', 'History', 'Math']),
            // At least 2, so the seeder can safely borrow one copy
            'copies_available' => fake()->numberBetween(2, 5),
        ];
    }
}