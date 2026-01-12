@extends('layouts.admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <div>
        <h1 class="fw-800">Hello, Admin 👋</h1>
        <p class="text-muted">Pantau kondisi poliklinik hari ini.</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="glass-card border-start border-primary border-5">
            <h6 class="text-muted small fw-bold">ANTRIAN HARI INI</h6>
            <h2 class="fw-800 text-primary">{{ $antrianHariIni }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card border-start border-danger border-5">
            <h6 class="text-muted small fw-bold">STOK OBAT KRITIS</h6>
            <h2 class="fw-800 text-danger">{{ $stokKritis }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="glass-card border-start border-success border-5">
            <h6 class="text-muted small fw-bold">TOTAL PASIEN</h6>
            <h2 class="fw-800 text-success">{{ $totalPasien }}</h2>
        </div>
    </div>

    <div class="col-lg-8 mt-4">
        <div class="glass-card">
            <h5 class="fw-bold mb-4">Pendaftaran Terbaru</h5>
            <table class="table custom-table">
                <thead><tr class="text-muted"><th>MAHASISWA</th><th>KELUHAN</th><th>STATUS</th></tr></thead>
                <tbody>
                    @foreach($pendaftaran as $p)
                    <tr>
                        <td><span class="fw-bold">{{ $p->user->name }}</span></td>
                        <td>{{ $p->keluhan }}</td>
                        <td><span class="badge rounded-pill bg-warning-subtle text-warning px-3">{{ $p->status }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin')
@section('content')
<div class="animate__animated animate__fadeIn">
    <h2 class="fw-bold mb-1">Creative Center</h2>
    <p class="text-secondary">Sistem Informasi Kesehatan Poliklinik PNL</p>

    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <div class="creative-card text-center" style="background: linear-gradient(rgba(67, 97, 238, 0.1), rgba(0,0,0,0));">
                <div class="display-4 fw-bold text-info">{{ $antrianHariIni }}</div>
                <div class="small text-secondary">Antrian Hari Ini</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="creative-card text-center" style="background: linear-gradient(rgba(239, 68, 68, 0.1), rgba(0,0,0,0));">
                <div class="display-4 fw-bold text-danger">{{ $stokKritis }}</div>
                <div class="small text-secondary">Stok Obat Kritis</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="creative-card text-center" style="background: linear-gradient(rgba(34, 197, 94, 0.1), rgba(0,0,0,0));">
                <div class="display-4 fw-bold text-success">{{ $totalPasien }}</div>
                <div class="small text-secondary">Mahasiswa Terdaftar</div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="creative-card">
                <h5 class="fw-bold mb-4"><i class="bi bi-lightning-charge-fill text-warning"></i> Aktivitas Pasien Terbaru</h5>
                <div class="table-responsive">
                    <table class="table table-dark-custom">
                        <thead>
                            <tr class="text-secondary small">
                                <th>MAHASISWA</th>
                                <th>KELUHAN</th>
                                <th>STATUS</th>
                                <th>WAKTU</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftaran as $p)
                            <tr>
                                <td class="fw-bold">{{ $p->user->name }}</td>
                                <td>{{ $p->keluhan }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $p->status == 'selesai' ? 'bg-success' : 'bg-warning' }} px-3">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="text-secondary small">{{ $p->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center">Tidak ada data pendaftaran</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection