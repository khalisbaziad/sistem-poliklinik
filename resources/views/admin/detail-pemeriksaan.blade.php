@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4" style="background: #0f172a; min-height: 100vh;">
    <div class="mb-4">
        <a href="{{ route('admin.pendaftaran') }}" class="btn btn-outline-info rounded-pill px-4">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg p-4 h-100" style="background: #1e293b; border-radius: 20px;">
                <div class="text-center">
                    <i class="bi bi-person-circle text-info display-1"></i>
                    <h4 class="text-white fw-bold mt-3">{{ $pendaftaran->user->name }}</h4>
                    <span class="badge bg-info text-dark rounded-pill">Antrean #{{ $pendaftaran->no_antrian }}</span>
                </div>
                <div class="mt-4 p-3 rounded-3" style="background: #0f172a; border-left: 4px solid #00d2ff;">
                    <label class="text-info small fw-bold d-block">KELUHAN</label>
                    <p class="text-white mb-0 italic">"{{ $pendaftaran->keluhan }}"</p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-lg p-4 h-100" style="background: #1e293b; border-radius: 20px;">
                <h5 class="text-white fw-bold mb-4">Input Hasil Pemeriksaan</h5>

                @if($pendaftaran->status == 'menunggu')
                <form action="{{ route('admin.pendaftaran.update', $pendaftaran->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="text-info small fw-bold mb-2">DIAGNOSA & TINDAKAN</label>
                        <textarea name="diagnosa" class="form-control text-white border-0 shadow-none" 
                                  rows="6" placeholder="Masukkan hasil pemeriksaan..."
                                  style="background: #0f172a; border-radius: 15px; padding: 15px;" required></textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-info btn-lg fw-bold text-white px-5 rounded-pill shadow">
                            SIMPAN & SELESAI <i class="bi bi-check2-circle ms-2"></i>
                        </button>
                    </div>
                </form>
                @else
                <div class="alert alert-success bg-success bg-opacity-10 border-0 text-center py-5">
                    <i class="bi bi-check-circle-fill display-1 text-success mb-3"></i>
                    <h4 class="text-white fw-bold">Pemeriksaan Selesai</h4>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection