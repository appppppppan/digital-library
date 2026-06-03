<!DOCTYPE html>
<html>

<head>
    <title>Edit Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row">

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body text-center">

                    @if($book->cover_image_path)

                        <img
                            src="{{ Storage::disk('s3')->url($book->cover_image_path) }}"
                            class="img-fluid rounded shadow"
                            style="max-height: 450px;"
                        >

                    @else

                        <div class="p-5 bg-secondary text-white rounded">
                            No Cover
                        </div>

                    @endif

                    <h4 class="mt-3">
                        {{ $book->title }}
                    </h4>

                    <p class="text-muted">
                        {{ $book->author }}
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-8">

            <div class="card shadow">

                <div class="card-header">
                    <h3 class="mb-0">
                        ✏️ Edit Book
                    </h3>
                </div>

                <div class="card-body">

                    <a href="/books" class="btn btn-secondary mb-3">
                        ← Back
                    </a>

                    <form method="POST"
                          action="/books/{{ $book->id }}"
                          enctype="multipart/form-data">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">
                                Category
                            </label>

                            <select
                                name="category_id"
                                class="form-select">

                                @foreach($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                value="{{ $book->title }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Author
                            </label>

                            <input
                                type="text"
                                name="author"
                                value="{{ $book->author }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Publisher
                            </label>

                            <input
                                type="text"
                                name="publisher"
                                value="{{ $book->publisher }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Publication Year
                            </label>

                            <input
                                type="number"
                                name="publication_year"
                                value="{{ $book->publication_year }}"
                                class="form-control">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                rows="5"
                                class="form-control">{{ $book->description }}</textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Replace Cover Image
                            </label>

                            <input
                                type="file"
                                name="cover"
                                class="form-control">

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success">
                            Update Book
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>