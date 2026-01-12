<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Obat;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    /**
     * Tampilan Dashboard Admin
     */
    public function index()
    {
        $pendaftarans = Pendaftaran::with('user')->orderBy('created_at', 'desc')->get();
        $stokKritis = Obat::where('stok', '<', 10)->get();
        
        // Data untuk Grafik Tren 7 Hari
        $grafikAntrean = Pendaftaran::select(
            DB::raw('DATE(created_at) as tanggal'),
            DB::raw('count(*) as total')
        )
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'asc')
        ->take(7)
        ->get();

        return view('admin.dashboard', compact('pendaftarans', 'stokKritis', 'grafikAntrean'));
    }

    /**
     * Manajemen Pasien
     */
    public function pasien(Request $request)
{
    // 1. Ambil kata kunci dari input pencarian (jika ada)
    $keyword = $request->input('search');

    // 2. Query data user yang bukan admin
    $query = User::where('role', '!=', 'admin');

    // 3. JIKA ada kata kunci, filter berdasarkan nama atau email
    if ($keyword) {
        $query->where(function($q) use ($keyword) {
            $q->where('name', 'LIKE', "%{$keyword}%")
              ->orWhere('email', 'LIKE', "%{$keyword}%");
        });
    }

    // 4. Ambil datanya
    $pasiens = $query->get();
    
    // Jangan lupa variabel obats agar tidak error undefined seperti tadi
    $obats = Obat::all(); 

    return view('admin.pasien', compact('pasiens', 'obats'));
}

   public function updatePendaftaran(Request $request, $id)
{
    $request->validate([
        'diagnosa' => 'required',
        'resep' => 'required',
        'status' => 'required'
    ]);

    $pendaftaran = \App\Models\Pendaftaran::findOrFail($id);
    $pendaftaran->update([
        'diagnosa' => $request->diagnosa,
        'resep' => $request->resep,
        'status' => $request->status, // Ubah ke 'Selesai' jika sudah diperiksa
    ]);

    return redirect()->back()->with('success', 'Diagnosa berhasil disimpan!');
}

    /**
     * Manajemen Obat (CRUD)
     */
    public function obat()
    {
        $obats = Obat::all();
        return view('admin.obat', compact('obats'));
    }

   public function storeObat(Request $request)
{
    $request->validate([
        'nama_obat' => 'required',
        'stok' => 'required|numeric',
        'satuan' => 'required', // Contoh: strip, botol, tablet
    ]);

    Obat::create([
        'nama_obat' => $request->nama_obat,
        'stok' => $request->stok,
        'satuan' => $request->satuan,
        'kategori' => $request->kategori,
    ]);

    return redirect()->back()->with('success', 'Obat berhasil ditambah!');
}

    public function updateObat(Request $request, $id)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'stok' => 'required|integer',
            'satuan' => 'nullable|string',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update($request->all());
        return redirect()->back()->with('success', 'Data obat berhasil diupdate!');
    }

    public function deleteObat($id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();
        return redirect()->back()->with('success', 'Obat berhasil dihapus!');
    }
}