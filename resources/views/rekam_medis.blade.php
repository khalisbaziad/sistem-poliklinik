@extends('layouts.app')

@section('content')
<div class="container-fluid animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Riwayat Rekam Medis</h3>
        <button class="btn btn-primary rounded-pill"><i class="bi bi-printer me-2"></i>Cetak Riwayat</button>
    </div>

    <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">Tanggal</th>
                        <th class="border-0">Keluhan</th>
                        <th class="border-0">Diagnosa</th>
                        <th class="border-0">Dokter</th>
                        <th class="border-0">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>08 Jan 2026</td>
                        <td>Demam dan Flu</td>
                        <td>Common Cold</td>
                        <td>dr. Ahmad Fauzi</td>
                        <td><span class="badge bg-info text-dark">Rawat Jalan</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection