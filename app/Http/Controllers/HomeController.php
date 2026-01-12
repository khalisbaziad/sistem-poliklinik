<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        // Riwayat pendaftaran mahasiswa yang login
        $riwayats = Pendaftaran::where('user_id', Auth::id())->latest()->get();
        
        // Info antrean hari ini
        $totalAntrian = Pendaftaran::whereDate('created_at', today())
                        ->whereIn('status', ['menunggu', 'antri'])->count();

        return view('home', compact('riwayats', 'totalAntrian'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'poli' => 'required',
            'keluhan' => 'required|min:5',
        ]);

        Pendaftaran::create([
            'user_id' => Auth::id(),
            'poli' => $request->poli,
            'keluhan' => $request->keluhan,
            'status' => 'menunggu',
        ]);

        return redirect()->back()->with('success', 'Pendaftaran berhasil! Silakan tunggu konfirmasi admin.');
    }
}