@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="{{ asset('assets/img/poliklinik/stok_obat.jpg') }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="fw-bold">Inventaris Obat</h5>
                    <p class="text-muted small">Pastikan stok obat tersedia sebelum memberikan resep kepada mahasiswa.</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">Antrian Pasien Hari Ini</div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success border-0">{{ session('success') }}</div>
                    @endif

                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Antrian</th>
                                <th>Nama Mahasiswa</th>
                                <th>Keluhan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pasiens as $pasien)
                            <tr>
                                <td class="fw-bold text-primary">{{ $pasien->no_antrian }}</td>
                                <td>{{ $pasien->user->name }}</td>
                                <td>{{ $pasien->keluhan }}</td>
                                <td>
                                    <form action="{{ route('dokter.periksa', $pasien->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">Selesaikan Pemeriksaan</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada pasien yang mendaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection