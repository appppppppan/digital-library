<!DOCTYPE html>
<html>

<head>
    <title>Create Book</title>
</head>

<body>

    <h1>Create Book</h1>

    <a href="/books">Back</a>

    <br><br>

    <form method="POST" action="/books" enctype="multipart/form-data">
        @csrf

        <label>Category</label>
        <br>

        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Title</label>
        <br>

        <input type="text" name="title" required>

        <br><br>

        <label>Author</label>
        <br>

        <input type="text" name="author" required>

        <br><br>

        <label>Publisher</label>
        <br>

        <input type="text" name="publisher" required>

        <br><br>

        <label>Publication Year</label>
        <br>

        <input type="number" name="publication_year" required>

        <br><br>

        <label>Description</label>
        <br>

        <textarea name="description"></textarea>

        <br><br>

        <label>Cover</label>
        <br>

        <input type="file" name="cover">

        <br><br>

        <button type="submit">
            Save Book
        </button>

    </form>

</body>

</html>