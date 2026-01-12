@extends('layouts.app')

@section('content')
<div class="container animate__animated animate__fadeIn">
    <div class="row mb-4">
        <div class="col-md-8">
            <h4 class="fw-bold mb-0">Panel Ruang Periksa</h4>
            <p class="text-muted small">Kelola antrian dan berikan diagnosa pasien hari ini.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="badge bg-white text-dark shadow-sm p-3 rounded-4 border">
                <i class="bi bi-people-fill text-primary me-2"></i>
                Total Antrian: <span class="fw-bold">{{ $antrian->count() }}</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3">No. Antri</th>
                                <th>Mahasiswa</th>
                                <th>Keluhan</th>
                                <th>Waktu Daftar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($antrian as $index => $p)
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        {{ $index + 1 }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $p->user->name }}</div>
                                    <div class="small text-muted">{{ $p->user->nim ?? 'NIM Tidak Terdaftar' }}</div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;" title="{{ $p->keluhan }}">
                                        {{ $p->keluhan }}
                                    </div>
                                </td>
                                <td class="small text-muted">{{ $p->created_at->format('H:i') }} WIB</td>
                                <td class="text-center">
                                    <button class="btn btn-success btn-sm rounded-pill px-4 shadow-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#periksaModal{{ $p->id }}">
                                        <i class="bi bi-stethoscope me-1"></i> Periksa
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="periksaModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="fw-bold"><i class="bi bi-person-heart me-2 text-primary"></i>Pemeriksaan Pasien</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('dokter.simpan', $p->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body p-4">
                                                <div class="alert alert-primary border-0 rounded-3 mb-4">
                                                    <small class="d-block fw-bold opacity-75">Keluhan Mahasiswa:</small>
                                                    "{{ $p->keluhan }}"
                                                </div>
                                                
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small text-muted text-uppercase">Diagnosis</label>
                                                        <input type="text" name="diagnosis" class="form-control bg-light border-0 p-3 rounded-3" placeholder="Contoh: ISPA, Dyspepsia..." required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-bold small text-muted text-uppercase">Tindakan</label>
                                                        <select name="tindakan" class="form-select bg-light border-0 p-3 rounded-3">
                                                            <option value="Rawat Jalan">Rawat Jalan</option>
                                                            <option value="Rujuk RS">Rujuk Rumah Sakit</option>
                                                            <option value="Istirahat">Istirahat Total</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12 mt-3">
                                                        <label class="form-label fw-bold small text-muted text-uppercase">Resep Obat Digital</label>
                                                        <textarea name="resep" class="form-control bg-light border-0 p-3 rounded-3" rows="4" placeholder="Tulis nama obat, dosis, dan aturan pakai..." required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 p-4 pt-0">
                                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">
                                                    Selesaikan & Kirim Resep <i class="bi bi-send-fill ms-2"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-cup-hot display-4 text-muted opacity-25"></i>
                                    <p class="mt-3 fw-bold text-muted">Belum ada pasien yang mendaftar hari ini.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table thead th { font-size: 0.75rem; letter-spacing: 0.05em; color: #6c757d; }
    .modal-backdrop { background-color: rgba(0, 51, 102, 0.4); }
    .form-control:focus, .form-select:focus { box-shadow: none; border: 1px solid #0052a3; background: #fff !important; }
</style>
@endsection