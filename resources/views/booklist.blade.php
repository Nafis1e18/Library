<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book List</title>
</head>
<body>
    <h1>Book List</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Published Year</th>
                <th>Published Date</th>
                <th>Author Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <form action="/books/update/{{ $book->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <td>
                            <input type="text" name="title" value="{{ $book->title }}" required>
                        </td>
                        <td>
                            <input type="text" name="author" value="{{ $book->author }}" required>
                        </td>
                        <td>
                            <input type="number" name="published_year" value="{{ $book->published_year }}" required>
                        </td>
                        <td>
                            <input type="date" name="published_date" value="{{ $book->published_date }}" required>
                        </td>
                        <td>
                            @if ($book->author_image)
                                <img src="{{ asset($book->author_image) }}" alt="Author Image" width="50"><br>
                            @endif
                            <input type="file" name="author_image" accept="image/*">
                        </td>
                        <td>
                            <button type="submit">Update</button>
                            <a href="/books/delete/{{ $book->id }}" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </form>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>