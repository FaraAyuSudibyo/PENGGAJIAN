<?php $__env->startSection('content'); ?>
<div class="container py-4">

    <div class="card shadow-sm border-0">
        <div class="card-header text-white" style="background:#252548;">
            <h5 class="mb-0">Detail Transaksi Gaji</h5>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <strong>Karyawan:</strong><br>
                <?php echo e($t->user->name); ?>

            </div>

            <div class="mb-3">
                <strong>Bulan Gaji:</strong><br>
                <?php echo e(\Carbon\Carbon::parse($t->salary->month)->format('F Y')); ?>

            </div>

            <hr>

            <div class="row mb-2">
                <div class="col-6">Gaji Pokok</div>
                <div class="col-6 text-end">Rp <?php echo e(number_format($t->gaji_pokok, 0, ',', '.')); ?></div>
            </div>

            <div class="row mb-2">
                <div class="col-6">Tunjangan BPJS</div>
                <div class="col-6 text-end">Rp <?php echo e(number_format($t->tunjangan_bpjs, 0, ',', '.')); ?></div>
            </div>

            <div class="row mb-2">
                <div class="col-6">Potongan</div>
                <div class="col-6 text-end text-danger">- Rp <?php echo e(number_format($t->potongan, 0, ',', '.')); ?></div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-6 fw-bold">Total Gaji Diterima</div>
                <div class="col-6 text-end fw-bold">
                    Rp <?php echo e(number_format($t->total, 0, ',', '.')); ?>

                </div>
            </div>

            <div class="mb-3">
                <strong>Tanggal Pencairan:</strong><br>
                <?php echo e($t->paid_at ? $t->paid_at->format('d M Y - H:i') : '-'); ?>

            </div>

            <a href="<?php echo e(route('user.transactions.index')); ?>" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views/user/transactions/show.blade.php ENDPATH**/ ?>