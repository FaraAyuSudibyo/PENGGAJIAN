<?php $__env->startSection('content'); ?>
<div class="container py-4 justify-content-center d-flex">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 480px; width: 100%;">
        <div class="card-header text-white fw-bold" style="background:#252548;">
            Absensi Kehadiran
        </div>

        <div class="card-body">

            <?php
                $absenHariIni = Auth::user()->attendances()
                    ->whereDate('tanggal', now()->toDateString())
                    ->first();
            ?>

            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            
            <?php if(!$absenHariIni): ?>
                <a href="<?php echo e(route('user.absents.create')); ?>" class="btn btn-primary w-100">Absen Masuk</a>

            <?php elseif(!$absenHariIni->jam_keluar): ?>
                <form action="<?php echo e(route('user.absents.checkout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-danger w-100">Absen Pulang</button>
                </form>

            <?php else: ?>
                <div class="alert alert-success text-center">
                    Kamu sudah absen masuk & pulang hari ini
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views/user/absent/index.blade.php ENDPATH**/ ?>