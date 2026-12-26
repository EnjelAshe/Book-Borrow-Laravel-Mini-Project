@extends('layouts.app')

@section('content')
<h3>Borrow a Book</h3>

@if($books->isEmpty())
    <div class="alert alert-warning">
        No books are available to borrow right now. All copies are checked out.
    </div>
@endif

<form action="{{ route('borrowings.store') }}" method="POST" class="card card-body">
    @csrf

    <div class="mb-3">
        <label class="form-label">Book</label>
        <select name="book_id" class="form-select @error('book_id') is-invalid @enderror">
            <option value="">Select a book</option>
            @foreach($books as $book)
                <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>
                    {{ $book->title }} by {{ $book->author }} ({{ $book->copies_available }} available)
                </option>
            @endforeach
        </select>
        @error('book_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Borrower Name</label>
        <input type="text" name="borrower_name" value="{{ old('borrower_name') }}"
               class="form-control @error('borrower_name') is-invalid @enderror">
        @error('borrower_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Borrower ID Number (student or employee)</label>
        <input type="text" name="borrower_id_number" value="{{ old('borrower_id_number') }}"
               class="form-control @error('borrower_id_number') is-invalid @enderror">
        @error('borrower_id_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Due Date</label>
        <input type="date" name="due_date" value="{{ old('due_date') }}"
               class="form-control @error('due_date') is-invalid @enderror">
        @error('due_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div>
        <button type="submit" class="btn btn-primary">Borrow</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection