<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Category;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request('search');
        $category = request('category');
        $year = request('year');

        $books = Book::when($search, function ($query) use ($search) {
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%");
        })
            ->when($category, function ($query) use ($category) {
                $query->where('category_id', $category);
            })
            ->when($year, function ($query) use ($year) {
                $query->where('publication_year', $year);
            })
            ->paginate(5)
            ->withQueryString();

        $categories = Category::all();

        return view('books.index', compact('books', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $path = null;

        if ($request->hasFile('cover')) {

            $path = Storage::disk('s3')->put(
                '2209020150/covers',
                $request->file('cover')
            );

        }

        Book::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'description' => $request->description,
            'cover_image_path' => $path,
        ]);

        return redirect('/books');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);

        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $path = $book->cover_image_path;

        if ($request->hasFile('cover')) {

            if ($book->cover_image_path) {

                Storage::disk('s3')->delete(
                    $book->cover_image_path
                );

            }

            $path = Storage::disk('s3')->put(
                '2209020150/covers',
                $request->file('cover')
            );
        }

        $book->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'description' => $request->description,
            'cover_image_path' => $path,
        ]);

        return redirect('/books');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover_image_path) {

            Storage::disk('s3')->delete(
                $book->cover_image_path
            );

        }

        $book->delete();

        return redirect('/books');
    }
}
