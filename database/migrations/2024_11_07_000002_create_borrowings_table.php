<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman')->unique(); // BP-20241107-001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('book_id')->constrained('books')->onDelete('restrict');
            $table->integer('jumlah')->default(1); // Jumlah buku yang dipinjam
            $table->date('tanggal_peminjaman');
            $table->date('tanggal_jatuh_tempo'); // 7 hari dari peminjaman
            $table->date('tanggal_pengembalian')->nullable();
            $table->enum('status', ['pending', 'approved', 'borrowed', 'returned', 'rejected'])->default('pending');
            // pending: menunggu persetujuan admin
            // approved: disetujui, siap diambil
            // borrowed: sedang dipinjam
            // returned: sudah dikembalikan
            // rejected: ditolak admin
            $table->integer('hari_terlambat')->default(0);
            $table->decimal('denda', 10, 2)->default(0); // Denda per hari: Rp 1000
            $table->text('catatan_admin')->nullable(); // Catatan dari admin
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('returned_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
