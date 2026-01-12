<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;

class MahasiswaController extends Controller
{
    // app/Http/Controllers/MahasiswaController.php

public function index()
{
    $user = auth()->user();
    
    // Ambil pendaftaran yang statusnya belum 'Selesai' (Antrean Aktif)
    $pendaftaranAktif = \App\Models\Pendaftaran::where('user_id', $user->id)
                        ->whereIn('status', ['Menunggu', 'Proses'])
                        ->latest()
                        ->first();

    // Ambil semua riwayat yang sudah selesai untuk melihat Diagnosa & Resep
    $riwayatBerobat = \App\Models\Pendaftaran::where('user_id', $user->id)
                      ->where('status', 'Selesai')
                      ->orderBy('created_at', 'desc')
                      ->get();

    return view('mahasiswa.dashboard', compact('pendaftaranAktif', 'riwayatBerobat'));
}
    public function create()
{
    return view('mahasiswa.daftar'); // Pastikan Anda membuat file ini
}

public function store(Request $request)
{
    $request->validate([
        'keluhan' => 'required|string|min:5',
    ]);

    // Simpan ke tabel pendaftaran (sesuaikan dengan nama model/tabel Anda)
    \App\Models\Pendaftaran::create([
        'user_id' => auth()->id(),
        'keluhan' => $request->keluhan,
        'status' => 'menunggu',
        'tanggal' => now(),
    ]);
return redirect()->route('mahasiswa.dashboard')->with('success', 'Pendaftaran kamu berhasil dikirim! Silahkan tunggu antrean.');
}
}