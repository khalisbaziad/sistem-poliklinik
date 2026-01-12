<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar data bisa disimpan ke database
  protected $fillable = [
    'user_id', 
    'keluhan', 
    'no_antrian', // Tambahkan ini
    'status', 
    'diagnosa', 
    'resep'
];
    // Relasi ke User (Mahasiswa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}