@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    {{-- ALERT UNTUK PESAN SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
    @endif

    {{-- ALERT UNTUK ERROR DATABASE ATAU VALIDASI --}}
    @if(session('error') || $errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <strong>Maaf, terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @if(session('error')) <li>{{ session('error') }}</li> @endif
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    </div>
<div class="container-fluid py-4">
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 animate__animated animate__fadeInDown" role="alert" style="border-radius: 15px;">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div>
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div>
                    {{ session('error') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Kode Hero Section Anda --}}
    ...
<style>
    .hero-card {
        background: linear-gradient(135deg, #004dc0 0%, #00d2ff 100%);
        border-radius: 35px;
        padding: 50px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    .hero-img { position: absolute; right: 30px; bottom: -20px; height: 110%; filter: drop-shadow(-20px 0 30px rgba(0,0,0,0.1)); }
    
    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: 0.3s;
    }
    .glass-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,77,192,0.1); }
</style>

<div class="container-fluid py-4">
    <div class="hero-card shadow-lg mb-5 animate__animated animate__fadeIn">
        <img src="https://cdni.iconscout.com/illustration/premium/thumb/online-medical-consultation-illustration-download-in-svg-png-gif-file-formats--telemedicine-telehealth-health-services-pack-healthcare-illustrations-5049977.png" class="hero-img d-none d-lg-block">
        <div class="row position-relative" style="z-index: 2;">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-20 rounded-pill px-3 py-2 mb-3 fw-bold text-white">Smart Medical Ecosystem</span>
                <h1 class="display-4 fw-bold mb-3">Halo, {{ explode(' ', Auth::user()->name)[0] }}!</h1>
                <p class="fs-5 opacity-75 mb-4">Akses layanan kesehatan mahasiswa PNL dengan teknologi digital terbaru. Cepat, tepat, dan aman.</p>
                
                {{-- FIX: Menggunakan rute pendaftaran.create yang sudah kita buat --}}
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold text-primary shadow">
                    Daftar Berobat Sekarang <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="glass-card p-4 shadow-sm text-center h-100">
                <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-file-earmark-medical-fill fs-1 text-primary"></i>
                </div>
                <h5 class="fw-bold mb-1">Rekam Medis</h5>
                <p class="text-muted small">{{ $riwayatPemeriksaan->count() }} Data Tersimpan</p>
                <a href="{{ route('rekam-medis') }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">Lihat Detail</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 shadow-sm text-center h-100">
                <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-people-fill fs-1 text-warning"></i>
                </div>
                <h5 class="fw-bold mb-1">Antrian Hari Ini</h5>
                <p class="text-muted small">{{ $totalAntrian }} Pasien Menunggu</p>
                <button class="btn btn-outline-warning btn-sm rounded-pill px-4">Estimasi: {{ $estimasiTunggu }} Menit</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 shadow-sm text-center h-100">
                <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                    <i class="bi bi-capsule-fill fs-1 text-success"></i>
                </div>
                <h5 class="fw-bold mb-1">Resep Obat</h5>
                <p class="text-muted small">Cek resep dari dokter</p>
                <a href="{{ route('resep-obat') }}" class="btn btn-outline-success btn-sm rounded-pill px-4">Cek Resep</a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 animate__animated animate__fadeInUp" style="border-radius: 30px;">
        <h5 class="fw-bold mb-4"><i class="bi bi-clock-history me-2"></i>Aktivitas Kunjungan Terakhir</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0 p-3">Tanggal</th>
                        <th class="border-0 p-3">Keluhan</th>
                        <th class="border-0 p-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatPemeriksaan as $riwayat)
                    <tr>
                        <td class="p-3">{{ $riwayat->created_at->format('d M Y') }}</td>
                        <td class="p-3">{{ $riwayat->keluhan }}</td>
                        <td class="p-3 text-center">
                            @if($riwayat->status == 'selesai')
                                <span class="badge bg-success rounded-pill px-3">Selesai</span>
                            @elseif($riwayat->status == 'diproses')
                                <span class="badge bg-primary rounded-pill px-3">Diproses</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3">Menunggu</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted opacity-25 d-block mb-2"></i>
                            <span class="text-muted small">Belum ada riwayat kunjungan terbaru.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection