<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    private const STATUSES = ['all', 'borrowed', 'overdue', 'returned'];

    public function index(Request $request)
    {
        // Unknown values (for example ?status=banana) fall back to "all"
        $status = $request->query('status', 'all');
        if (! in_array($status, self::STATUSES, true)) {
            $status = 'all';
        }

        $query = Borrowing::with('book');

        if ($status === 'borrowed') {
            // not returned and the due date has not passed
            $query->whereNull('returned_at')->where('due_date', '>=', today()->toDateString());
        } elseif ($status === 'overdue') {
            // not returned and the due date has passed
            $query->whereNull('returned_at')->where('due_date', '<', today()->toDateString());
        } elseif ($status === 'returned') {
            $query->whereNotNull('returned_at');
        }

        $borrowings = $query
            ->orderByDesc('borrowed_at')
            ->orderByDesc('id')
            ->get();

        // Numbers shown on the filter tabs
        $today = today()->toDateString();
        $counts = [
            'all' => Borrowing::count(),
            'borrowed' => Borrowing::whereNull('returned_at')->where('due_date', '>=', $today)->count(),
            'overdue' => Borrowing::whereNull('returned_at')->where('due_date', '<', $today)->count(),
            'returned' => Borrowing::whereNotNull('returned_at')->count(),
        ];

        return view('borrowings.index', compact('borrowings', 'status', 'counts'));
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

            return redirect()->route('borrowings.index')
                ->with('success', "\"{$book->title}\" was borrowed by {$validated['borrower_name']}.");
        });
    }

    public function returnBook(Borrowing $borrowing)
    {
        return DB::transaction(function () use ($borrowing) {
            // Re-read the record with a lock, so a second click or tab sees the latest state
            $borrowing = Borrowing::with('book')->lockForUpdate()->findOrFail($borrowing->id);

            // Business Rule #5: a returned borrowing cannot be returned again
            if ($borrowing->returned_at !== null) {
                return back()->with('error', 'This book has already been returned.');
            }

            $borrowing->update(['returned_at' => today()]);
            $borrowing->book->increment('copies_available');

            // back() keeps the filter the user was looking at
            return back()->with(
                'success',
                "\"{$borrowing->book->title}\" was returned by {$borrowing->borrower_name}."
            );
        });
    }
}