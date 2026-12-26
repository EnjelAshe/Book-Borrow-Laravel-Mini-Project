<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('books.index') }}">Library Log</a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('books.index') }}">Books</a>

            {{-- Day 4: change href to {{ route('borrowings.create') }} --}}
            <a class="nav-link" href="#">Borrow a Book</a>

            {{-- Day 4: change href to {{ route('borrowings.index') }} --}}
            <a class="nav-link" href="#">Borrowing Log</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>