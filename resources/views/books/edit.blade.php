<h1>Edit Book</h1>

<form method="POST" action="/books/{{ $book->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $book->title }}" placeholder="Title">

    <br><br>

    <input type="text" name="author" value="{{ $book->author }}" placeholder="Author">

    <br><br>

    <input type="text" name="publisher" value="{{ $book->publisher }}" placeholder="Publisher">

    <br><br>

    <input type="number" name="publication_year" value="{{ $book->publication_year }}" placeholder="Year">

    <br><br>

    <textarea name="description">{{ $book->description }}</textarea>

    <br><br>

    <button type="submit">
        Update
    </button>
</form>