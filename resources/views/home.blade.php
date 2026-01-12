<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POLIPNL - Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #0b1120; color: white; font-family: 'sans-serif'; }
        .navbar { background: #111827; border-bottom: 1px solid #1e293b; }
        .welcome-card { background: #1e293b; border-radius: 20px; padding: 30px; border: 1px solid #334155; }
        .btn-info { background-color: #38bdf8; border: none; font-weight: bold; }
        .table-custom { background: #1e293b; border-radius: 15px; border: 1px solid #334155; overflow: hidden; }
        .status-badge { padding: 5px 15px; border-radius: 10px; font-size: 0.8rem; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar px-4 py-3 d-flex justify-content-between">
    <span class="fw-bold text-info fs-4">POLI<span class="text-white">PNL</span></span>
    <form action="{{ route('logout') }}" method="POST">@csrf <button class="btn btn-outline-danger btn-sm rounded-pill px-4">LOGOUT</button></form>
</nav>

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="welcome-card mb-4">
        <h2 class="fw-bold">Halo, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-secondary">Akses layanan kesehatan digital mahasiswa PNL dalam satu genggaman.</p>
        <div class="d-flex gap-2">
            <button class="btn btn-info rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#daftarModal">
                <i class="bi bi-plus-circle me-2"></i> DAFTAR POLI
            </button>
            <a href="{{ route('rekam-medis') }}" class="btn btn-outline-info rounded-pill px-4">REKAM MEDIS</a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="welcome-card text-center">
                <i class="bi bi-people text-info fs-1"></i>
                <div class="text-secondary mt-2">ANTREAN HARI INI</div>
                <div class="h2 fw-bold">{{ $totalAntrian }} Pasien</div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="table-custom">
                <div class="p-3 border-bottom border-secondary fw-bold text-info">RIWAYAT KUNJUNGAN</div>
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0">
                        <thead>
                            <tr class="text-secondary small"><th>KELUHAN</th><th>TANGGAL</th><th class="text-center">STATUS</th></tr>
                        </thead>
                        <tbody>
                            @forelse($riwayats as $r)
                            <tr>
                                <td class="fw-bold">"{{ $r->keluhan }}"</td>
                                <td>{{ $r->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <span class="status-badge {{ $r->status == 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ strtoupper($r->status) }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4">Belum ada riwayat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="daftarModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary text-white">
                <h5 class="modal-title fw-bold">Form Pendaftaran Poli</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('pendaftaran.store') }}" method="POST">
                @csrf
                <div class="modal-body text-white">
                    <div class="mb-3">
                        <label class="form-label small text-secondary">PILIH POLI</label>
                        <select name="poli" class="form-select bg-secondary bg-opacity-25 text-white border-secondary">
                            <option value="Poli Umum">Poli Umum</option>
                            <option value="Poli Gigi">Poli Gigi</option>
                            <option value="Poli KIA">Poli KIA</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-secondary">KELUHAN</label>
                        <textarea name="keluhan" class="form-control bg-secondary bg-opacity-25 text-white border-secondary" rows="3" required placeholder="Apa yang Anda rasakan?"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="submit" class="btn btn-info w-100">KIRIM PENDAFTARAN</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>