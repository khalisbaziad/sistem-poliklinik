<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rekam_medis', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekam_medis');
    Schema::create('rekam_medis', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained(); // Menghubungkan ke user yang login
    $table->date('tanggal');
    $table->string('keluhan');
    $table->string('diagnosa');
    $table->string('dokter');
    $table->timestamps();
});
    }
    
    
};
