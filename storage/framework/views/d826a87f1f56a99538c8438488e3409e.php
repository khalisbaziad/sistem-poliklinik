

<?php $__env->startSection('content'); ?>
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
                                <?php $__currentLoopData = $pendaftarans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="text-white fw-bold"><?php echo e($p->user->name); ?></div>
                                        <small class="text-secondary"><?php echo e($p->user->email); ?></small>
                                    </td>
                                    <td>
                                        <?php if($p->status == 'selesai'): ?>
                                            <span class="badge rounded-pill bg-success px-3">Selesai</span>
                                        <?php elseif($p->status == 'proses'): ?>
                                            <span class="badge rounded-pill bg-info text-dark px-3">Proses</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-warning text-dark px-3">Menunggu</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#updateModal<?php echo e($p->id); ?>">
                                            <i class="bi bi-pencil-square me-1"></i> Diagnosa
                                        </button>
                                    </td>
                                </tr>

                                <div class="modal fade" id="updateModal<?php echo e($p->id); ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content bg-dark border-0 shadow" style="border-radius: 20px;">
                                            <form action="<?php echo e(route('admin.pendaftaran.update', $p->id)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <div class="modal-body p-4 text-white">
                                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                                        <h5 class="m-0 fw-bold">Pemeriksaan Pasien</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="mb-3 bg-secondary bg-opacity-10 p-3 rounded-3">
                                                        <label class="small text-secondary d-block">KELUHAN AWAL:</label>
                                                        <p class="m-0 small italic">"<?php echo e($p->keluhan); ?>"</p>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="small text-info fw-bold mb-2">HASIL DIAGNOSA</label>
                                                        <textarea name="diagnosa" class="form-control bg-secondary bg-opacity-25 border-0 text-white" rows="2" placeholder="Input hasil diagnosa penyakit..." required><?php echo e($p->diagnosa); ?></textarea>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="small text-warning fw-bold mb-2">E-RESEP / OBAT</label>
                                                        <textarea name="resep" class="form-control bg-secondary bg-opacity-25 border-0 text-white" rows="2" placeholder="Contoh: Amoxicillin 3x1..." required><?php echo e($p->resep); ?></textarea>
                                                    </div>

                                                    <div class="mb-4">
                                                        <label class="small text-secondary fw-bold mb-2">UPDATE STATUS</label>
                                                        <select name="status" class="form-select bg-secondary bg-opacity-25 border-0 text-white">
                                                            <option value="menunggu" <?php echo e($p->status == 'menunggu' ? 'selected' : ''); ?>>Menunggu</option>
                                                            <option value="proses" <?php echo e($p->status == 'proses' ? 'selected' : ''); ?>>Proses</option>
                                                            <option value="selesai" <?php echo e($p->status == 'selesai' ? 'selected' : ''); ?>>Selesai</option>
                                                        </select>
                                                    </div>

                                                    <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold py-2">SIMPAN HASIL MEDIS</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    <?php $__empty_1 = true; $__currentLoopData = $stokKritis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded-3 bg-danger bg-opacity-10 border border-danger border-opacity-25">
                        <span class="small fw-bold"><?php echo e($o->nama_obat); ?></span>
                        <span class="badge bg-danger">Sisa <?php echo e($o->stok); ?> <?php echo e($o->satuan); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-secondary small">Semua stok obat aman.</p>
                    <?php endif; ?>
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
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khalis\Desktop\Poli Klinik PNL\poliklinik-pnl\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>