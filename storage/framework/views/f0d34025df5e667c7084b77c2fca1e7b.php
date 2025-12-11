<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="text-center mb-0">Gaji</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('admin.salarys.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label>Nama Karyawan</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">-- Pilih Karyawan --</option>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Bulan</label>
                    <input type="text" class="form-control" value="<?php echo e($bulanSekarang); ?>" readonly>
                </div>

                <div class="mb-3">
                    <label>Gaji Pokok</label>
                    <input type="number" name="gaji_pokok" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Tunjangan BPJS</label>
                    <input type="number" name="tunjangan_bpjs" class="form-control" required>
                </div>

                <button class="btn btn-primary">Simpan</button>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
.card-header {
    background-color: #fff;
    border-bottom: 1px solid #eaeaea;
    padding: 1.5rem;
}
.card-header h5 {
    font-weight: 600;
    color: #333;
    margin: 0;
}
.card-body {
    padding: 1.5rem;
}
.form-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #333;
}
.form-control {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 0.75rem;
    transition: all 0.3s;
}
.form-control:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
}
.btn-primary {
    background-color: #4a90e2;
    border: none;
    border-radius: 8px;
    padding: 0.75rem;
    font-weight: 600;
    transition: all 0.3s;
}
.btn-primary:hover {
    background-color: #3a7bc8;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views/admin/salary/create.blade.php ENDPATH**/ ?>