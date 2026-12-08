<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Edit book</title>
</head>
<body>
    <h1>Edit book</h1>
    
    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}">
        @error('title')
            <p>{{ $message }}</p>
        @enderror
        
        <label for="author">Author</label>
        <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}">
        @error('author')
            <p>{{ $message }}</p>
        @enderror
        
        <label for="rating">Rating (1-5)</label>
        <input type="number" id="rating" name="rating" min="1" max="5" value="{{ old('rating', $book->rating) }}">
        @error('rating')
            <p>{{ $message }}</p>
        @enderror
        
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes">{{ old('notes', $book->notes) }}</textarea>
        @error('notes')
            <p>{{ $message }}</p>
        @enderror
        
        <label for="status">Status</label>
        <select id="status" name="status">
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', $book->status->value) === $status->value)>
                    {{ $status->value }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p>{{ $message }}</p>
        @enderror
        <button type="submit">Update</button>
    </form>
    <a href="{{ route('books.index') }}">Back</a>
</body>
</html>