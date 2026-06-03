<!DOCTYPE html>
<html>

<head>
    <title>Digital Library</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="text-white fw-bold">
                📚 Digital Library
            </h1>

            <p class="text-secondary mb-0">
                Discover and manage your book collection
            </p>
        </div>

        <a href="/books/create" class="btn btn-danger">
            + Add Book
        </a>

    </div>

    <div class="card bg-black border-secondary mb-4">

        <div class="card-body">

            <form method="GET" action="/books">

                <div class="row">

                    <div class="col-md-4 mb-2">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Search title or author"
                        >

                    </div>

                    <div class="col-md-3 mb-2">

                        <select
                            name="category"
                            class="form-select"
                        >

                            <option value="">
                                All Categories
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-2 mb-2">

                        <input
                            type="number"
                            name="year"
                            value="{{ request('year') }}"
                            class="form-control"
                            placeholder="Year"
                        >

                    </div>

                    <div class="col-md-2 mb-2">

                        <button class="btn btn-danger w-100">
                            Filter
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <div class="row">

        @foreach($books as $book)

            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">

                <div
                    class="card bg-black text-white border-secondary h-100 shadow"
                >

                    @if($book->cover_image_path)

                        <img
                            src="{{ Storage::disk('s3')->url($book->cover_image_path) }}"
                            class="card-img-top"
                            style="
                                height: 350px;
                                object-fit: cover;
                            "
                        >

                    @else

                        <div
                            class="bg-secondary d-flex align-items-center justify-content-center"
                            style="
                                height: 350px;
                            "
                        >
                            No Cover
                        </div>

                    @endif

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $book->title }}
                        </h5>

                        <p class="text-secondary mb-1">
                            {{ $book->author }}
                        </p>

                        <span class="badge bg-danger">
                            {{ $book->category->name }}
                        </span>

                        <div class="mt-3">

                            <small class="text-secondary">
                                {{ $book->publication_year }}
                            </small>

                        </div>

                    </div>

                    <div class="card-footer bg-black border-secondary">

                        <a
                            href="/books/{{ $book->id }}/edit"
                            class="btn btn-warning btn-sm"
                        >
                            Edit
                        </a>

                        <form
                            action="/books/{{ $book->id }}"
                            method="POST"
                            class="d-inline"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                            >
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

    <div class="d-flex justify-content-center mt-4">

        {{ $books->links() }}

    </div>

</div>

</body>

</html>