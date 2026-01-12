@extends('layouts.admin')

@section('content')
<div class="container-fluid animate__animated animate__fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-white mb-1">Panel Pemeriksaan Pasien</h2>
            <p class="text-info small mb-0"><i class="bi bi-people-fill me-1"></i> Kelola antrean mahasiswa secara real-time</p>
        </div>
        <div class="text-end">
            <span class="badge bg-info text-dark fw-bold px-4 py-2 rounded-pill shadow-sm">
                TOTAL: {{ $pendaftarans->count() }} PASIEN
            </span>
        </div>
    </div>

    <div class="card border-0 shadow-lg p-4" style="background: #0f172a; border-radius: 25px; min-height: 500px;">
        
        <div class="row px-3 py-3 text-secondary fw-bold small mb-2 bg-dark bg-opacity-25 rounded-3">
            <div class="col-2 text-info">NO. ANTRIAN</div>
            <div class="col-3 text-white">MAHASISWA</div>
            <div class="col-3 text-white">KELUHAN</div>
            <div class="col-2 text-center text-white">STATUS</div>
            <div class="col-2 text-end px-4 text-white">AKSI</div>
        </div>

        <div style="max-height: 600px; overflow-y: auto; padding-right: 5px;">
            @forelse($pendaftarans as $p)
            <div class="row align-items-center bg-dark bg-opacity-40 mx-0 mb-3 p-3 rounded-4 border border-secondary border-opacity-10 item-row">
                
                <div class="col-2">
                    <div class="antrian-box">
                        <span class="fw-bold text-info">#{{ $p->no_antrian }}</span>
                    </div>
                </div>

                <div class="col-3">
                    <div class="d-flex flex-column">
                        <span class="text-white fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                            {{ $p->user->name ?? 'User Tidak Ditemukan' }}
                        </span>
                        <span class="text-secondary small">ID: {{ $p->user->id_mahasiswa ?? $p->user_id }}</span>
                    </div>
                </div>

                <div class="col-3">
                    <span class="text-white-50 small italic">"{{ $p->keluhan }}"</span>
                </div>

                <div class="col-2 text-center">
                    @php
                        $statusClean = strtolower($p->status);
                    @endphp
                    @if($statusClean == 'menunggu')
                        <span class="badge-status status-waiting">MENUNGGU</span>
                    @else
                        <span class="badge-status status-success">SELESAI</span>
                    @endif
                </div>

                <div class="col-2 text-end px-4">
                    <a href="{{ route('admin.pendaftaran.detail', $p->id) }}" class="btn-detail">
                        <i class="bi bi-pencil-square me-2"></i>Periksa
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-person-x text-secondary display-1 mb-3"></i>
                <p class="text-secondary fs-5 italic">Belum ada antrean pasien saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    .antrian-box { background: rgba(0, 210, 255, 0.1); width: 60px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 10px; border: 1px solid rgba(0, 210, 255, 0.2); }
    .item-row { transition: all 0.3s ease; }
    .item-row:hover { background: rgba(30, 41, 59, 0.8) !important; transform: scale(1.01); border-color: rgba(0, 210, 255, 0.3) !important; }
    .badge-status { font-weight: 800; padding: 6px 15px; border-radius: 50px; font-size: 0.7rem; display: inline-block; border: 1px solid transparent; }
    .status-waiting { color: #ffc107; background: rgba(255, 193, 7, 0.1); border-color: rgba(255, 193, 7, 0.3); }
    .status-success { color: #28a745; background: rgba(40, 167, 69, 0.1); border-color: rgba(40, 167, 69, 0.3); }
    .btn-detail { background: rgba(0, 210, 255, 0.1); color: #00d2ff; border: 1px solid rgba(0, 210, 255, 0.3); padding: 8px 18px; border-radius: 12px; font-weight: bold; font-size: 0.8rem; text-decoration: none; transition: 0.3s; }
    .btn-detail:hover { background: #00d2ff; color: #0f172a; box-shadow: 0 0 15px rgba(0, 210, 255, 0.4); }
    .italic { font-style: italic; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
</style>
@endsection