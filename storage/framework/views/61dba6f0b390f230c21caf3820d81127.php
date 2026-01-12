<?php $__env->startSection('content'); ?>
<style>
    /* Background Animasi Mesh Gradient yang sama dengan Login */
    body {
        background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
        background-size: 400% 400%;
        animation: gradient 15s ease infinite;
        height: 100vh;
        margin: 0;
        overflow: hidden; /* Mencegah scroll berlebih di layar penuh */
    }

    @keyframes gradient {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 28px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        width: 100%;
        max-width: 480px;
        transition: all 0.4s ease;
    }

    .glass-card:hover {
        transform: scale(1.01);
    }

    .icon-box {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, rgba(35, 213, 171, 0.2), rgba(35, 166, 213, 0.2));
        color: #1a936f;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin: 0 auto 15px;
        box-shadow: 0 8px 15px rgba(0,0,0,0.05);
    }

    .form-label {
        font-size: 0.85rem;
        margin-bottom: 0.4rem;
        color: #475569;
    }

    .form-control {
        border-radius: 12px;
        padding: 10px 16px;
        border: 1px solid rgba(0,0,0,0.05);
        background: rgba(255, 255, 255, 0.6);
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background: #fff;
        box-shadow: 0 0 0 4px rgba(35, 166, 213, 0.1);
        border-color: #23a6d5;
    }

    .btn-register {
        background: linear-gradient(135deg, #1a936f 0%, #23d5ab 100%);
        border: none;
        border-radius: 14px;
        padding: 12px;
        font-weight: 700;
        color: white;
        margin-top: 10px;
        transition: 0.3s;
    }

    .btn-register:hover {
        box-shadow: 0 10px 20px rgba(35, 213, 171, 0.3);
        transform: translateY(-2px);
    }

    .alert-custom {
        border-radius: 12px;
        font-size: 0.8rem;
        border: none;
        background: rgba(255, 69, 58, 0.1);
        color: #d32f2f;
    }
</style>

<div class="register-container">
    <div class="glass-card p-4 p-md-5 animate__animated animate__zoomIn">
        <div class="text-center">
            <div class="icon-box">
                <i class="bi bi-person-plus-fill"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Daftar Akun</h3>
            <p class="text-muted small mb-4">Lengkapi data untuk akses layanan POLIPNL</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="alert alert-custom mb-4">
                <ul class="mb-0 ps-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('register')); ?>">
            <?php echo csrf_field(); ?>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Lengkap</label>
                <div class="input-group">
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama mahasiswa" value="<?php echo e(old('name')); ?>" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Email Institusi</label>
                <div class="input-group">
                    <input type="email" name="email" class="form-control" placeholder="mhs@pnl.ac.id" value="<?php echo e(old('email')); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Konfirmasi</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-register w-100 shadow-sm">
                Buat Akun Sekarang <i class="bi bi-arrow-right-short fs-5 align-middle"></i>
            </button>

            <div class="text-center mt-4">
                <p class="small text-muted">Sudah punya akun? <a href="<?php echo e(route('login')); ?>" class="fw-bold text-decoration-none" style="color: #23a6d5;">Masuk di sini</a></p>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khalis\Desktop\Poli Klinik PNL\poliklinik-pnl\resources\views/auth/register.blade.php ENDPATH**/ ?>