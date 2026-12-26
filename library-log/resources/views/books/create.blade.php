@extends('layouts.app')

@section('content')
<h3>Add Book</h3>

<form action="{{ route('books.store') }}" method="POST" class="card card-body">
    @csrf

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" value="{{ old('title') }}"
               class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Author</label>
        <input type="text" name="author" value="{{ old('author') }}"
               class="form-control @error('author') is-invalid @enderror">
        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn') }}"
               class="form-control @error('isbn') is-invalid @enderror">
        @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <input type="text" name="category" value="{{ old('category') }}"
               class="form-control @error('category') is-invalid @enderror">
        @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Copies Available</label>
        <input type="number" name="copies_available" value="{{ old('copies_available', 1) }}"
               class="form-control @error('copies_available') is-invalid @enderror">
        @error('copies_available') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
@endsection