@extends('layouts.app')

@section('content')
<div class="container animate__animated animate__fadeIn">
    <a href="{{ route('home') }}" class="btn-back">
        <i class="bi bi-chevron-left"></i> Kembali ke Antrian
    </a>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-creative p-4 bg-primary text-white">
                <img src="{{ asset('images/admin_room.jpg') }}" class="img-fluid rounded-4 mb-3 shadow" alt="Ruang Admin">
                <h6 class="opacity-75 small">PASIEN:</h6>
                <h3 class="fw-bold">{{ $pendaftaran->user->name }}</h3>
                <hr>
                <p class="small italic">"{{ $pendaftaran->keluhan }}"</p>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card card-creative p-4">
                <h5 class="fw-bold mb-4">Hasil Diagnosa & Resep</h5>
                <form action="{{ route('dokter.simpan', $pendaftaran->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Diagnosa Medis</label>
                        <textarea name="diagnosa" class="form-control rounded-4" rows="3" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Resep Obat / Tindakan</label>
                        <textarea name="resep" class="form-control rounded-4" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-3 rounded-pill shadow">Selesaikan Pemeriksaan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection