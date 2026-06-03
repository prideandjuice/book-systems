<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Search by title or author
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('author', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by publication year
        if ($request->filled('publication_year')) {
            $query->where('publication_year', $request->publication_year);
        }

        $books = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        // Get distinct years for filter dropdown
        $years = Book::selectRaw('DISTINCT publication_year')
                     ->orderBy('publication_year', 'desc')
                     ->pluck('publication_year');

        return view('books.index', compact('books', 'categories', 'years'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'publisher'        => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1000|max:' . date('Y'),
            'description'      => 'nullable|string',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $coverPath = null;

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $coverPath = Storage::disk('s3')->putFileAs('covers', $file, $filename);
        }

        Book::create([
            'category_id'      => $validated['category_id'],
            'title'            => $validated['title'],
            'author'           => $validated['author'],
            'publisher'        => $validated['publisher'],
            'publication_year' => $validated['publication_year'],
            'description'      => $validated['description'] ?? null,
            'cover_image_path' => $coverPath,
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id'      => 'required|exists:categories,id',
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'publisher'        => 'required|string|max:255',
            'publication_year' => 'required|integer|min:1000|max:' . date('Y'),
            'description'      => 'nullable|string',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $coverPath = $book->cover_image_path;

        if ($request->hasFile('cover_image')) {
            // Hapus file lama dari S3 jika ada
            if ($book->cover_image_path) {
                Storage::disk('s3')->delete($book->cover_image_path);
            }

            $file = $request->file('cover_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $coverPath = Storage::disk('s3')->putFileAs('covers', $file, $filename);
        }

        $book->update([
            'category_id'      => $validated['category_id'],
            'title'            => $validated['title'],
            'author'           => $validated['author'],
            'publisher'        => $validated['publisher'],
            'publication_year' => $validated['publication_year'],
            'description'      => $validated['description'] ?? null,
            'cover_image_path' => $coverPath,
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        // Hapus file cover dari S3 jika ada
        if ($book->cover_image_path) {
            Storage::disk('s3')->delete($book->cover_image_path);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}
