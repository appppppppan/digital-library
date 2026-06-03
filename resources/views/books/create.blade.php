<h1>Create Book</h1>

<form method="POST" action="/books">
    @csrf

    <input type="text" name="title" placeholder="Title">
    <br><br>

    <input type="text" name="author" placeholder="Author">
    <br><br>

    <input type="text" name="publisher" placeholder="Publisher">
    <br><br>

    <input type="number" name="publication_year" placeholder="Year">
    <br><br>

    <button type="submit">
        Save
    </button>
</form>