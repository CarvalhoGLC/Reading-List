<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add book</title>
</head>
<body>
    <h1>Add book</h1>

    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}">
        @error('title')
            <p>{{ $message }}</p>
        @enderror
        
        <label for="author">Author</label>
        <input type="text" id="author" name="author" value="{{ old('author') }}">
        @error('author')
            <p>{{ $message }}</p>
        @enderror
        
        <label for="status">Status</label>
        <select id="status" name="status">
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status') === $status->value)>
                    {{ $status->value }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p>{{ $message }}</p>
        @enderror

        <label for="rating">Rating (1-5)</label>
        <input type="number" id="rating" name="rating" min="1" max="5" value="{{ old('rating') }}">
        @error('rating')
            <p>{{ $message }}</p>
        @enderror

        <label for="notes">Notes</label>
        <textarea id="notes" name="notes">{{ old('notes') }}</textarea>
        @error('notes')
            <p>{{ $message }}</p>
        @enderror
        <button type="submit">Save</button>
    </form>

    <a href="{{ route('books.index') }}">Back</a>
</body>
</html>