

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="text-white fw-bold">Halo, <?php echo e(Auth::user()->name); ?>! 👋</h2>
            <p class="text-secondary">Berikut adalah status pemeriksaan kesehatan Anda.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg text-white p-4" style="background-color: #1e293b; border-radius: 25px;">
                <h5 class="fw-bold mb-4"><i class="bi bi-ticket-perforated text-info me-2"></i> ANTRIAN SAYA</h5>
                
                <?php if($pendaftaranAktif): ?>
                    <div class="text-center py-4">
                        <p class="text-secondary small mb-0">NOMOR URUT</p>
                        <h1 class="display-1 fw-bold text-info mb-0">
                            <?php echo e(str_pad($pendaftaranAktif->id, 3, '0', STR_PAD_LEFT)); ?>

                        </h1>
                        <div class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-bold mt-2">
                            <i class="bi bi-check-circle-fill me-1"></i> PENDAFTARAN BERHASIL
                        </div>
                        <p class="text-secondary small mt-3">Silahkan tunggu di ruang tunggu Poliklinik.</p>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x text-secondary display-1 opacity-25"></i>
                        <p class="text-secondary mt-3">Tidak ada antrean aktif.</p>
                        <a href="<?php echo e(route('mahasiswa.daftar')); ?>" class="btn btn-info rounded-pill px-4 fw-bold">Daftar Sekarang</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-lg text-white p-4" style="background-color: #1e293b; border-radius: 25px;">
                <h5 class="fw-bold mb-4"><i class="bi bi-journal-medical text-danger me-2"></i> HASIL DIAGNOSA & RESEP</h5>
                <div class="table-responsive">
                    <table class="table table-dark table-hover border-secondary">
                        <thead class="small text-secondary">
                            <tr>
                                <th>TANGGAL</th>
                                <th>KELUHAN</th>
                                <th>HASIL MEDIS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $riwayatBerobat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($r->created_at->format('d/m/Y')); ?></td>
                                <td class="text-truncate" style="max-width: 150px;"><?php echo e($r->keluhan); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalResep<?php echo e($r->id); ?>">
                                        Lihat Diagnosa
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalResep<?php echo e($r->id); ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content bg-dark text-white" style="border-radius: 25px; border: 1px solid #334155;">
                                        <div class="modal-header border-0 pb-0 pt-4 px-4">
                                            <h5 class="fw-bold">Hasil Pemeriksaan Dokter</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="bg-secondary bg-opacity-10 p-3 rounded-4 mb-3">
                                                <label class="small text-info fw-bold mb-1">DIAGNOSA:</label>
                                                <p class="mb-0"><?php echo e($r->diagnosa ?? 'Pasien dalam kondisi sehat/observasi.'); ?></p>
                                            </div>
                                            <div class="bg-warning bg-opacity-10 p-3 rounded-4">
                                                <label class="small text-warning fw-bold mb-1">E-RESEP / OBAT:</label>
                                                <p class="mb-0 fw-bold"><?php echo e($r->resep ?? '-'); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="3" class="text-center py-4 text-secondary small">Belum ada riwayat pemeriksaan.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khalis\Desktop\Poli Klinik PNL\poliklinik-pnl\resources\views/mahasiswa/dashboard.blade.php ENDPATH**/ ?>