<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header text-white fw-bold" style="background:#252548;">
            Form Absen Karyawan
        </div>

        <div class="card-body">
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <form action="<?php echo e(route('user.absents.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Karyawan</label>
                    <input type="text" class="form-control shadow-sm" value="<?php echo e(Auth::user()->name); ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan Absen</label>
                    <select name="keterangan" class="form-control shadow-sm" required>
                        <option value="">-- Pilih --</option>
                        <option value="Hadir">Hadir</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                        <option value="Alpa">Alpa</option>
                        <option value="WFH">WFH</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alasan (Jika Ada)</label>
                    <textarea name="alasan" class="form-control shadow-sm" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal & Jam</label>
                    <input type="text" class="form-control shadow-sm" value="<?php echo e(now()->setTimezone('Asia/Jakarta')->format('d M Y - H:i:s')); ?>" readonly>
                </div>

                <button type="submit" class="btn text-white fw-bold w-100 shadow-sm" style="background:#4B49AC;">
                    Simpan Absen
                </button>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views\user\absent\create.blade.php ENDPATH**/ ?>