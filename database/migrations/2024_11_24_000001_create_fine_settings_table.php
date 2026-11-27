<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fine_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('value');
            $table->string('label');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Seed default values
        DB::table('fine_settings')->insert([
            [
                'key'         => 'denda_per_hari',
                'value'       => '1000',
                'label'       => 'Denda per Hari',
                'description' => 'Jumlah denda dalam Rupiah per hari keterlambatan',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'key'         => 'max_hari_pinjam',
                'value'       => '7',
                'label'       => 'Maksimal Hari Pinjam',
                'description' => 'Jumlah hari maksimal peminjaman buku',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'key'         => 'max_buku_dipinjam',
                'value'       => '3',
                'label'       => 'Maksimal Buku Dipinjam',
                'description' => 'Jumlah buku maksimal yang bisa dipinjam sekaligus',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'key'         => 'denda_maksimal',
                'value'       => '0',
                'label'       => 'Denda Maksimal',
                'description' => 'Batas maksimal denda (0 = tidak ada batas)',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'key'         => 'grace_period',
                'value'       => '0',
                'label'       => 'Grace Period (Hari)',
                'description' => 'Toleransi hari keterlambatan sebelum dikenakan denda',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('fine_settings');
    }
};
