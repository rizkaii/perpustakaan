<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        if ($user) {
            $user->loadMissing('member');
            $activeCount = $user->activeBorrowings()->count();
            $pendingCount = $user->borrowings()->where('status', 'pending')->count();
        } else {
            $activeCount = 0;
            $pendingCount = 0;
        }

        $books = Book::with('category')
            ->withSum('activeBorrowings as total_dipinjam', 'jumlah')
            ->latest()
            ->take(12)
            ->get();

        $categories = Category::withCount('books')
            ->orderBy('nama_kategori')
            ->get();

        $totalBooks = Book::count();

        return view('home', compact('books', 'categories', 'totalBooks', 'activeCount', 'pendingCount'));
    }
}
