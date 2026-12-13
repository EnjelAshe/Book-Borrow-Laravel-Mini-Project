<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 15 books, 5 copies each so copies never go negative
        $pool = Book::factory(15)->create(['copies_available' => 5])->shuffle();

        // 3 returned
        foreach ($pool->splice(0, 3) as $book) {
            Borrowing::factory()->create([
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(14),
                'due_date' => now()->subDays(7),
                'returned_at' => now()->subDays(8),
            ]);
        }

        // 4 borrowed (not yet due)
        foreach ($pool->splice(0, 4) as $book) {
            Borrowing::factory()->create([
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(2),
                'due_date' => now()->addDays(7),
            ]);
            $book->decrement('copies_available');
        }

        // 3 overdue
        foreach ($pool->splice(0, 3) as $book) {
            Borrowing::factory()->create([
                'book_id' => $book->id,
                'borrowed_at' => now()->subDays(12),
                'due_date' => now()->subDays(5),
            ]);
            $book->decrement('copies_available');
        }
    }
}