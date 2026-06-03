<!DOCTYPE html>
<html>

<head>
    <title>Create Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow">

            <div class="card-header">
                <h3 class="mb-0">📚 Create New Book</h3>
            </div>

            <div class="card-body">

                <a href="/books" class="btn btn-secondary mb-3">
                    ← Back
                </a>

                <form method="POST" action="/books" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select name="category_id" class="form-select">

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Title</label>

                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Author</label>

                        <input type="text" name="author" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Publisher</label>

                        <input type="text" name="publisher" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Publication Year</label>

                        <input type="number" name="publication_year" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>

                        <textarea name="description" rows="4" class="form-control"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Cover Image</label>

                        <input type="file" name="cover" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Save Book
                    </button>

                </form>

            </div>

        </div>

    </div>

</body>

</html>