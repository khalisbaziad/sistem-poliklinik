<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    // Menampilkan semua pasien yang sedang menunggu
    public function index()
    {
        $pasiens = Pendaftaran::with('user')->where('status', 'menunggu')->get();
        return view('dokter.daftar_pasien', compact('pasiens'));
    }

    // Mengubah status menjadi diperiksa/selesai
    public function periksa(Request $request, $id)
{
    $request->validate([
        'diagnosa' => 'required',
        'resep' => 'required'
    ]);

    $pendaftaran = Pendaftaran::findOrFail($id);
    $pendaftaran->update([
        'diagnosa' => $request->diagnosa,
        'resep' => $request->resep,
        'status' => 'selesai'
    ]);

    return back()->with('success', 'Pemeriksaan ' . $pendaftaran->user->name . ' berhasil disimpan!');
}
}
