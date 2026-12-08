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
        @forelse ($books as $book)
            <li>
                {{ $book->title }} by {{ $book->author }}
                ({{ $book->status->value }})
                {{ $book->rating ?? '-'}}
    
                <a href="{{ route('books.edit', $book) }}">Edit</a>
                
                <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?')" style="display: inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @empty
            <li>
                No books yet.
            </li>
        @endforelse
    </ul>
</body>
</html>