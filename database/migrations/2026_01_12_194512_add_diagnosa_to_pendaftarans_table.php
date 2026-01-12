<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            // Kita cek dulu, kalau belum ada baru kita tambah
            if (!Schema::hasColumn('pendaftarans', 'nomor_antrean')) {
                $table->string('nomor_antrean')->nullable()->after('id');
            }
            if (!Schema::hasColumn('pendaftarans', 'diagnosa')) {
                $table->text('diagnosa')->nullable()->after('keluhan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            $table->dropColumn(['nomor_antrean', 'diagnosa']);
        });
    }
};