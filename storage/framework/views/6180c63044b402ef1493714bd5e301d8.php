

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="text-white fw-bold m-0">
                <i class="bi bi-people-fill text-warning me-2"></i> DATABASE PASIEN
            </h2>
            <p class="text-secondary small mb-0">
                <?php if(request('search')): ?>
                    Hasil pencarian untuk: <span class="text-info fw-bold">"<?php echo e(request('search')); ?>"</span> 
                    <a href="<?php echo e(route('admin.pasien')); ?>" class="text-danger ms-2 text-decoration-none small">
                        <i class="bi bi-x-circle"></i> Reset
                    </a>
                <?php else: ?>
                    Total terdaftar: <span class="text-info fw-bold"><?php echo e($pasiens->count()); ?> Mahasiswa</span>
                <?php endif; ?>
            </p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <form action="<?php echo e(route('admin.pasien')); ?>" method="GET">
                <div class="d-inline-flex bg-dark p-1 rounded-pill border border-secondary border-opacity-25 shadow-sm">
                    <input type="text" 
                           name="search" 
                           value="<?php echo e(request('search')); ?>" 
                           class="form-control form-control-sm bg-transparent border-0 text-white px-3" 
                           placeholder="Cari nama atau email..."
                           style="width: 200px;">
                    <button type="submit" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold">
                        <i class="bi bi-search me-1"></i> CARI
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $pasiens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pasien): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card border-0 shadow-sm h-100 card-pasien" style="background-color: #1e293b; border-radius: 20px; transition: 0.4s;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center text-warning fw-bold shadow-sm" style="width: 50px; height: 50px; font-size: 20px; border: 1px solid rgba(255, 193, 7, 0.2);">
                            <?php echo e(strtoupper(substr($pasien->name, 0, 1))); ?>

                        </div>
                        <div class="ms-3">
                            <h6 class="text-white fw-bold mb-0 text-truncate" style="max-width: 150px;"><?php echo e($pasien->name); ?></h6>
                            <small class="text-secondary small">Pasien Terverifikasi</small>
                        </div>
                    </div>

                    <div class="bg-dark bg-opacity-50 rounded-4 p-3 mb-3 border border-secondary border-opacity-10">
                        <div class="d-flex justify-content-between mb-2">
                            <small class="text-secondary small">Email:</small>
                            <small class="text-white text-truncate ms-2" title="<?php echo e($pasien->email); ?>"><?php echo e($pasien->email); ?></small>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-secondary small">Role:</small>
                            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 small" style="font-size: 10px;"><?php echo e(strtoupper($pasien->role)); ?></span>
                        </div>
                    </div>

                    <button class="btn btn-outline-light w-100 rounded-pill btn-sm fw-bold border-secondary border-opacity-25 hover-info" data-bs-toggle="modal" data-bs-target="#detailPasien<?php echo e($pasien->id); ?>">
                        <i class="bi bi-eye me-1"></i> LIHAT DETAIL
                    </button>
                </div>
            </div>
        </div>

        <div class="modal fade" id="detailPasien<?php echo e($pasien->id); ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 bg-dark text-white" style="border-radius: 30px;">
                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                        <h5 class="fw-bold"><i class="bi bi-info-circle text-info me-2"></i>Detail Profil</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center text-warning fw-bold mx-auto mb-3 shadow" style="width: 90px; height: 90px; font-size: 35px; border: 2px solid rgba(255, 193, 7, 0.3);">
                            <?php echo e(strtoupper(substr($pasien->name, 0, 1))); ?>

                        </div>
                        <h4 class="fw-bold mb-1"><?php echo e($pasien->name); ?></h4>
                        <p class="text-info small mb-4 fw-bold"><?php echo e($pasien->email); ?></p>
                        
                        <div class="text-start bg-secondary bg-opacity-10 p-4 rounded-4 border border-secondary border-opacity-10">
                            <h6 class="fw-bold text-secondary mb-3 small text-uppercase letter-spacing-1">Data Keanggotaan</h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="small text-secondary d-block">ID Pasien:</label>
                                    <span class="text-white fw-bold">#PNL-<?php echo e(1000 + $pasien->id); ?></span>
                                </div>
                                <div class="col-6">
                                    <label class="small text-secondary d-block">Tgl Bergabung:</label>
                                    <span class="text-white fw-bold"><?php echo e($pasien->created_at->format('d/m/Y')); ?></span>
                                </div>
                                <div class="col-12">
                                    <label class="small text-secondary d-block">Status Akun:</label>
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50">Verified Active</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button class="btn btn-secondary w-100 rounded-pill fw-bold py-2" data-bs-dismiss="modal">TUTUP</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12 text-center py-5">
            <div class="bg-dark bg-opacity-25 d-inline-block p-4 rounded-circle mb-3">
                <i class="bi bi-search text-secondary display-1 opacity-25"></i>
            </div>
            <h4 class="text-white fw-bold">Pasien tidak ditemukan</h4>
            <p class="text-secondary">Maaf, kami tidak dapat menemukan data dengan nama "<?php echo e(request('search')); ?>"</p>
            <a href="<?php echo e(route('admin.pasien')); ?>" class="btn btn-info rounded-pill px-4 fw-bold mt-2">Lihat Semua Pasien</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .card-pasien:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.4) !important;
        border: 1px solid rgba(56, 189, 248, 0.3) !important;
    }
    .hover-info:hover {
        background-color: #38bdf8 !important;
        color: #fff !important;
        border-color: #38bdf8 !important;
    }
    .letter-spacing-1 { letter-spacing: 1px; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khalis\Desktop\Poli Klinik PNL\poliklinik-pnl\resources\views/admin/pasien.blade.php ENDPATH**/ ?>