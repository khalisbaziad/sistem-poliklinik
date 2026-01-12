<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MahasiswaController;

// Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// Autentikasi (Login, Register, Logout)
Auth::routes();

// Group Middleware untuk Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard & Pasien
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/pasien', [AdminController::class, 'pasien'])->name('pasien');
    Route::post('/pendaftaran/{id}/update', [AdminController::class, 'updatePendaftaran'])->name('pendaftaran.update');

    // CRUD OBAT (Lengkap dengan Store, Update, Delete)
    Route::get('/obat', [AdminController::class, 'obat'])->name('obat');
    Route::post('/obat/store', [AdminController::class, 'storeObat'])->name('obat.store');
    Route::put('/obat/{id}/update', [AdminController::class, 'updateObat'])->name('obat.update');
    Route::delete('/obat/{id}/delete', [AdminController::class, 'deleteObat'])->name('obat.delete');
});

// Group Middleware untuk Mahasiswa
Route::middleware(['auth'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');
    Route::get('/daftar', [MahasiswaController::class, 'create'])->name('daftar');
    Route::post('/daftar/simpan', [MahasiswaController::class, 'store'])->name('daftar.simpan');
});

// Redirect Home
Route::get('/home', function () {
    $role = Auth::user()->role;
    if (Auth::user()->role == 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('mahasiswa.dashboard');
});