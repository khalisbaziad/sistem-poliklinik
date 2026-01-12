@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary rounded-circle me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="fw-bold mb-0">Riwayat Resep Obat</h4>
    </div>

    <div class="row">
        @forelse($resep as $item)
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 20px; border-left: 5px solid #198754 !important;">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small"><i class="bi bi-calendar3 me-2"></i>{{ $item->updated_at->format('d M Y') }}</span>
                        <span class="badge bg-success-soft text-success rounded-pill px-3">Tersedia</span>
                    </div>
                    <h6 class="fw-bold">Resep dari Dokter:</h6>
                    <div class="bg-light p-3 rounded" style="white-space: pre-line;">
                        {{ $item->resep }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-capsule-pill display-1 text-muted opacity-25"></i>
                <p class="mt-3 text-muted">Belum ada resep obat untuk Anda saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection