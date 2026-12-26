@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Books</h3>
    <a href="{{ route('books.create') }}" class="btn btn-primary">Add Book</a>
</div>

<table class="table table-bordered bg-white align-middle">
    <thead class="table-light">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Copies Available</th>
            <th style="width: 220px;">Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse($books as $book)
        <tr>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->category }}</td>
            <td>{{ $book->copies_available }}</td>
            <td>
                <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this book?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">No books yet.</td>
        </tr>
    @endforelse
    </tbody>
</table>
@endsection