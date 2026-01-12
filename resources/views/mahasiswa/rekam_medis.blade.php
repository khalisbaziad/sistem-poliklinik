@extends('layouts.app') {{-- Pastikan nama layout Anda sesuai, misal 'layouts.app' --}}

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>Riwayat Rekam Medis</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keluhan</th>
                                    <th>Diagnosa</th>
                                    <th>Resep Obat</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayat as $item)
                                    <tr>
                                        <td>{{ $item->created_at->format('d M Y') }}</td>
                                        <td>{{ $item->keluhan }}</td>
                                        <td>{{ $item->diagnosa ?? '-' }}</td>
                                        <td>{{ $item->resep ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-success">Selesai</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat pemeriksaan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection