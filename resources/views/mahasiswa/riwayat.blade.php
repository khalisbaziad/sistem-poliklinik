@extends('layouts.app')

@section('content')
<div class="container animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h3 class="fw-bold mb-0 text-primary">Riwayat Medis</h3>
            <span class="text-muted small">Catatan kesehatan Anda di Poliklinik PNL</span>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm btn-sm">
            <i class="bi bi-house-door me-2"></i> Dashboard
        </a>
    </div>

    ...
</div>
@endsection
    
    ...
</div>
<div class="d-flex align-items-center justify-content-between mb-4">
    <h3 class="fw-bold mb-0">Riwayat Kesehatan Anda</h3>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="bi bi-house-door me-2"></i> Dashboard
    </a>
</div>
<div class="container animate__animated animate__fadeIn">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold mb-0">Riwayat & Resep Digital</h4>
            <p class="text-muted small">Arsip medis pribadi Anda di Poliklinik PNL.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse($riwayat as $data)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 0.7rem;">Tanggal Periksa</small>
                        <span class="fw-bold">{{ $data->created_at->format('d F Y') }}</span>
                    </div>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3">Selesai</span>
                </div>

                <div class="card-body px-4 py-3">
                    <div class="mb-3">
                        <label class="small text-muted mb-1"><i class="bi bi-person-badge me-1"></i> Dokter Pemeriksa</label>
                        <p class="fw-bold mb-0 text-dark">{{ $data->dokter_name ?? 'dr. Muhammad Iqbal' }}</p>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="small text-muted mb-1">Diagnosis</label>
                            <p class="small fw-bold mb-0">{{ $data->diagnosis ?? 'Flu Ringan' }}</p>
                        </div>
                        <div class="col-6 text-end">
                            <label class="small text-muted mb-1">Nomor Rekam Medis</label>
                            <p class="small fw-bold mb-0 text-primary">#PNL-{{ $data->id }}{{ $data->created_at->format('is') }}</p>
                        </div>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-3 border-start border-primary border-4">
                        <label class="small text-primary fw-bold mb-2 text-uppercase"><i class="bi bi-capsule me-1"></i> Resep Obat</label>
                        <p class="small mb-0 text-dark" style="line-height: 1.6;">
                            {!! nl2br(e($data->resep ?? 'Paracetamol 500mg (3x1), Vitamin C (1x1)')) !!}
                        </p>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 p-4 pt-0">
                    <div class="row g-2">
                        <div class="col-8">
                            <button onclick="window.print()" class="btn btn-outline-dark btn-sm w-100 rounded-pill">
                                <i class="bi bi-printer me-2"></i>Cetak Resep (PDF)
                            </button>
                        </div>
                        <div class="col-4">
                            <button class="btn btn-primary btn-sm w-100 rounded-pill" data-bs-toggle="tooltip" title="Lihat Detail">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="mb-3">
                <i class="bi bi-folder2-open display-1 text-muted opacity-25"></i>
            </div>
            <h5 class="fw-bold text-muted">Belum ada riwayat pemeriksaan</h5>
            <p class="small text-muted">Riwayat Anda akan muncul di sini setelah pemeriksaan selesai.</p>
            <a href="{{ url('/home') }}" class="btn btn-primary rounded-pill px-4 mt-2">Daftar Sekarang</a>
        </div>
        @endforelse
    </div>
</div>

<style>
    .bg-success-subtle { background-color: #e6fffa !important; border: 1px solid #b2f5ea; }
    .text-primary { color: #0052a3 !important; }
    @media print {
        .navbar, .btn, .text-muted, footer { display: none !important; }
        .card { border: 1px solid #eee !important; box-shadow: none !important; }
        .container { width: 100% !important; margin: 0 !important; }
    }
</style>
@endsection
