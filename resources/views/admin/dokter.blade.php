@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-person-badge-fill text-primary"></i> Kelola Dokter</h2>
        <button class="btn btn-primary rounded-pill shadow" data-bs-toggle="modal" data-bs-target="#modalTambahDokter">
            <i class="bi bi-plus-lg"></i> Tambah Dokter
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">NAMA DOKTER</th>
                        <th>EMAIL</th>
                        <th>ROLE</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dokters as $dokter)
                    <tr>
                        <td class="ps-4 fw-bold">{{ $dokter->name }}</td>
                        <td>{{ $dokter->email }}</td>
                        <td><span class="badge bg-primary">Admin/Dokter</span></td>
                        <td class="text-center">
                            <form action="{{ route('admin.dokter.hapus', $dokter->id) }}" method="POST" onsubmit="return confirm('Hapus dokter ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahDokter" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.dokter.simpan') }}" method="POST">
            @csrf
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Tambah Dokter Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Sementara</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary px-4">Daftarkan Dokter</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection