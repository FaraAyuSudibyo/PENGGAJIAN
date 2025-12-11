<?php $__env->startSection('content'); ?>
<div class="container mt-5">

    <?php if(Session::get('success')): ?>
            <div class="alert alert-success"><?php echo e(Session::get('success')); ?></div>
    <?php endif; ?>
        <div class="d-flex justify-content-end">
            <a href="<?php echo e(route('admin.salarys.export')); ?>" class="btn btn-primary me-2">Export (.XLSX)</a>
            <a href="<?php echo e(route('admin.salarys.trash')); ?>" class="btn btn-danger me-2">Data Sampah</a>
            <a href="<?php echo e(route('admin.salarys.create')); ?>" class="btn btn-success me-2">Tambah Data</a>
        </div>
    <h4 class="mb-3">Daftar Gaji Karyawan</h4>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Bulan</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Total Gaji</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $salaries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $salary): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e($salary->user->name ?? '-'); ?></td>
                    <td><?php echo e($salary->bulan); ?></td>

                    <td>Rp <?php echo e(number_format($salary->gaji_pokok, 0, ',', '.')); ?></td>
                    <td>Rp <?php echo e(number_format($salary->tunjangan_bpjs, 0, ',', '.')); ?></td>

                    <td class="text-danger">Rp <?php echo e(number_format($salary->potongan, 0, ',', '.')); ?></td>
                    <td class="fw-bold text-success">Rp <?php echo e(number_format($salary->total, 0, ',', '.')); ?></td>

                    <td class="d-flex gap-2">
                        <a href="<?php echo e(route('admin.salarys.export_pdf', $salary->id)); ?>" class="btn btn-sm btn-success">Export PDF</a>
                        <a href="<?php echo e(route('admin.salarys.edit', $salary->id)); ?>" class="btn btn-sm btn-secondary">Edit</a>
                        <form action="<?php echo e(route('admin.salarys.delete', $salary->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="10" class="text-muted">Belum ada data gaji</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\penggajian\resources\views/admin/salary/index.blade.php ENDPATH**/ ?>