<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My books</title>
</head>
<body>
    <h1>My books</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <a href="{{ route('books.create') }}">Add book</a>

    <ul>
        {{-- TODO 34: loop over $books with @forelse and show title, author,
             status and rating. The status is an enum, so use $book->status->value.
             The rating can be null. In @empty, show 'No books yet.' --}}
        @forelse ($books as $book)
            <li>
                {{ $book->title }} by {{ $book->author }}
                ({{ $book->status->value }})
                {{ $book->rating ?? '-'}}
            </li>
        @empty
            <li>No books yet.</li>
        @endforelse
    </ul>
</body>
</html>