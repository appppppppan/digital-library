<h1>Books</h1>

<a href="/books/create">Add Book</a>

<form method="GET" action="/books">
    <input type="text" name="search" placeholder="Search title or author">

    <button type="submit">
        Search
    </button>
</form>

<br>

<table border="1">
    <tr>
        <th>Title</th>
        <th>Action</th>
    </tr>

    @foreach($books as $book)
        <tr>
            <td>{{ $book->title }}</td>

            <td>
                <a href="/books/{{ $book->id }}/edit">
                    Edit
                </a>

                <br><br>

                <form action="/books/{{ $book->id }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
{{ $books->links() }}