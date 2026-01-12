<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index()
    {
        $antrianMasuk = Pendaftaran::with('user')->where('status', 'antri')->get();
        return view('admin.dashboard', compact('antrianMasuk'));
    }

    public function periksa($id)
    {
        // Mengambil data pendaftaran berdasarkan ID beserta data user-nya
        $pendaftaran = Pendaftaran::with('user')->findOrFail($id);
        
        // Update status menjadi 'periksa' agar mahasiswa tahu dokter sedang memproses
        $pendaftaran->update(['status' => 'periksa']);

        return view('admin.periksa', compact('pendaftaran'));
    }

    public function simpanPeriksa(Request $request, $id)
    {
        $request->validate([
            'diagnosa' => 'required|string|min:5',
            'resep' => 'required|string|min:5',
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        
        // Simpan hasil diagnosa dan resep, ubah status jadi selesai
        $pendaftaran->update([
            'diagnosa' => $request->diagnosa,
            'resep' => $request->resep,
            'status' => 'selesai'
        ]);

        return redirect()->route('home')->with('success', 'Pasien telah berhasil diperiksa!');
    }
}