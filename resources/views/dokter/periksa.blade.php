@extends('layouts.app')

@section('content')
<div class="container animate__animated animate__fadeIn">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center bg-white p-3 rounded-4 shadow-sm border">
                <a href="{{ route('dokter.index') }}" class="btn btn-primary rounded-pill px-4 me-3">
                    <i class="bi bi-chevron-left me-1"></i> Kembali ke Antrian
                </a>
                <div class="vr me-3"></div>
                <h5 class="mb-0 fw-bold text-dark">Pemeriksaan: <span class="text-primary">{{ $pendaftaran->user->name }}</span></h5>
            </div>
        </div>
    </div>

    ...
</div>
@endsection
<div class="container">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <a href="{{ route('dokter.index') }}" class="btn btn-light shadow-sm border rounded-pill px-4 text-muted fw-bold">
            <i class="bi bi-chevron-left me-2"></i> Kembali ke Antrian
        </a>
        <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill fw-bold">
            Mode Pemeriksaan Aktif
        </span>
    </div>

    <div class="row">
        ...
    </div>
</div>
<div class="container animate__animated animate__fadeIn">
    <div class="mb-4">
        <a href="{{ route('dokter.index') }}" class="btn btn-white shadow-sm rounded-pill px-4 border">
            <i class="bi bi-arrow-left me-2 text-primary"></i> Kembali ke Antrian
        </a>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4 rounded-4">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($pendaftaran->user->name) }}&background=0052a3&color=fff&size=100" 
                             class="rounded-circle shadow-sm mb-3" alt="Avatar">
                        <h4 class="fw-bold mb-1">{{ $pendaftaran->user->name }}</h4>
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">Pasien Mahasiswa</span>
                    </div>
                    
                    <hr class="opacity-25">
                    
                    <div class="mb-3">
                        <label class="text-muted small d-block">ID Pendaftaran</label>
                        <span class="fw-bold">#REG-{{ str_pad($pendaftaran->id, 5, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Tanggal Daftar</label>
                        <span class="fw-bold">{{ $pendaftaran->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="p-3 bg-light rounded-3">
                        <label class="text-muted small d-block mb-1"><i class="bi bi-chat-left-text me-1"></i> Keluhan Utama:</label>
                        <p class="mb-0 fw-medium italic text-dark">"{{ $pendaftaran->keluhan }}"</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-clipboard2-pulse me-2"></i>Hasil Pemeriksaan Medis</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('dokter.simpan', $pendaftaran->id) }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Diagnosa Dokter</label>
                            <textarea name="diagnosis" class="form-control bg-light border-0 @error('diagnosis') is-invalid @enderror" 
                                      rows="3" placeholder="Tuliskan diagnosa penyakit pasien..." required></textarea>
                            @error('diagnosis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tindakan Medis</label>
                                <input type="text" name="tindakan" class="form-control bg-light border-0" 
                                       placeholder="Contoh: Pemberian Oksigen, Pembersihan luka">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Status Pasien</label>
                                <select name="status" class="form-select bg-light border-0">
                                    <option value="selesai">Selesai Diperiksa</option>
                                    <option value="rujuk">Rujuk ke RS</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4 p-3 border border-dashed rounded-4 bg-primary-subtle bg-opacity-10">
                            <label class="form-label fw-bold text-primary"><i class="bi bi-capsule me-2"></i>Resep Digital (E-Prescription)</label>
                            <textarea name="resep" class="form-control border-0" 
                                      rows="4" placeholder="1. Paracetamol 500mg (3x1)&#10;2. Amoxicillin (2x1 sesudah makan)" required></textarea>
                            <p class="small text-muted mt-2 mb-0 italic">*Resep ini akan langsung muncul di dashboard mahasiswa.</p>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-3 rounded-3 shadow">
                                <i class="bi bi-check2-all me-2"></i> Selesaikan Pemeriksaan & Kirim Resep
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-subtle { background-color: #eef6ff !important; }
    .border-dashed { border-style: dashed !important; border-width: 2px !important; }
    .form-control:focus, .form-select:focus {
        background: #fff !important;
        border: 1px solid var(--pnl-blue) !important;
        box-shadow: none;
    }
</style>
@endsection