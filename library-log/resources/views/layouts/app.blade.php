<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Overdue rows: light red background with a solid red edge */
        .table-danger.row-overdue > td {
            font-weight: 500;
        }
        .table-danger.row-overdue > td:first-child {
            border-left: 4px solid #dc3545;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('books.index') }}">Library Log</a>
        <div class="navbar-nav">
            <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
               href="{{ route('books.index') }}">Books</a>
            <a class="nav-link {{ request()->routeIs('borrowings.create') ? 'active' : '' }}"
               href="{{ route('borrowings.create') }}">Borrow a Book</a>
            <a class="nav-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}"
               href="{{ route('borrowings.index') }}">Borrowing Log</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>