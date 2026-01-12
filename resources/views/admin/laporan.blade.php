@extends('layouts.app')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .analytics-card {
        border-radius: 30px;
        background: white;
        border: none;
        padding: 25px;
        transition: 0.3s;
    }
    .analytics-card:hover {
        box-shadow: 0 20px 40px rgba(0,0,0,0.05) !important;
    }
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }
    .gradient-text {
        background: linear-gradient(45deg, #004dc0, #00d2ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
    }
</style>

<div class="container-fluid animate__animated animate__fadeIn">
    <div class="row mb-5">
        <div class="col-md-8">
            <h2 class="fw-bold text-dark mb-1">Analitik & Laporan Medis</h2>
            <p class="text-muted">Visualisasi data kunjungan dan kesehatan mahasiswa PNL.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <button class="btn btn-dark rounded-pill px-4 shadow-sm" onclick="window.print()">
                <i class="bi bi-printer-fill me-2"></i> Cetak Laporan PDF
            </button>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="analytics-card shadow-sm border-bottom border-primary border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase">Total Kunjungan</h6>
                        <h2 class="fw-bold mb-0">2,450</h2>
                        <span class="text-success small fw-bold"><i class="bi bi-arrow-up-short"></i> 15% Bulan ini</span>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-1 text-primary opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="analytics-card shadow-sm border-bottom border-info border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase">Pasien Unik</h6>
                        <h2 class="fw-bold mb-0">1,120</h2>
                        <span class="text-muted small">Mahasiswa Terdaftar</span>
                    </div>
                    <i class="bi bi-people-fill fs-1 text-info opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="analytics-card shadow-sm border-bottom border-warning border-5">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted small fw-bold text-uppercase">Rata-rata Antrean</h6>
                        <h2 class="fw-bold mb-0">18 Menit</h2>
                        <span class="text-danger small fw-bold"><i class="bi bi-clock-history"></i> +2m dari kemarin</span>
                    </div>
                    <i class="bi bi-hourglass-split fs-1 text-warning opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="analytics-card shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Tren Kunjungan Mingguan</h5>
                    <select class="form-select form-select-sm w-auto rounded-pill border-0 bg-light">
                        <option>7 Hari Terakhir</option>
                        <option>30 Hari Terakhir</option>
                    </select>
                </div>
                <div class="chart-container">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="analytics-card shadow-sm h-100">
                <h5 class="fw-bold mb-4">Kategori Keluhan</h5>
                <div class="chart-container">
                    <canvas id="diseaseChart"></canvas>
                </div>
                <div class="mt-4">
                    <div class="d-flex justify-content-between small mb-2">
                        <span><i class="bi bi-circle-fill text-primary me-2"></i> Demam/Flu</span>
                        <span class="fw-bold">45%</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span><i class="bi bi-circle-fill text-info me-2"></i> Masalah Gigi</span>
                        <span class="fw-bold">25%</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span><i class="bi bi-circle-fill text-warning me-2"></i> Maag/Pencernaan</span>
                        <span class="fw-bold">20%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Grafik Garis (Weekly Kunjungan)
    const ctxWeekly = document.getElementById('weeklyChart').getContext('2d');
    new Chart(ctxWeekly, {
        type: 'line',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            datasets: [{
                label: 'Kunjungan',
                data: [45, 59, 80, 51, 56, 35, 20],
                borderColor: '#004dc0',
                backgroundColor: 'rgba(0, 77, 192, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#004dc0'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Grafik Lingkaran (Disease Category)
    const ctxDisease = document.getElementById('diseaseChart').getContext('2d');
    new Chart(ctxDisease, {
        type: 'doughnut',
        data: {
            labels: ['Demam', 'Gigi', 'Maag', 'Lainnya'],
            datasets: [{
                data: [45, 25, 20, 10],
                backgroundColor: ['#004dc0', '#00d2ff', '#ffc107', '#e2e8f0'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { enabled: true }
            },
            cutout: '70%'
        }
    });
</script>
@endsection