<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambah kolom.
     */
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            // Ini yang kamu maksud, kita tambahkan kolom satuan setelah stok
            $table->string('satuan')->nullable()->after('stok');
        });
    }

    /**
     * Batalkan migrasi (rollback) jika diperlukan.
     */
    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            $table->dropColumn('satuan');
        });
    }
};