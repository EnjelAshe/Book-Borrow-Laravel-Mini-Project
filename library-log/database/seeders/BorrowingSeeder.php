<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::inRandomOrder()->get();

        // 4 returned (copies were already given back, so no decrement)
        for ($i = 0; $i < 4; $i++) {
            Borrowing::factory()->returned()->create([
                'book_id' => $books->random()->id,
            ]);
        }

        // 3 currently borrowed, each on a different book
        foreach ($books->slice(0, 3) as $book) {
            Borrowing::factory()->borrowed()->create(['book_id' => $book->id]);
            $book->decrement('copies_available');
        }

        // 3 overdue, each on a different book
        foreach ($books->slice(3, 3) as $book) {
            Borrowing::factory()->overdue()->create(['book_id' => $book->id]);
            $book->decrement('copies_available');
        }
    }
}