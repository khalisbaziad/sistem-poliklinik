<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obats';
    protected $fillable = [
    'nama_obat',
    'jenis_obat',
    'satuan', // Pastikan ini ada
    'stok',
    'kategori'
];
}