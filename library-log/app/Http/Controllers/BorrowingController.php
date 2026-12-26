<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    // Day 5
    public function index()
    {
        //
    }

    public function create()
    {
        // Only books that still have copies available
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        // Business Rule #2: due date must be after today
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'nullable|string|max:50',
            'due_date' => 'required|date|after:today',
        ], [
            'book_id.required' => 'Please select a book.',
            'due_date.after' => 'The due date must be after today.',
        ]);

        return DB::transaction(function () use ($validated) {
            // Lock the row so the copy count cannot change while we check it
            $book = Book::lockForUpdate()->findOrFail($validated['book_id']);

            // Business Rule #1: cannot borrow a book with 0 copies
            if ($book->copies_available < 1) {
                return back()
                    ->withInput()
                    ->withErrors(['book_id' => 'This book has no copies available right now.']);
            }

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_id_number' => $validated['borrower_id_number'] ?? null,
                'borrowed_at' => today(),
                'due_date' => $validated['due_date'],
            ]);

            $book->decrement('copies_available');

            // Day 5: change this redirect to route('borrowings.index')
            return redirect()->route('books.index')
                ->with('success', "\"{$book->title}\" was borrowed by {$validated['borrower_name']}.");
        });
    }

    // Day 5
    public function returnBook(Borrowing $borrowing)
    {
        //
    }
}