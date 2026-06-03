<!DOCTYPE html>
<html>

<head>
    <title>Edit Book</title>
</head>

<body>

    <h1>Edit Book</h1>

    <a href="/books">Back</a>

    <br><br>

    <form method="POST" action="/books/{{ $book->id }}">
        @csrf
        @method('PUT')

        <label>Category</label>
        <br>

        <select name="category_id">

            @foreach($categories as $category)

                <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>

            @endforeach

        </select>

        <br><br>

        <label>Title</label>
        <br>

        <input type="text" name="title" value="{{ $book->title }}">

        <br><br>

        <label>Author</label>
        <br>

        <input type="text" name="author" value="{{ $book->author }}">

        <br><br>

        <label>Publisher</label>
        <br>

        <input type="text" name="publisher" value="{{ $book->publisher }}">

        <br><br>

        <label>Publication Year</label>
        <br>

        <input type="number" name="publication_year" value="{{ $book->publication_year }}">

        <br><br>

        <label>Description</label>
        <br>

        <textarea name="description">{{ $book->description }}</textarea>

        <br><br>

        <button type="submit">
            Update Book
        </button>

    </form>

</body>

</html>