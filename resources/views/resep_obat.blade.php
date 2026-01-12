@extends('layouts.app')

@section('content')
<div class="container-fluid animate__animated animate__fadeIn">
    <h3 class="fw-bold mb-4">Resep Obat Digital</h3>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 20px; border-left: 5px solid #004dc0 !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="fw-bold mb-1">Paracetamol 500mg</h5>
                        <p class="text-muted small">Diminum 3x sehari sesudah makan</p>
                        <span class="badge bg-primary bg-opacity-10 text-primary">Sisa: 10 Tablet</span>
                    </div>
                    <i class="bi bi-capsule-pill fs-2 text-primary opacity-25"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection