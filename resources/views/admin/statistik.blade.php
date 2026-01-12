@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h3 class="fw-bold">Statistik Bulanan</h3>
            <p class="text-muted">Analisis kunjungan pasien poliklinik.</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 20px;">
                <h6 class="text-muted fw-bold">TOTAL KUNJUNGAN</h6>
                <h2 class="fw-bold text-primary">{{ $totalPasien }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 20px;">
                <h6 class="text-muted fw-bold">PASIEN SELESAI</h6>
                <h2 class="fw-bold text-success">{{ $pasienSelesai }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 20px;">
                <h6 class="text-muted fw-bold">STOK OBAT TERSEDIA</h6>
                <h2 class="fw-bold text-info">{{ $totalObat }}</h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <h5 class="fw-bold mb-4">Tren Kunjungan Pasien (6 Bulan Terakhir)</h5>
                <canvas id="chartPasien" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartPasien').getContext('2d');
    const chartPasien = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($grafikPasien->pluck('bulan')) !!},
            datasets: [{
                label: 'Jumlah Pasien',
                data: {!! json_encode($grafikPasien->pluck('total')) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endsection