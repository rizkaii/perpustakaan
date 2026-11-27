<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index(): View
    {
        $books = Book::with('category')
            ->withSum('activeBorrowings as total_dipinjam', 'jumlah')
            ->latest()
            ->get();
        return view('books.index', compact('books'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'pengarang'    => 'required|string|max:150',
            'penerbit'     => 'required|string|max:150',
            'tahun_terbit' => 'required|digits:4|integer|min:1000|max:' . date('Y'),
            'category_id'  => 'required|exists:categories,id',
            'isbn'         => 'required|string|max:20|unique:books,isbn',
            'stok'         => 'required|integer|min:0',
            'cover_url'    => 'nullable|url|max:500',
            'cover_file'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle cover upload
        if ($request->hasFile('cover_file') && $request->file('cover_file')->isValid()) {
            $path = $request->file('cover_file')->store('covers', 'public');
            $validated['cover_upload'] = $path;
            $validated['cover_type']   = 'upload';
            unset($validated['cover_url']);
        } elseif (!empty($validated['cover_url'])) {
            $validated['cover_type'] = 'url';
        }

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book): View
    {
        $book->load('category');
        return view('books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        $categories = Category::orderBy('nama_kategori')->get();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'judul'        => 'required|string|max:255',
            'pengarang'    => 'required|string|max:150',
            'penerbit'     => 'required|string|max:150',
            'tahun_terbit' => 'required|digits:4|integer|min:1000|max:' . date('Y'),
            'category_id'  => 'required|exists:categories,id',
            'isbn'         => 'required|string|max:20|unique:books,isbn,' . $book->id,
            'stok'         => 'required|integer|min:0',
            'cover_url'    => 'nullable|url|max:500',
            'cover_file'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle cover upload
        if ($request->hasFile('cover_file') && $request->file('cover_file')->isValid()) {
            // Delete old uploaded cover
            if ($book->cover_upload) {
                Storage::disk('public')->delete($book->cover_upload);
            }
            $path = $request->file('cover_file')->store('covers', 'public');
            $validated['cover_upload'] = $path;
            $validated['cover_type']   = 'upload';
            $validated['cover_url']    = null;
        } elseif ($request->boolean('remove_cover')) {
            if ($book->cover_upload) {
                Storage::disk('public')->delete($book->cover_upload);
            }
            $validated['cover_upload'] = null;
            $validated['cover_url']    = null;
            $validated['cover_type']   = 'url';
        } elseif (!empty($validated['cover_url'])) {
            if ($book->cover_upload) {
                Storage::disk('public')->delete($book->cover_upload);
            }
            $validated['cover_upload'] = null;
            $validated['cover_type']   = 'url';
        }

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        // Cek apakah buku sedang dipinjam
        $activeBorrowings = $book->activeBorrowings()->count();
        if ($activeBorrowings > 0) {
            return back()->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam.');
        }

        // Delete uploaded cover file if exists
        if ($book->cover_upload) {
            Storage::disk('public')->delete($book->cover_upload);
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
