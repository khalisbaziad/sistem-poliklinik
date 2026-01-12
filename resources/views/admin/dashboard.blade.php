@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="text-white fw-bold"><i class="bi bi-speedometer2 text-danger me-2"></i> MONITORING PUSAT</h2>
            <p id="live-clock" class="text-info m-0 fw-bold small"></p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg" style="background-color: #1e293b; border-radius: 20px;">
                <div class="card-header bg-transparent border-0 p-4">
                    <h5 class="text-white fw-bold m-0">ANTREAN TERBARU</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive px-4 pb-4">
                        <table class="table table-dark table-hover align-middle">
                            <thead>
                                <tr class="text-secondary small border-secondary">
                                    <th>PASIEN</th>
                                    <th>STATUS</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendaftarans as $p)
                                <tr>
                                    <td>
                                        <div class="text-white fw-bold">{{ $p->user->name }}</div>
                                        <small class="text-secondary">{{ $p->user->email }}</small>
                                    </td>
                                    <td>
                                        @if($p->status == 'selesai')
                                            <span class="badge rounded-pill bg-success px-3">Selesai</span>
                                        @elseif($p->status == 'proses')
                                            <span class="badge rounded-pill bg-info text-dark px-3">Proses</span>
                                        @else
                                            <span class="badge rounded-pill bg-warning text-dark px-3">Menunggu</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#updateModal{{ $p->id }}">
                                            <i class="bi bi-pencil-square me-1"></i> Diagnosa
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="updateModal{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content bg-dark border-0 shadow" style="border-radius: 20px;">
                                            <form action="{{ route('admin.pendaftaran.update', $p->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body p-4 text-white">
                                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                                        <h5 class="m-0 fw-bold">Pemeriksaan Pasien</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="mb-3 bg-secondary bg-opacity-10 p-3 rounded-3">
                                                        <label class="small text-secondary d-block">KELUHAN AWAL:</label>
                                                        <p class="m-0 small italic">"{{ $p->keluhan }}"</p>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="small text-info fw-bold mb-2">HASIL DIAGNOSA</label>
                                                        <textarea name="diagnosa" class="form-control bg-secondary bg-opacity-25 border-0 text-white" rows="2" placeholder="Input hasil diagnosa penyakit..." required>{{ $p->diagnosa }}</textarea>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="small text-warning fw-bold mb-2">E-RESEP / OBAT</label>
                                                        <textarea name="resep" class="form-control bg-secondary bg-opacity-25 border-0 text-white" rows="2" placeholder="Contoh: Amoxicillin 3x1..." required>{{ $p->resep }}</textarea>
                                                    </div>

                                                    <div class="mb-4">
                                                        <label class="small text-secondary fw-bold mb-2">UPDATE STATUS</label>
                                                        <select name="status" class="form-select bg-secondary bg-opacity-25 border-0 text-white">
                                                            <option value="menunggu" {{ $p->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                                            <option value="proses" {{ $p->status == 'proses' ? 'selected' : '' }}>Proses</option>
                                                            <option value="selesai" {{ $p->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                        </select>
                                                    </div>

                                                    <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold py-2">SIMPAN HASIL MEDIS</button>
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

        <div class="col-lg-4">
             <div class="card border-0 shadow-lg" style="background-color: #1e293b; border-radius: 20px;">
                <div class="card-body p-4 text-white">
                    <h5 class="fw-bold mb-4 text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>STOK KRITIS</h5>
                    @forelse($stokKritis as $o)
                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25">
                        <span class="small fw-bold">{{ $o->nama_obat }}</span>
                        <span class="badge bg-danger">Sisa {{ $o->stok }} {{ $o->satuan }}</span>
                    </div>
                    @empty
                    <p class="text-secondary small">Semua stok obat aman.</p>
                    @endforelse
                </div>
             </div>
        </div>
    </div>
</div>

<script>
    // Live Clock Function
    function updateClock() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
        document.getElementById('live-clock').innerHTML = '<i class="bi bi-clock me-2"></i>' + now.toLocaleDateString('id-ID', options);
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>
@endsection