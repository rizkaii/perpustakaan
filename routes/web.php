<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\FineSettingController;

// ── Root redirect ──────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ── Auth (guest only) ──────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── User (role: user) ──────────────────────────────────────────────────
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // Katalog Buku & Peminjaman
    Route::get('/catalog', [BorrowingController::class, 'catalog'])->name('borrowings.catalog');
    Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('/borrowings/create/{book}', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('/borrowings/store/{book}', [BorrowingController::class, 'store'])->name('borrowings.store');
});

// ── Admin (role: admin) ────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('books',      BookController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('members',    MemberController::class);
    
    // Manajemen Peminjaman (Admin)
    Route::prefix('admin/borrowings')->name('admin.borrowings.')->group(function () {
        Route::get('/', [BorrowingController::class, 'adminIndex'])->name('index');
        Route::get('/borrowed', [BorrowingController::class, 'borrowedBooks'])->name('borrowed');
        Route::post('/{borrowing}/approve', [BorrowingController::class, 'approve'])->name('approve');
        Route::post('/{borrowing}/reject', [BorrowingController::class, 'reject'])->name('reject');
        Route::post('/{borrowing}/mark-borrowed', [BorrowingController::class, 'markAsBorrowed'])->name('markAsBorrowed');
        Route::get('/{borrowing}/return', [BorrowingController::class, 'returnForm'])->name('return.form');
        Route::post('/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('return.process');
        Route::delete('/{borrowing}', [BorrowingController::class, 'destroy'])->name('destroy');
    });

    // Pengaturan Denda
    Route::get('/admin/fine-settings', [FineSettingController::class, 'index'])->name('admin.fine_settings.index');
    Route::post('/admin/fine-settings', [FineSettingController::class, 'update'])->name('admin.fine_settings.update');
});
