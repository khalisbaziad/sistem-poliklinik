@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 bg-success text-white shadow-sm p-3" style="border-radius: 15px;">
            <div class="d-flex align-items-center">
                <i class="bi bi-people fs-1 me-3"></i>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $pasiens->count() }}</h3>
                    <small>Menunggu Antrian</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8 text-end">
        <button class="btn btn-dark shadow-sm px-4 py-2" style="border-radius: 10px;">
            <i class="bi bi-file-earmark-pdf me-2"></i>Cetak Laporan Harian
        </button>
    </div>
</div>
<div class="container">
    <div class="row align-items-center mb-4">
        <div class="col">
            <h3 class="fw-bold text-dark mb-1">Manajemen Pasien</h3>
            <p class="text-muted small mb-0">Daftar mahasiswa yang sedang menunggu pemeriksaan hari ini.</p>
        </div>
        <div class="col-auto">
            <span class="badge bg-white shadow-sm text-dark p-2 border" style="border-radius: 8px;">
                <i class="bi bi-calendar-event me-2 text-primary"></i>{{ date('d M Y') }}
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                <img src="{{ asset('assets/img/poliklinik/stok_obat.jpg') }}" class="w-100" style="height: 180px; object-fit: cover; filter: brightness(80%);">
                <div class="card-body">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-box-seam me-2"></i>Status Inventaris Obat</h6>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span>Paracetamol</span><span class="badge bg-success">Tersedia</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 small">
                        <span>Antibiotik</span><span class="badge bg-warning text-dark">Terbatas</span>
                    </div>
                    <hr>
                    <p class="text-muted x-small mb-0">Segera hubungi unit farmasi jika ada stok yang kosong.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0 px-4 py-3">Antrian</th>
                                    <th class="border-0 py-3">Pasien</th>
                                    <th class="border-0 py-3">Keluhan</th>
                                    <th class="border-0 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                           <tbody>
    @forelse($pasiens as $pasien)
    <tr class="align-middle">
        <td class="px-4"><span class="badge bg-primary-soft text-primary p-2">#{{ $pasien->no_antrian }}</span></td>
        <td class="fw-bold">{{ $pasien->user->name }}</td>
        <td><small class="text-muted">{{ Str::limit($pasien->keluhan, 40) }}</small></td>
        <td class="text-center px-4">
            <button type="button" class="btn btn-success btn-sm fw-bold px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#periksaModal{{ $pasien->id }}">
                <i class="bi bi-stethoscope"></i> Periksa Pasien
            </button>
        </td>
    </tr>

    <div class="modal fade" id="periksaModal{{ $pasien->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                <div class="modal-header border-0 p-4">
                    <h5 class="fw-bold mb-0">Hasil Pemeriksaan: {{ $pasien->user->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dokter.periksa', $pasien->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 pt-0">
                        <div class="mb-3">
                            <label class="fw-bold small text-muted">Diagnosa Penyakit</label>
                            <textarea name="diagnosa" class="form-control bg-light border-0" rows="2" placeholder="Contoh: Infeksi Saluran Pernapasan" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold small text-muted">Resep Obat / Tindakan</label>
                            <textarea name="resep" class="form-control bg-light border-0" rows="3" placeholder="Contoh: Paracetamol 3x1, Istirahat total" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="submit" class="btn btn-primary w-100 fw-bold py-3" style="border-radius: 12px;">Simpan & Selesaikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @empty
    <tr><td colspan="4" class="text-center py-5 text-muted">Tidak ada antrian.</td></tr>
    @endforelse
</tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-soft { background-color: rgba(0, 51, 102, 0.1); }
    .x-small { font-size: 0.75rem; }
    .table thead th { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
</style>
@endsection