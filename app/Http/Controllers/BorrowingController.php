<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\FineSetting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    // ==================== USER FUNCTIONS ====================
    
    // Halaman katalog buku untuk user
    public function catalog(): View
    {
        $books = Book::with('category')
            ->withSum('activeBorrowings as total_dipinjam', 'jumlah')
            ->latest()
            ->get();

        $fineSetting = [
            'max_hari_pinjam'   => FineSetting::maxHariPinjam(),
            'max_buku_dipinjam' => FineSetting::maxBukuDipinjam(),
            'denda_per_hari'    => FineSetting::dendaPerHari(),
        ];

        return view('borrowings.catalog', compact('books', 'fineSetting'));
    }

    // Form peminjaman buku
    public function create(Book $book): View
    {
        $user = Auth::user();
        $activeBorrowings = $user->activeBorrowings()->count();
        $maxBorrowings    = FineSetting::maxBukuDipinjam();
        $maxHariPinjam    = FineSetting::maxHariPinjam();
        $dendaPerHari     = FineSetting::dendaPerHari();

        return view('borrowings.create', compact('book', 'activeBorrowings', 'maxBorrowings', 'maxHariPinjam', 'dendaPerHari'));
    }

    // Simpan peminjaman baru (user)
    public function store(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        // Cek apakah user sudah terdaftar sebagai member
        if (!$user->isMember()) {
            return redirect()->route('borrowings.catalog')
                ->with('error', 'Anda belum terdaftar sebagai anggota perpustakaan. Silakan hubungi admin untuk mendaftar.');
        }

        // Cek status member aktif
        if (!$user->member->isActive()) {
            return redirect()->route('borrowings.catalog')
                ->with('error', 'Status keanggotaan Anda tidak aktif. Silakan hubungi admin.');
        }

        // Cek batas peminjaman user
        $activeBorrowings = $user->activeBorrowings()->count();
        if ($activeBorrowings >= FineSetting::maxBukuDipinjam()) {
            $max = FineSetting::maxBukuDipinjam();
            return back()->with('error', "Anda sudah mencapai batas maksimal peminjaman ({$max} buku).");
        }

        // Cek stok tersedia
        $stokTersedia = $book->stokTersedia;
        if ($validated['jumlah'] > $stokTersedia) {
            return back()->with('error', "Stok tidak mencukupi. Tersedia: $stokTersedia buku.");
        }

        // Buat peminjaman baru dengan status pending
        $borrowing = new Borrowing();
        $borrowing->kode_peminjaman = $borrowing->generateKodePeminjaman();
        $borrowing->user_id = $user->id;
        $borrowing->book_id = $book->id;
        $borrowing->jumlah = $validated['jumlah'];
        $borrowing->tanggal_peminjaman   = now()->toDateString();
        $borrowing->tanggal_jatuh_tempo  = now()->addDays(FineSetting::maxHariPinjam())->toDateString();
        $borrowing->status               = 'pending';
        $borrowing->save();

        return redirect()->route('borrowings.index')
            ->with('success', 'Permintaan peminjaman berhasil dikirim. Menunggu persetujuan admin.');
    }

    // Daftar peminjaman user
    public function index(): View
    {
        $user = Auth::user();
        $borrowings = $user->borrowings()
            ->with(['book.category', 'approvedBy', 'returnedBy'])
            ->latest()
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    // ==================== ADMIN FUNCTIONS ====================

    // Daftar peminjaman borrowed (buku yang sedang dipinjam) - untuk admin
    public function borrowedBooks(): View
    {
        $borrowings = Borrowing::with(['user.member', 'book', 'approvedBy'])
            ->whereIn('status', ['approved', 'borrowed'])
            ->latest()
            ->get();

        return view('borrowings.admin.borrowed', compact('borrowings'));
    }
    
    // Daftar semua peminjaman (admin)
    public function adminIndex(): View
    {
        $borrowings = Borrowing::with(['user', 'book', 'approvedBy', 'returnedBy'])
            ->latest()
            ->get();

        $pending = $borrowings->where('status', 'pending')->count();
        $approved = $borrowings->where('status', 'approved')->count();
        $borrowed = $borrowings->where('status', 'borrowed')->count();

        return view('borrowings.admin.index', compact('borrowings', 'pending', 'approved', 'borrowed'));
    }

    // Setujui peminjaman (admin)
    public function approve(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses.');
        }

        // Cek stok tersedia
        $book = $borrowing->book;
        $stokTersedia = $book->stokTersedia;
        
        if ($borrowing->jumlah > $stokTersedia) {
            return back()->with('error', "Stok tidak mencukupi. Tersedia: $stokTersedia buku.");
        }

        DB::beginTransaction();
        try {
            $borrowing->status = 'approved';
            $borrowing->approved_by = Auth::id();
            $borrowing->approved_at = now();
            $borrowing->save();

            DB::commit();
            return back()->with('success', 'Peminjaman berhasil disetujui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui peminjaman: ' . $e->getMessage());
        }
    }

    // Tolak peminjaman (admin)
    public function reject(Request $request, Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses.');
        }

        $validated = $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $borrowing->status = 'rejected';
        $borrowing->catatan_admin = $validated['catatan_admin'] ?? null;
        $borrowing->approved_by = Auth::id();
        $borrowing->approved_at = now();
        $borrowing->save();

        return back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    // Ubah status menjadi borrowed (buku sudah diambil user)
    public function markAsBorrowed(Borrowing $borrowing): RedirectResponse
    {
        if ($borrowing->status !== 'approved') {
            return back()->with('error', 'Peminjaman ini belum disetujui atau sudah dipinjam.');
        }

        $borrowing->status = 'borrowed';
        $borrowing->save();

        return back()->with('success', 'Status berhasil diubah menjadi "Sedang Dipinjam".');
    }

    // Form pengembalian buku (admin)
    public function returnForm(Borrowing $borrowing): View
    {
        if (!in_array($borrowing->status, ['approved', 'borrowed'])) {
            abort(403, 'Peminjaman ini tidak dapat dikembalikan.');
        }

        // Hitung potensi denda
        $jatuhTempo    = Carbon::parse($borrowing->tanggal_jatuh_tempo);
        $gracePeriod   = FineSetting::gracePeriod();
        $dendaPerHari  = FineSetting::dendaPerHari();
        $dendaMaksimal = FineSetting::dendaMaksimal();
        $hariTerlambat = 0;
        $dendaPrediksi = 0;

        $efektifJT = $jatuhTempo->copy()->addDays($gracePeriod);
        if (now()->gt($efektifJT)) {
            $hariTerlambat = $efektifJT->diffInDays(now());
            $dendaPrediksi = $hariTerlambat * $dendaPerHari;
            if ($dendaMaksimal > 0) {
                $dendaPrediksi = min($dendaPrediksi, $dendaMaksimal);
            }
        }

        return view('borrowings.admin.return', compact('borrowing', 'hariTerlambat', 'dendaPrediksi', 'dendaPerHari', 'gracePeriod'));
    }

    // Proses pengembalian buku (admin)
    public function returnBook(Request $request, Borrowing $borrowing): RedirectResponse
    {
        if (!in_array($borrowing->status, ['approved', 'borrowed'])) {
            return back()->with('error', 'Peminjaman ini tidak dapat dikembalikan.');
        }

        $validated = $request->validate([
            'tanggal_pengembalian' => 'required|date',
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $borrowing->status = 'returned';
            $borrowing->tanggal_pengembalian = $validated['tanggal_pengembalian'];
            $borrowing->catatan_admin = $validated['catatan_admin'] ?? null;
            $borrowing->returned_by = Auth::id();
            $borrowing->returned_at = now();
            
            // Hitung denda
            $borrowing->hitungDenda();
            $borrowing->save();

            DB::commit();

            if ($borrowing->denda > 0) {
                return redirect()->route('admin.borrowings.index')
                    ->with('warning', "Buku berhasil dikembalikan. Terlambat {$borrowing->hari_terlambat} hari. Denda: Rp " . number_format($borrowing->denda, 0, ',', '.'));
            }

            return redirect()->route('admin.borrowings.index')
                ->with('success', 'Buku berhasil dikembalikan tepat waktu.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    // Hapus peminjaman (admin)
    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        // Hanya bisa hapus jika pending atau rejected
        if (!in_array($borrowing->status, ['pending', 'rejected'])) {
            return back()->with('error', 'Hanya peminjaman dengan status pending atau ditolak yang dapat dihapus.');
        }

        $borrowing->delete();

        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
