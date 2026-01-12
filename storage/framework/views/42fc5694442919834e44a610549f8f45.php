

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg overflow-hidden" style="background-color: #1e293b; border-radius: 30px;">
                <div style="height: 10px; background: linear-gradient(90deg, #0ea5e9, #6366f1);"></div>
                
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="bg-info bg-opacity-10 d-inline-block p-3 rounded-circle mb-3">
                            <i class="bi bi-clipboard2-pulse text-info fs-1"></i>
                        </div>
                        <h3 class="text-white fw-bold mb-1">Form Pendaftaran</h3>
                        <p class="text-secondary small">Silahkan isi keluhan Anda agar segera diproses oleh Admin Poliklinik.</p>
                    </div>

                    <form action="<?php echo e(route('mahasiswa.daftar.simpan')); ?>" method="POST">
                        
                        
                        <?php echo csrf_field(); ?> 

                        <div class="mb-4">
                            <label for="keluhan" class="form-label text-white small fw-bold">KELUHAN KESEHATAN</label>
                            <textarea 
                                name="keluhan" 
                                id="keluhan"
                                class="form-control bg-dark border-secondary text-white p-3 <?php $__errorArgs = ['keluhan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                rows="5" 
                                placeholder="Jelaskan apa yang Anda rasakan (Contoh: Pusing, mual, dan demam sejak kemarin malam)..."
                                required
                            ><?php echo e(old('keluhan')); ?></textarea>
                            
                            <?php $__errorArgs = ['keluhan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback mt-2">
                                    <?php echo e($message); ?>

                                </div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="alert alert-info bg-info bg-opacity-10 border-info border-opacity-25 rounded-4 mb-4">
                            <div class="d-flex">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <p class="small mb-0 text-info">Pastikan data yang Anda kirim sudah benar. Anda akan menerima nomor antrean setelah menekan tombol di bawah.</p>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold py-3 shadow-lg transition-hover">
                            <i class="bi bi-send-check-fill me-2"></i> KIRIM PENDAFTARAN SEKARANG
                        </button>
                    </form>
                    <div class="text-center mt-4">
                        <a href="<?php echo e(route('mahasiswa.dashboard')); ?>" class="text-secondary text-decoration-none small">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-hover:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.3) !important;
        background-color: #38bdf8 !important;
    }
    .form-control:focus {
        background-color: #0f172a !important;
        border-color: #0ea5e9 !important;
        box-shadow: 0 0 0 0.25rem rgba(14, 165, 233, 0.25) !important;
        color: white !important;
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khalis\Desktop\Poli Klinik PNL\poliklinik-pnl\resources\views/mahasiswa/daftar.blade.php ENDPATH**/ ?>