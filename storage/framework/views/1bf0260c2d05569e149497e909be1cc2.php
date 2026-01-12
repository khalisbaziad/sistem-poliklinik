<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --primary-blue: #0062ff;
        --soft-bg: #f0f7ff;
    }

    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; overflow-x: hidden; }
    
    .hero-creative {
        background: radial-gradient(circle at top right, var(--soft-bg), #ffffff);
        padding: 60px 0 100px 0;
    }

    /* Facility Grid Optimization */
    .facility-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .img-container {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        height: 240px; 
        background-color: #f1f5f9;
        box-shadow: 0 12px 30px rgba(0,0,0,0.06);
    }

    .img-stack {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s ease;
    }

    .img-container:hover .img-stack {
        transform: scale(1.08);
    }

    .img-label {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        padding: 8px 16px;
        border-radius: 14px;
        font-size: 0.75rem;
        font-weight: 800;
        color: var(--primary-blue);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* Button Optimization */
    .btn-main {
        padding: 16px 32px;
        border-radius: 16px;
        font-weight: 700;
        transition: 0.3s;
    }

    .btn-primary-gradient {
        background: linear-gradient(135deg, var(--primary-blue) 0%, #00d2ff 100%);
        border: none;
        color: white !important;
    }

    .btn-primary-gradient:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(0, 98, 255, 0.25);
    }

    /* Card Optimization */
    .feature-box {
        padding: 40px;
        border-radius: 28px;
        background: #ffffff;
        border: 1px solid #f1f5f9;
        transition: 0.4s;
    }

    .feature-box:hover {
        border-color: var(--primary-blue);
        box-shadow: 0 25px 50px rgba(0, 98, 255, 0.05);
        transform: translateY(-10px);
    }

    .icon-circle {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        margin-bottom: 24px;
    }
</style>

<section class="hero-creative">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 animate__animated animate__fadeInLeft">
                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3 fw-bold">Pusat Layanan Kesehatan Digital</span>
                <h1 class="display-3 fw-800 mb-4" style="line-height: 1.1;">Kesehatan Anda,<br><span class="text-primary">Prioritas Kami.</span></h1>
                <p class="text-muted fs-5 mb-5 lh-base" style="max-width: 90%;">Akses layanan kesehatan mahasiswa Lhokseumawe dengan sistem antrian digital yang transparan dan fasilitas medis yang modern.</p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-primary-gradient btn-main shadow-lg">Mulai Layanan Sekarang</a>
                    <a href="#fasilitas" class="btn btn-outline-dark btn-main border-2">Jelajahi Fasilitas</a>
                </div>
            </div>

            <div class="col-lg-6 animate__animated animate__fadeInRight">
                <div class="facility-grid">
                    <div class="img-container">
                        <img src="<?php echo e(asset('img/fasilitas/admin.jpg')); ?>" class="img-stack" alt="Admin">
                        <div class="img-label">Administrasi</div>
                    </div>
                    <div class="img-container" style="margin-top: 30px;">
                        <img src="<?php echo e(asset('img/fasilitas/konsultasi.jpg')); ?>" class="img-stack" alt="Periksa">
                        <div class="img-label">Ruang Periksa</div>
                    </div>
                    <div class="img-container" style="margin-top: -30px;">
                        <img src="<?php echo e(asset('img/fasilitas/obat.jpg')); ?>" class="img-stack" alt="Obat">
                        <div class="img-label">Stok Obat</div>
                    </div>
                    <div class="img-container">
                        <img src="<?php echo e(asset('img/fasilitas/bed.jpg')); ?>" class="img-stack" alt="Rawat">
                        <div class="img-label">Ruang Rawat</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-white" id="fasilitas">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-800 display-5">Mengapa Memilih Kami?</h2>
        </div>

        <div class="row g-4 mt-2">
            <?php
                $features = [
                    ['icon' => 'lightning-charge', 'color' => 'primary', 'title' => 'Tanpa Antrian Fisik', 'desc' => 'Pantau nomor antrian secara real-time dari HP Anda tanpa harus berdiri lama.'],
                    ['icon' => 'shield-check', 'color' => 'success', 'title' => 'Privasi Terjamin', 'desc' => 'Semua data rekam medis Anda tersinkronisasi secara aman dalam database kampus.'],
                    ['icon' => 'geo-alt', 'color' => 'danger', 'title' => 'Akses Strategis', 'desc' => 'Mudah dijangkau, tepat di pusat kegiatan mahasiswa Politeknik Negeri Lhokseumawe.']
                ];
            ?>

            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <div class="feature-box text-center">
                    <div class="icon-circle bg-<?php echo e($f['color']); ?>-subtle text-<?php echo e($f['color']); ?> mx-auto">
                        <i class="bi bi-<?php echo e($f['icon']); ?>-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-3"><?php echo e($f['title']); ?></h5>
                    <p class="text-muted small mb-0"><?php echo e($f['desc']); ?></p>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-md-start text-center">
                <h4 class="fw-bold mb-1">POLI<span class="text-primary">PNL</span></h4>
                <p class="text-white-50 small mb-0">Mewujudkan Kampus Sehat dengan Teknologi.</p>
            </div>
            <div class="col-md-6 text-md-end text-center mt-3 mt-md-0">
                <a href="<?php echo e(route('login')); ?>" class="text-white-50 text-decoration-none small me-4">Login Admin</a>
                <span class="text-white-50 small">&copy; 2026 Politeknik Negeri Lhokseumawe</span>
            </div>
        </div>
    </div>
</footer>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\khalis\Desktop\Poli Klinik PNL\poliklinik-pnl\resources\views/welcome.blade.php ENDPATH**/ ?>