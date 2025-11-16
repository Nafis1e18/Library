<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
</head>

<body>
    <a href="/">BACK TO BOOK LIST</a>
    <h1>Add New Book</h1>
    <form action="/books" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="title">Title:</label>
        <input type="text" id="title" name="title" required><br><br>

        <label for="author">Author:</label>
        <input type="text" id="author" name="author" required><br><br>

        <label for="published_year">Published Year:</label>
        <input type="number" id="published_year" name="published_year" required><br><br>

        <label for="published_date">Published Date:</label>
        <input type="date" id="published_date" name="published_date" required><br><br>

        <label for="author_image">Author Image:</label>
        <input type="file" id="author_image" name="author_image" accept="image/*" required><br><br>

        <button type="submit">Add Book</button>
    </form>
</body>

</html>