<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;
use App\Models\Borrowing;
use Carbon\Carbon;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Seeder ini untuk testing saja. Tidak wajib dijalankan.
     * Cara pakai: php artisan db:seed --class=BorrowingSeeder
     */
    public function run(): void
    {
        // Pastikan ada user dan buku
        $users = User::where('role', 'user')->get();
        $books = Book::all();
        $admin = User::where('role', 'admin')->first();

        if ($users->isEmpty() || $books->isEmpty() || !$admin) {
            $this->command->error('Tidak ada user atau buku. Jalankan seeder User dan Book terlebih dahulu.');
            return;
        }

        $this->command->info('Membuat data peminjaman sample...');

        foreach ($users->take(3) as $index => $user) {
            // Peminjaman 1: Pending (menunggu persetujuan)
            if ($books->count() > 0) {
                $borrowing = new Borrowing();
                $borrowing->kode_peminjaman = $borrowing->generateKodePeminjaman();
                $borrowing->user_id = $user->id;
                $borrowing->book_id = $books->random()->id;
                $borrowing->jumlah = 1;
                $borrowing->tanggal_peminjaman = now()->toDateString();
                $borrowing->tanggal_jatuh_tempo = now()->addDays(7)->toDateString();
                $borrowing->status = 'pending';
                $borrowing->save();

                $this->command->info("✓ Created pending borrowing: {$borrowing->kode_peminjaman}");
            }

            // Peminjaman 2: Approved (disetujui, siap diambil)
            if ($books->count() > 1) {
                $borrowing = new Borrowing();
                $borrowing->kode_peminjaman = $borrowing->generateKodePeminjaman();
                $borrowing->user_id = $user->id;
                $borrowing->book_id = $books->random()->id;
                $borrowing->jumlah = 1;
                $borrowing->tanggal_peminjaman = now()->subDays(1)->toDateString();
                $borrowing->tanggal_jatuh_tempo = now()->addDays(6)->toDateString();
                $borrowing->status = 'approved';
                $borrowing->approved_by = $admin->id;
                $borrowing->approved_at = now()->subDays(1);
                $borrowing->save();

                $this->command->info("✓ Created approved borrowing: {$borrowing->kode_peminjaman}");
            }

            // Peminjaman 3: Borrowed (sedang dipinjam)
            if ($books->count() > 2) {
                $borrowing = new Borrowing();
                $borrowing->kode_peminjaman = $borrowing->generateKodePeminjaman();
                $borrowing->user_id = $user->id;
                $borrowing->book_id = $books->random()->id;
                $borrowing->jumlah = 2;
                $borrowing->tanggal_peminjaman = now()->subDays(3)->toDateString();
                $borrowing->tanggal_jatuh_tempo = now()->addDays(4)->toDateString();
                $borrowing->status = 'borrowed';
                $borrowing->approved_by = $admin->id;
                $borrowing->approved_at = now()->subDays(3);
                $borrowing->save();

                $this->command->info("✓ Created borrowed borrowing: {$borrowing->kode_peminjaman}");
            }

            // Peminjaman 4: Returned tepat waktu (sudah dikembalikan)
            if ($books->count() > 3) {
                $borrowing = new Borrowing();
                $borrowing->kode_peminjaman = $borrowing->generateKodePeminjaman();
                $borrowing->user_id = $user->id;
                $borrowing->book_id = $books->random()->id;
                $borrowing->jumlah = 1;
                $borrowing->tanggal_peminjaman = now()->subDays(10)->toDateString();
                $borrowing->tanggal_jatuh_tempo = now()->subDays(3)->toDateString();
                $borrowing->tanggal_pengembalian = now()->subDays(4)->toDateString(); // Tepat waktu
                $borrowing->status = 'returned';
                $borrowing->approved_by = $admin->id;
                $borrowing->approved_at = now()->subDays(10);
                $borrowing->returned_by = $admin->id;
                $borrowing->returned_at = now()->subDays(4);
                $borrowing->hari_terlambat = 0;
                $borrowing->denda = 0;
                $borrowing->catatan_admin = 'Buku dikembalikan dalam kondisi baik.';
                $borrowing->save();

                $this->command->info("✓ Created returned borrowing (no fine): {$borrowing->kode_peminjaman}");
            }

            // Peminjaman 5: Returned terlambat (dengan denda)
            if ($books->count() > 4) {
                $borrowing = new Borrowing();
                $borrowing->kode_peminjaman = $borrowing->generateKodePeminjaman();
                $borrowing->user_id = $user->id;
                $borrowing->book_id = $books->random()->id;
                $borrowing->jumlah = 1;
                $borrowing->tanggal_peminjaman = now()->subDays(15)->toDateString();
                $borrowing->tanggal_jatuh_tempo = now()->subDays(8)->toDateString();
                $borrowing->tanggal_pengembalian = now()->subDays(5)->toDateString(); // Terlambat 3 hari
                $borrowing->status = 'returned';
                $borrowing->approved_by = $admin->id;
                $borrowing->approved_at = now()->subDays(15);
                $borrowing->returned_by = $admin->id;
                $borrowing->returned_at = now()->subDays(5);
                $borrowing->hari_terlambat = 3;
                $borrowing->denda = 3000; // 3 hari × Rp 1000
                $borrowing->catatan_admin = 'Terlambat 3 hari. Denda Rp 3.000 telah dibayar.';
                $borrowing->save();

                $this->command->info("✓ Created returned borrowing (with fine): {$borrowing->kode_peminjaman}");
            }

            // Peminjaman 6: Rejected (ditolak)
            if ($books->count() > 5) {
                $borrowing = new Borrowing();
                $borrowing->kode_peminjaman = $borrowing->generateKodePeminjaman();
                $borrowing->user_id = $user->id;
                $borrowing->book_id = $books->random()->id;
                $borrowing->jumlah = 5; // Jumlah berlebihan
                $borrowing->tanggal_peminjaman = now()->subDays(1)->toDateString();
                $borrowing->tanggal_jatuh_tempo = now()->addDays(6)->toDateString();
                $borrowing->status = 'rejected';
                $borrowing->approved_by = $admin->id;
                $borrowing->approved_at = now()->subDays(1);
                $borrowing->catatan_admin = 'Jumlah peminjaman melebihi stok yang tersedia.';
                $borrowing->save();

                $this->command->info("✓ Created rejected borrowing: {$borrowing->kode_peminjaman}");
            }
        }

        $totalBorrowings = Borrowing::count();
        $this->command->info("✅ Selesai! Total {$totalBorrowings} peminjaman sample berhasil dibuat.");
        $this->command->info('');
        $this->command->info('Status breakdown:');
        $this->command->info('- Pending: ' . Borrowing::where('status', 'pending')->count());
        $this->command->info('- Approved: ' . Borrowing::where('status', 'approved')->count());
        $this->command->info('- Borrowed: ' . Borrowing::where('status', 'borrowed')->count());
        $this->command->info('- Returned: ' . Borrowing::where('status', 'returned')->count());
        $this->command->info('- Rejected: ' . Borrowing::where('status', 'rejected')->count());
    }
}
