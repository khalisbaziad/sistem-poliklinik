<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    
    public function create()
    {
        return view('mahasiswa.daftar_berobat');
    }

  public function store(Request $request)
{
    $request->validate([
        'keluhan' => 'required|string|min:5',
    ]);

    // 1. Logika Ambil Nomor Antrian Terakhir hari ini
    $hariIni = \Carbon\Carbon::today();
    $antrianTerakhir = \App\Models\Pendaftaran::whereDate('created_at', $hariIni)
                        ->max('no_antrian'); // Mengambil angka tertinggi

    $noAntrianBaru = $antrianTerakhir ? $antrianTerakhir + 1 : 1;

    try {
        // 2. Simpan Data dengan no_antrian
        \App\Models\Pendaftaran::create([
            'user_id'    => auth()->id(),
            'keluhan'    => $request->keluhan,
            'no_antrian' => $noAntrianBaru, // SEKARANG SUDAH TERISI
            'status'     => 'menunggu',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil! Nomor antrian Anda: ' . $noAntrianBaru);

    } catch (\Exception $e) {
        return back()->with('error', 'Gagal mendaftar: ' . $e->getMessage());
    }
}
}