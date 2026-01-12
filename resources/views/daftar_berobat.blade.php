@extends('layouts.app')

@section('content')
<div class="container-fluid animate__animated animate__fadeInUp">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 25px;">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-block mb-3">
                        <i class="bi bi-clipboard2-pulse fs-1 text-primary"></i>
                    </div>
                    <h3 class="fw-bold">Formulir Pendaftaran Berobat</h3>
                    <p class="text-muted">Silakan isi keluhan Anda untuk mendapatkan antrean medis.</p>
                </div>

                <form action="{{ route('daftar-berobat') }}" method="POST">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-bold small">Nama Lengkap</label>
            <input type="text" class="form-control rounded-pill bg-light border-0 px-3 py-2" value="{{ Auth::user()->name }}" readonly>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold small">Email Instansi</label>
            <input type="text" class="form-control rounded-pill bg-light border-0 px-3 py-2" value="{{ Auth::user()->email }}" readonly>
        </div>
        <div class="col-12">
            <label class="form-label fw-bold small">Keluhan Utama</label>
            <textarea name="keluhan" class="form-control border-0 bg-light" rows="4" style="border-radius: 15px;" placeholder="Tuliskan keluhan Anda..." required></textarea>
        </div>
        <div class="col-12 mt-4">
            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                KIRIM PENDAFTARAN <i class="bi bi-send-fill ms-2"></i>
            </button>
        </div>
    </div>
</form>
            </div>
        </div>
    </div>
</div>
@endsection