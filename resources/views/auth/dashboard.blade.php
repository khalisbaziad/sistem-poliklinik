@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row animate__animated animate__fadeIn">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="border-radius: 20px; background: linear-gradient(135deg, #004dc0 0%, #00d2ff 100%); color: white;">
                <div class="card-body p-5">
                    <h2 class="fw-bold">Selamat Datang di Poli PNL! 👋</h2>
                    <p class="lead opacity-75">Halo, <strong>{{ Auth::user()->name }}</strong>. Anda berhasil login ke Sistem Digital Medical Service.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mt-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary-light text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-calendar-check fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small">Janji Temu Hari Ini</h6>
                        <h4 class="fw-bold mb-0">0</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-primary-light { background: rgba(0, 77, 192, 0.1); }
</style>
@endsection