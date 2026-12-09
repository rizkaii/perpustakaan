<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
            'isbn'         => [
                'required',
                'string',
                'max:20',
                Rule::unique('books', 'isbn')->whereNull('deleted_at'),
            ],
            'stok'         => 'required|integer|min:0',
            'cover_url'    => 'nullable|url|max:500',
            'cover_file'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle cover upload directly into public/images/covers
        if ($request->hasFile('cover_file') && $request->file('cover_file')->isValid()) {
            $validated['cover_upload'] = $this->storeCoverFile($request->file('cover_file'));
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
            'isbn'         => [
                'required',
                'string',
                'max:20',
                Rule::unique('books', 'isbn')->ignore($book->id)->whereNull('deleted_at'),
            ],
            'stok'         => 'required|integer|min:0',
            'cover_url'    => 'nullable|url|max:500',
            'cover_file'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Handle cover upload directly into public/images/covers
        if ($request->hasFile('cover_file') && $request->file('cover_file')->isValid()) {
            $this->deleteCoverFile($book->cover_upload);
            $validated['cover_upload'] = $this->storeCoverFile($request->file('cover_file'));
            $validated['cover_type']   = 'upload';
            $validated['cover_url']    = null;
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteCoverFile($book->cover_upload);
            $validated['cover_upload'] = null;
            $validated['cover_url']    = null;
            $validated['cover_type']   = 'url';
        } elseif (!empty($validated['cover_url'])) {
            $this->deleteCoverFile($book->cover_upload);
            $validated['cover_upload'] = null;
            $validated['cover_type']   = 'url';
        }

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        // Blokir hapus jika buku masih sedang dipinjam atau ada pengajuan pending
        $hasOngoingBorrowings = $book->borrowings()
            ->whereIn('status', ['pending', 'approved', 'borrowed'])
            ->exists();

        if ($hasOngoingBorrowings) {
            return back()->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam atau memiliki pengajuan pending.');
        }

        // Jika ada riwayat peminjaman selesai/ditolak, soft-delete agar riwayat tetap aman tanpa error FK
        if ($book->borrowings()->exists()) {
            $book->delete();
        } else {
            $this->deleteCoverFile($book->cover_upload);
            $book->forceDelete();
        }

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    /**
     * Save uploaded cover directly into public/images/covers so it serves without symlink issues.
     */
    private function storeCoverFile(UploadedFile $file): string
    {
        $directory = public_path('images/covers');
        File::ensureDirectoryExists($directory);

        $extension = $file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg';
        $filename = Str::random(40) . '.' . strtolower($extension);
        $file->move($directory, $filename);

        return 'images/covers/' . $filename;
    }

    /**
     * Delete cover file from public/images or legacy storage/app/public if present.
     */
    private function deleteCoverFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (File::exists(public_path($normalized))) {
            File::delete(public_path($normalized));
        }

        if (File::exists(public_path('images/' . $normalized))) {
            File::delete(public_path('images/' . $normalized));
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
