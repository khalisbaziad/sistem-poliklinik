@extends('layouts.app')

@section('content')
<div class="container animate__animated animate__fadeIn">
    <a href="{{ route('home') }}" class="btn-back">
        <i class="bi bi-arrow-left-circle-fill fs-4"></i> Kembali ke Dashboard
    </a>
    
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-creative p-4 border-0">
                <div class="text-center mb-4">
                    <h4 class="fw-bold">Form Keluhan Medis</h4>
                    <p class="text-muted small">Berikan informasi detail mengenai gejala Anda.</p>
                </div>
                <form action="{{ route('mhs.daftar.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">Keluhan Utama</label>
                        <textarea name="keluhan" class="form-control border-0 bg-light p-3" rows="4" style="border-radius: 20px" placeholder="Contoh: Sakit kepala dan tenggorokan sejak pagi..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold">Kirim Pendaftaran</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection