@extends('layouts.admin')

@section('content')
<div class="container-fluid animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-white mb-1">Gudang Obat Digital</h2>
            <p class="text-info small mb-0"><i class="bi bi-info-circle me-1"></i> Manajemen stok dengan input kategori manual</p>
        </div>
        <div class="text-end">
            <span class="badge bg-info text-dark fw-bold px-4 py-2 rounded-pill shadow-sm">
                TOTAL: {{ $obats->count() }} JENIS OBAT
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg p-4" style="background: #1e293b; border-radius: 25px; border: 1px solid rgba(0, 210, 255, 0.3) !important;">
                <h4 class="fw-bold text-white mb-4"><i class="bi bi-plus-lg text-info me-2"></i>Tambah Stok</h4>
                
                <form action="{{ route('admin.stok-obat.simpan') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="text-info fw-bold small mb-2">NAMA OBAT</label>
                        <input type="text" name="nama_obat" class="form-control custom-input" placeholder="Contoh: Amoxicillin" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-info fw-bold small mb-2">KATEGORI (ISI MANUAL)</label>
                        <input type="text" name="kategori" class="form-control custom-input" placeholder="Contoh: Obat Bebas, Sirup, dll" required>
                    </div>

                    <div class="row g-3">
                        <div class="col-6 mb-3">
                            <label class="text-info fw-bold small mb-2">JUMLAH STOK</label>
                            <input type="number" name="stok" class="form-control custom-input" placeholder="0" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="text-info fw-bold small mb-2">SATUAN</label>
                            <input type="text" name="satuan" class="form-control custom-input" placeholder="Strip/Botol" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-info w-100 fw-bold text-white p-3 rounded-pill mt-3 shadow-btn">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i>SIMPAN KE GUDANG
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-lg p-4" style="background: #0f172a; border-radius: 25px; min-height: 500px;">
                
                @if(session('success'))
                    <div class="alert alert-success border-0 bg-info text-dark fw-bold mb-4 animate__animated animate__backInRight">
                        <i class="bi bi-check-all me-2"></i>{{ session('success') }}
                    </div>
                @endif

                <div class="row px-3 py-3 text-secondary fw-bold small mb-2 bg-dark bg-opacity-25 rounded-3">
                    <div class="col-4">INFORMASI OBAT</div>
                    <div class="col-3 text-center">KATEGORI</div>
                    <div class="col-2 text-center">STOK</div>
                    <div class="col-3 text-end px-4">SATUAN & AKSI</div>
                </div>

                <div style="max-height: 600px; overflow-y: auto; padding-right: 5px;">
                    @forelse($obats as $o)
                    <div class="row align-items-center bg-dark bg-opacity-40 mx-0 mb-3 p-3 rounded-4 border border-secondary border-opacity-10 item-row">
                        <div class="col-4">
                            <div class="d-flex align-items-center">
                                <div class="icon-box me-3">
                                    <i class="bi bi-capsule-pill text-info fs-5"></i>
                                </div>
                                <span class="text-white fw-bold fs-5 text-uppercase" style="letter-spacing: 0.5px;">{{ $o->nama_obat }}</span>
                            </div>
                        </div>
                        
                        <div class="col-3 text-center">
                            <span class="kategori-badge">
                                {{ $o->kategori }}
                            </span>
                        </div>
                        
                        <div class="col-2 text-center">
                            <span class="fs-4 fw-800 {{ $o->stok < 10 ? 'text-danger animate__animated animate__flash animate__infinite' : 'text-success' }}">
                                {{ $o->stok }}
                            </span>
                        </div>
                        
                        <div class="col-3 text-end d-flex align-items-center justify-content-end px-4">
                            <span class="text-white-50 fw-bold small text-uppercase me-3">{{ $o->satuan }}</span>
                            
                            <form action="{{ route('admin.stok-obat.hapus', $o->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" title="Hapus Obat">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-box-seam text-secondary display-1 mb-3"></i>
                        <p class="text-secondary fs-5 italic">Gudang kosong.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-input {
        background: #0f172a !important;
        color: white !important;
        border: 1px solid #334155 !important;
        padding: 12px 15px !important;
        border-radius: 12px !important;
    }
    .custom-input::placeholder { color: #64748b !important; }
    .icon-box {
        background: rgba(0, 210, 255, 0.1);
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        border: 1px solid rgba(0, 210, 255, 0.2);
    }
    .kategori-badge {
        color: #00d2ff !important;
        font-weight: 800;
        border: 1px solid #00d2ff;
        padding: 6px 15px;
        border-radius: 50px;
        background: rgba(0, 210, 255, 0.05);
        font-size: 0.75rem;
        display: inline-block;
        text-transform: uppercase;
    }
    .btn-delete {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.2);
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }
    .btn-delete:hover {
        background: #dc3545;
        color: white;
        transform: scale(1.1);
    }
    .item-row:hover {
        background: rgba(30, 41, 59, 0.8) !important;
        transform: scale(1.01);
    }
    .fw-800 { font-weight: 800; }
    .shadow-btn { box-shadow: 0 4px 15px rgba(0, 210, 255, 0.3); }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
</style>
@endsection