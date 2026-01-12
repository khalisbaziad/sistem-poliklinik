@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 text-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold m-0"><i class="bi bi-capsule text-danger me-2"></i>STOK OBAT</h2>
            <p class="text-secondary small m-0">Manajemen inventaris obat poliklinik</p>
        </div>
        <button class="btn btn-danger rounded-pill px-4 shadow" data-bs-toggle="modal" data-bs-target="#addModal">
            + TAMBAH OBAT
        </button>
    </div>

    @if(session('success')) 
        <div class="alert alert-success border-0 shadow-sm" style="border-radius: 15px;">
            {{ session('success') }}
        </div> 
    @endif

    <div class="card border-0 bg-dark shadow-lg" style="border-radius: 20px; background-color: #1e293b !important;">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr class="text-secondary border-secondary">
                            <th>NAMA OBAT</th>
                            <th>STOK</th>
                            <th>SATUAN</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($obats as $o)
                        <tr>
                            <td class="fw-bold text-info">{{ $o->nama_obat }}</td>
                            <td>
                                <span class="badge {{ $o->stok <= 10 ? 'bg-danger' : 'bg-secondary' }}">
                                    {{ $o->stok }}
                                </span>
                            </td>
                            <td>{{ $o->satuan }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-warning rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#edit{{ $o->id }}">
                                    Edit
                                </button>
                                
                                <form action="{{ route('admin.obat.delete', $o->id) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="edit{{ $o->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content bg-dark border-secondary shadow-lg" style="border-radius: 20px;">
                                    <div class="modal-header border-0">
                                        <h5 class="text-white fw-bold">Update Data Obat</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    
                                    <form action="{{ route('admin.obat.update', $o->id) }}" method="POST">
                                        @csrf
                                        @method('PUT') <div class="modal-body p-4 text-start">
                                            <div class="mb-3">
                                                <label class="small text-secondary mb-2">NAMA OBAT</label>
                                                <input type="text" name="nama_obat" value="{{ $o->nama_obat }}" class="form-control bg-dark text-white border-secondary" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small text-secondary mb-2">STOK</label>
                                                <input type="number" name="stok" value="{{ $o->stok }}" class="form-control bg-dark text-white border-secondary" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="small text-secondary mb-2">SATUAN</label>
                                                <input type="text" name="satuan" value="{{ $o->satuan }}" class="form-control bg-dark text-white border-secondary" required>
                                            </div>
                                        </div>

                                        <div class="modal-footer border-0 p-4 pt-0">
                                            <button type="submit" class="btn btn-warning w-100 rounded-pill fw-bold">SIMPAN PERUBAHAN</button>
                                        </div>
                                    </form>
                                    </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0">
                <h5 class="text-white fw-bold">Tambah Obat Baru</h5>
            </div>
            <form action="{{ route('admin.obat.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <input type="text" name="nama_obat" placeholder="Nama Obat" class="form-control bg-dark text-white border-secondary mb-3" required>
                    <input type="number" name="stok" placeholder="Stok" class="form-control bg-dark text-white border-secondary mb-3" required>
                    <input type="text" name="satuan" placeholder="Satuan (Pcs/Strip)" class="form-control bg-dark text-white border-secondary mb-3" required>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold">SIMPAN</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection