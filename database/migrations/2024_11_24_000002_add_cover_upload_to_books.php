<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            // cover column may already exist; only add if missing
            if (!Schema::hasColumn('books', 'cover_upload')) {
                $table->string('cover_upload')->nullable()->after('cover_url');
            }
            if (!Schema::hasColumn('books', 'cover_type')) {
                // 'url' or 'upload'
                $table->string('cover_type')->default('url')->after('cover_upload');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['cover_upload', 'cover_type']);
        });
    }
};
