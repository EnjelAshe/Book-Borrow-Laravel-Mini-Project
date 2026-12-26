@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Book Details</h3>
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to Books</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">{{ $book->title }}</h5>
        <p class="mb-1"><strong>Author:</strong> {{ $book->author }}</p>
        <p class="mb-1"><strong>ISBN:</strong> {{ $book->isbn }}</p>
        <p class="mb-1"><strong>Category:</strong> {{ $book->category ?? 'N/A' }}</p>
        <p class="mb-0"><strong>Copies Available:</strong> {{ $book->copies_available }}</p>
    </div>
</div>

<h5>Borrowing History</h5>

<table class="table table-bordered bg-white">
    <thead class="table-light">
        <tr>
            <th>Borrower</th>
            <th>ID Number</th>
            <th>Borrowed</th>
            <th>Due</th>
            <th>Returned</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse($borrowings as $borrowing)
        <tr class="{{ $borrowing->status === 'Overdue' ? 'table-danger' : '' }}">
            <td>{{ $borrowing->borrower_name }}</td>
            <td>{{ $borrowing->borrower_id_number }}</td>
            <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
            <td>{{ $borrowing->returned_at ? $borrowing->returned_at->format('M d, Y') : '-' }}</td>
            <td>{{ $borrowing->status }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">This book has no borrowing history.</td>
        </tr>
    @endforelse
    </tbody>
</table>
@endsection