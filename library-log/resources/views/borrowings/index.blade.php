@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Borrowing Log</h3>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Borrow a Book</a>
</div>

{{-- Status filter --}}
<ul class="nav nav-pills mb-3">
    @foreach(['all' => 'All', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'] as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $status === $key ? 'active' : '' }}"
               href="{{ route('borrowings.index', ['status' => $key]) }}">
                {{ $label }}
                <span class="badge rounded-pill {{ $status === $key ? 'text-bg-light' : 'text-bg-secondary' }}">
                    {{ $counts[$key] }}
                </span>
            </a>
        </li>
    @endforeach
</ul>

<div class="table-responsive">
<table class="table table-bordered bg-white align-middle">
    <thead class="table-light">
        <tr>
            <th>Book</th>
            <th>Borrower</th>
            <th>ID Number</th>
            <th>Borrowed</th>
            <th>Due</th>
            <th>Status</th>
            <th style="width: 110px;">Action</th>
        </tr>
    </thead>
    <tbody>
    @forelse($borrowings as $borrowing)
        <tr class="{{ $borrowing->status === 'Overdue' ? 'table-danger row-overdue' : '' }}">
            <td>{{ $borrowing->book->title }}</td>
            <td>{{ $borrowing->borrower_name }}</td>
            <td>{{ $borrowing->borrower_id_number }}</td>
            <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
            <td>
                @if($borrowing->status === 'Returned')
                    <span class="badge text-bg-success">Returned</span>
                    <div class="small text-muted">{{ $borrowing->returned_at->format('M d, Y') }}</div>
                @elseif($borrowing->status === 'Overdue')
                    <span class="badge text-bg-danger">Overdue</span>
                @else
                    <span class="badge text-bg-primary">Borrowed</span>
                @endif
            </td>
            <td>
                @if($borrowing->returned_at === null)
                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST"
                          onsubmit="return confirm('Mark this book as returned?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success">Return</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center text-muted py-4">
                @if($status === 'all')
                    No borrowing records yet.
                @else
                    No {{ $status }} records found.
                @endif
            </td>
        </tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection